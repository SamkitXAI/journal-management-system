<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactAcknowledgement;

class ContactMessageController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name'  => ['required', 'string', 'max:100'],
            'email'      => ['required', 'email', 'max:191'],
            'subject'    => ['required', 'string', 'max:255'],
            'message'    => ['required', 'string', 'max:20000'],
        ]);

        $data['ip_address'] = $request->ip();
        $data['user_agent'] = (string) $request->header('User-Agent');
        $data['status']     = 'new';
        $data['created_at'] = now();
        $data['updated_at'] = now();

        DB::table('contact_messages')->insert($data);

        // Send acknowledgement email to the sender
        try {
            Mail::to($data['email'])->send(new ContactAcknowledgement($data));
            // If you prefer queues later, swap ->send(...) with ->queue(...)
        } catch (\Throwable $e) {
            Log::warning('Contact acknowledgement mail failed: ' . $e->getMessage());
        }

        return back()->with('success', 'Thanks! Your message has been sent. We’ve emailed you a confirmation.');
    }
}
