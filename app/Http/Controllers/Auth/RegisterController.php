<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\OtpCode;
use App\Notifications\SendOtpNotification;
use Illuminate\Http\Request;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use App\Models\JournalUser;

class RegisterController extends Controller
{
    public function showEmailForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:journal_users,email',
            'password' => 'required|string|min:6',
            // other fields
        ]);

        $user = JournalUser::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
            'address' => $request->address,
            'college' => $request->college,
            'contact_number' => $request->contact_number,
            'role' => 'author',
        ]);

        event(new Registered($user)); // This triggers the email verification notification

        auth('journal_user')->login($user);
        
        return redirect()->route('user.verification.notice');
    }
}
