<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function index()
    {
        return view('auth.login');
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

        if (isset($users[$username]) && $users[$username]['password'] === $password && $users[$username]['role'] === $role) {
            $user = $users[$username];
            return response()->json(['success' => true, 'role' => $user['role'], 'name' => $user['name']]);
        }

        return response()->json(['success' => false, 'message' => 'Invalid credentials. Check the demo hint above.'], 401);
    }
}
