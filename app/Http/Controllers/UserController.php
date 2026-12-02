<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        return view('index');
    }

    public function login()
    {
        return view('login');
    }

    public function apply()
    {
        return view('apply');
    }

    public function admin()
    {
        return view('admin');
    }

    public function customer()
    {
        return view('customer');
    }

    public function provider()
    {
        return view('provider');
    }

    public function doLogin(Request $request)
    {
        $users = [
            'admin'    => ['password' => 'admin123', 'role' => 'admin',    'name' => 'Admin User'],
            'customer' => ['password' => 'cust123',  'role' => 'customer', 'name' => 'Jane Smith'],
            'provider' => ['password' => 'prov123',  'role' => 'provider', 'name' => 'Thabo Mokoena'],
        ];

        $username = $request->input('username');
        $password = $request->input('password');
        $role     = $request->input('role');

        if (isset($users[$username]) && $users[$username]['password'] === $password && $users[$username]['username'] === $role) {
            $user = $users[$username];
            return response()->json(['success' => true, 'role' => $user['role'], 'name' => $user['name']]);
        }

        return response()->json(['success' => false, 'message' => 'Invalid credentials. Check the demo hint above.'], 401);
    }
}
