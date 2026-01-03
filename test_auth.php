<?php

// Test script to validate signup and login
require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\JournalUser;
use Illuminate\Support\Facades\Hash;

echo "=== Testing Signup Functionality ===\n\n";

// Test 1: Create new user (Signup simulation)
try {
    $testEmail = 'scripttestuser@example.com';

    //  Delete if exists
    JournalUser::where('email', $testEmail)->delete();

    $user = JournalUser::create([
        'name' => 'Script Test User',
        'email' => $testEmail,
        'password' => Hash::make('testpass123'),
        'role' => 'author',
        'address' => '123 Test Street',
        'college' => 'Test College',
        'contact_number' => '1234567890',
        'email_verified_at' => now(),
    ]);

    echo "✅ SIGNUP TEST PASSED\n";
    echo "   Created user ID: {$user->id}\n";
    echo "   Email: {$user->email}\n";
    echo "   Role: {$user->role}\n\n";
} catch (\Exception $e) {
    echo "❌ SIGNUP TEST FAILED\n";
    echo "   Error: " . $e->getMessage() . "\n\n";
}

echo "=== Testing Login Functionality ===\n\n";

// Test 2: Verify password (Login simulation)
try {
    $loginEmail = 'demo.author@example.com';
    $loginPassword = 'password123';

    $user = JournalUser::where('email', $loginEmail)->first();

    if (!$user) {
        echo "❌ LOGIN TEST FAILED\n";
        echo "   Error: User with email '{$loginEmail}' not found\n\n";
    } else {
        $passwordValid = Hash::check($loginPassword, $user->password);

        if ($passwordValid) {
            echo "✅ LOGIN TEST PASSED\n";
            echo "   User: {$user->name}\n";
            echo "   Email: {$user->email}\n";
            echo "   Role: {$user->role}\n";
            echo "   Email Verified: " . ($user->email_verified_at ? 'Yes' : 'No') . "\n\n";
        } else {
            echo "❌ LOGIN TEST FAILED\n";
            echo "   Error: Invalid password\n\n";
        }
    }
} catch (\Exception $e) {
    echo "❌ LOGIN TEST FAILED\n";
    echo "   Error: " . $e->getMessage() . "\n\n";
}

echo "=== Testing Demo Credentials ===\n\n";

$demoUsers = [
    ['email' => 'demo.author@example.com', 'password' => 'password123'],
    ['email' => 'author@demo.com', 'password' => 'demo123'],
    ['email' => 'demo@example.com', 'password' => 'password'],
];

foreach ($demoUsers as $creds) {
    $user = JournalUser::where('email', $creds['email'])->first();

    if ($user && Hash::check($creds['password'], $user->password)) {
        echo "✅ {$creds['email']} - Valid\n";
    } else {
        echo "❌ {$creds['email']} - Invalid or not found\n";
    }
}

echo "\n=== All Tests Complete ===\n";
