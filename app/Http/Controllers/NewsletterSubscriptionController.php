<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\NewsletterConfirmMail;
use App\Mail\NewsletterWelcomeMail;

class NewsletterSubscriptionController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'email'        => ['required', 'email', 'max:191'],
            'journal_slug' => ['nullable', 'string', 'max:191'],
        ]);

        $journalId = null;
        if (!empty($validated['journal_slug'])) {
            $journalId = DB::table('journals')->where('slug', $validated['journal_slug'])->value('id');
        }

        $existing = DB::table('newsletter_subscriptions')
            ->where('journal_id', $journalId)
            ->where('email', $validated['email'])
            ->first();

        if ($existing && $existing->status === 'active') {
            return back()->with('success', 'You are already subscribed for alerts.');
        }

        $token = bin2hex(random_bytes(20));
        $now   = now();

        $data = [
            'journal_id'  => $journalId,
            'email'       => $validated['email'],
            'status'      => 'pending',
            'token'       => $token,
            'source_url'  => $request->fullUrl(),
            'ip_address'  => $request->ip(),
            'user_agent'  => (string) $request->header('User-Agent'),
            'updated_at'  => $now,
        ];

        if ($existing) {
            DB::table('newsletter_subscriptions')->where('id', $existing->id)->update($data);
        } else {
            $data['created_at'] = $now;
            DB::table('newsletter_subscriptions')->insert($data);
        }

        try {
            Mail::to($validated['email'])->send(new NewsletterConfirmMail([
                'email' => $validated['email'],
                'confirm_url'    => route('newsletter.confirm', ['token' => $token]),
                'unsubscribe_url' => route('newsletter.unsubscribe', ['token' => $token]),
                'journal_id'     => $journalId,
            ]));
        } catch (\Throwable $e) {
            Log::warning('Newsletter confirm mail failed: ' . $e->getMessage());
        }

        return back()->with('success', 'Thanks! Please check your email to confirm your subscription.');
    }

    public function confirm(string $token)
    {
        $row = DB::table('newsletter_subscriptions')->where('token', $token)->first();
        if (!$row) abort(404);

        // Get the journal this email subscribed to
        $journal = DB::table('journals')->select('id', 'name', 'slug')->where('id', $row->journal_id)->first();

        if ($row->status !== 'active') {
            DB::table('newsletter_subscriptions')->where('id', $row->id)->update([
                'status'       => 'active',
                'confirmed_at' => now(),
                'updated_at'   => now(),
            ]);

            try {
                Mail::to($row->email)->send(new NewsletterWelcomeMail([
                    'journal_id' => $row->journal_id,
                    'unsubscribe_url' => route('newsletter.unsubscribe', ['token' => $token]),
                ]));
            } catch (\Throwable $e) {
                Log::warning('Newsletter welcome mail failed: ' . $e->getMessage());
            }
        }

        // Prefer redirecting to the subscribed journal; fallback to a generic page
        if ($journal) {
            return redirect()
                ->route('journals.landing', ['journalSlug' => $journal->slug])
                ->with('success', "Subscription confirmed to {$journal->name}! You’ll now get new-issue alerts.");
        }

        return redirect()->route('home')
            ->with('success', 'Subscription confirmed! You will receive new issue alerts.');
    }


    public function unsubscribe(string $token)
    {
        $row = DB::table('newsletter_subscriptions')->where('token', $token)->first();
        if (!$row) abort(404);

        DB::table('newsletter_subscriptions')->where('id', $row->id)->update([
            'status'          => 'unsubscribed',
            'unsubscribed_at' => now(),
            'updated_at'      => now(),
        ]);

        return redirect('/')->with('success', 'You have been unsubscribed.');
    }
}
