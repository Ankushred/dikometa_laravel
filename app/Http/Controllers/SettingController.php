<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class SettingController extends Controller
{
    // 1. Show the Form
    public function index()
    {
        return view('setting.index');
    }

    // 2. Process Password Change
    public function update(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password'     => 'required|min:6|different:current_password',
            'confirm_password' => 'required|same:new_password',
        ], [
            'new_password.different' => 'Password baru tidak boleh sama dengan password lama.',
            'confirm_password.same'  => 'Konfirmasi password tidak cocok.',
        ]);

        $user = Auth::user(); // Get currently logged in Admin

        // A. Verify Old Password (using MD5 to match your legacy system)
        if ($user->password !== md5($request->current_password)) {
            return back()->with('error', 'Password lama Anda salah!');
        }

        // B. Update to New Password
        // Note: We are using a direct query on the User model
        $user->update([
            'password' => md5($request->new_password)
        ]);

        return back()->with('success', 'Password berhasil diperbarui! Silakan login ulang jika diperlukan.');
    }
}