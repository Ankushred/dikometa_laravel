<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    // List Users
    public function index()
    {
        // Fetch all Admins and Staff, sorted by Username
        $users = User::whereIn('role', ['admin', 'staff'])
                     ->orderBy('username', 'asc')
                     ->get();

        return view('users.index', compact('users'));
    }
}