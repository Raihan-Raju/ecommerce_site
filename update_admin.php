<?php
$admin = \App\Models\User::where('role', 'admin')->first();
if ($admin) {
    $admin->email = 'rashesh@gmail.com';
    $admin->password = \Illuminate\Support\Facades\Hash::make('rashesh12345');
    $admin->save();
    echo "Admin credentials updated successfully!\n";
} else {
    echo "No admin user found.\n";
}
