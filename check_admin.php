<?php
require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Reset admin password
$admin = \App\Models\User::where('role','admin')->first();
if ($admin) {
    $admin->password = \Illuminate\Support\Facades\Hash::make('admin@123');
    $admin->save();
    echo "Admin password reset to: admin@123\n";
    echo "Email: {$admin->email}\n";
    echo "Role: {$admin->role}\n";
    echo "Status: {$admin->status}\n";
} else {
    // Create admin if doesn't exist
    $admin = \App\Models\User::create([
        'name' => 'Administrator',
        'email' => 'admin@karunadu.com',
        'phone' => '9999999999',
        'password' => \Illuminate\Support\Facades\Hash::make('admin@123'),
        'role' => 'admin',
        'status' => 'active',
    ]);
    echo "Admin created!\nEmail: admin@karunadu.com\nPassword: admin@123\n";
}

// Verify password works
$check = \Illuminate\Support\Facades\Hash::check('admin@123', $admin->fresh()->password);
echo "Password verify: " . ($check ? "OK" : "FAILED") . "\n";

// Clear all old sessions
\Illuminate\Support\Facades\DB::table('sessions')->truncate();
echo "Old sessions cleared\n";
