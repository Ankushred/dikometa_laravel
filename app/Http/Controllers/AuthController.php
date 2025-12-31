<?php
// app/Http/Controllers/AuthController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;   // Admin table
use App\Models\Member; // Member table

class AuthController extends Controller
{
    // 1. Show Login Form
    public function showLogin()
    {
        return view('auth.login');
    }
    public function showRegister()
{
    return view('auth.register');
}

public function register(Request $request)
{
    // 1. Validate Input
    $request->validate([
        'name' => 'required|string|max:255',
        'username' => 'required|string|max:50|unique:members,username', // Checks DB for duplicates
        'password' => 'required|min:6',
        'phone' => 'required|numeric',
        'address' => 'required|string',
    ], [
        'username.unique' => "Username '{$request->username}' sudah digunakan. Silakan pilih yang lain.",
        'password.min' => 'Password minimal 6 karakter.',
    ]);

    // 2. Create Member
    // Note: Using md5() to match your existing login logic. 
    // Ideally, migrate to Hash::make($request->password) in the future.
    Member::create([
        'name' => $request->name,
        'username' => $request->username,
        'password' => md5($request->password), 
        'phone' => $request->phone,
        'address' => $request->address,
        'joined_date' => now(),
        'status' => 'Inactive', // Default status
    ]);

    // 3. Redirect with Success Message
    return redirect()->route('register')->with('success', 'Pendaftaran berhasil! Silakan tunggu Admin mengaktifkan akun Anda.');
}
    // 2. Handle Login Logic
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $username = $request->username;
        $password = $request->password; // In your old code, this was md5($password)

        // A. CHECK ADMIN (users table)
        // Laravel uses Auth::attempt which expects hashed passwords.
        // If your old passwords are MD5, you cannot use Auth::attempt directly without configuration.
        // Assuming we migrated to bcrypt/hashed passwords for security:
        
        $user = User::where('username', $username)->first();
        
        // Use Hash::check if you migrated to Laravel Hashing, or md5() comparison if legacy
        // Ideally, migrate passwords. For now, let's replicate your logic (MD5 check manually):
        
        if ($user && $user->password === md5($password)) {
            Auth::login($user); // Manually log them in
            // Add custom session data if needed
            session(['role' => 'admin', 'username' => $user->username]);
            return redirect()->route('dashboard');
        }

        // B. CHECK MEMBER (members table)
        // Note: Laravel Auth usually expects 1 User model. Logging in as 'Member' usually requires a Guard.
        // For simplicity in this conversion, we will manually handle session for members 
        // OR treating them as a different 'User' type if you want to use Auth::user().
        
        $member = Member::where('username', $username)->where('password', md5($password))->first();

        if ($member) {
            if ($member->status == 'Inactive') {
                return back()->with('error', 'Akun Anda belum diaktifkan Admin.');
            }
            
            // Log them in manually (or set session)
            // Ideally, Members should be in the Users table with a 'role' column.
            // But preserving your structure:
            session([
                'user_id' => $member->id,
                'role' => 'member',
                'username' => $member->name,
                'is_member_logged_in' => true 
            ]);
            
            return redirect()->route('member.panel');
        }

        return back()->with('error', 'Username atau Password salah!');
    }

    // 3. Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}