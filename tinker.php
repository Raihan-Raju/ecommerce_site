<?php
use App\Models\User;
use Illuminate\Support\Facades\Hash;

$user = new User();
$user->name = 'Admin';
$user->email = 'admin@example.com';
$user->password = Hash::make('password123');
$user->role = 'admin';
$user->save();
