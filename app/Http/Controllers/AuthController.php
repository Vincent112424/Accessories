<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function index()
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->role === 'admin' || $user->role === 'staff') {
                return redirect()->route('admin.dashboard');
            } elseif ($user->role === 'deliverer') {
                return redirect()->route('deliverer.dashboard');
            } else {
                return redirect()->route('kesey');
            }
        }

        // Also check manual session for hardcoded accounts (migrated logic)
        if (Session::has('isLoggedIn')) {
             $role = Session::get('role');
             if ($role === 'admin' || $role === 'staff') {
                 return redirect()->route('admin.dashboard');
             } elseif ($role === 'deliverer') {
                 return redirect()->route('deliverer.dashboard');
             }
        }

        return view('login');
    }

    public function signup()
    {
        return view('signup');
    }

    public function register(Request $request)
    {
        $request->validate([
            'fullname' => 'required',
            'email' => 'required|email|unique:users',
            'address' => 'required|string|max:255',
            'number' => 'required|string|max:30',
            'password' => 'required|min:6|confirmed', // expects password_confirmation field
        ]);

        User::create([
            'name' => $request->fullname,
            'fullname' => $request->fullname,
            'email' => $request->email,
            'address' => $request->address,
            'phone' => $request->number,
            'password' => Hash::make($request->password),
            'role' => 'user'
        ]);

        return redirect()->route('login')->with('success', 'Account created successfully. Please log in.');
    }

    public function login(Request $request)
    {
        $email = $request->input('email');
        $password = $request->input('password');

        // 🔹 Hardcoded admin and staff accounts
        $predefinedAccounts = [
            'admin1@gmail.com' => [
                'password' => 'adminpass1',
                'role' => 'admin'
            ],
            'staff1@gmail.com' => [
                'password' => 'staffpass1',
                'role' => 'staff'
            ],
            'deliverer1@gmail.com' => [
                'password' => 'delivererpass1',
                'role' => 'deliverer',
                'name' => 'Deliverer'
            ],
            'lbc@gmail.com' => [
                'password' => 'lbc123',
                'role' => 'deliverer',
                'name' => 'LBC'
            ],
            'jnt@gmail.com' => [
                'password' => 'jnt123',
                'role' => 'deliverer',
                'name' => 'JNT'
            ]
        ];

        // ✅ Check hardcoded accounts first
        if (array_key_exists($email, $predefinedAccounts)) {
            $account = $predefinedAccounts[$email];

            if ($password === $account['password']) {
                Session::put([
                    'email' => $email,
                    'role' => $account['role'],
                    'user_name' => $account['name'] ?? null,
                    'is_active' => ($account['role'] === 'staff' || $account['role'] === 'deliverer') ? 1 : null,
                    'isLoggedIn' => true
                ]);

                if ($account['role'] === 'admin' || $account['role'] === 'staff') {
                    return redirect()->route('admin.dashboard');
                }
                if ($account['role'] === 'deliverer') {
                    return redirect()->route('deliverer.dashboard');
                }
                return redirect()->route('kesey');
            } else {
                return redirect()->back()->with('error', 'Wrong password.');
            }
        }

        // 🔹 Then check database accounts
        if (Auth::attempt(['email' => $email, 'password' => $password])) {
            $user = Auth::user();

            // Block disabled staff accounts
            if (($user->role === 'staff') && !$user->is_active) {
                Auth::logout();
                return redirect()->back()->with('error', 'Your staff account has been disabled by the admin.');
            }

            Session::put([
                'id' => $user->id,
                'email' => $user->email,
                'role' => $user->role,
                'user_name' => $user->fullname ?? $user->name ?? $user->email,
                'is_active' => $user->is_active,
                'isLoggedIn' => true
            ]);

            // Redirect based on role
            if ($user->role === 'admin' || $user->role === 'staff') {
                return redirect()->route('admin.dashboard');
            }
            if ($user->role === 'deliverer') {
                return redirect()->route('deliverer.dashboard');
            }
            return redirect()->route('kesey'); // user's homepage
        }

        return redirect()->back()->with('error', 'Invalid email or password.');
    }

    public function logout()
    {
        Auth::logout();
        Session::flush();
        return redirect()->route('login');
    }

    public function changePassword()
    {
        if (!Session::get('isLoggedIn')) {
            return redirect()->route('login');
        }
        return view('auth.change_password');
    }

    public function updatePassword(Request $request)
    {
        if (!Session::get('isLoggedIn')) {
            return redirect()->route('login');
        }

        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|confirmed',
        ]);

        $user = Auth::user();

        // Block password change for predefined (hardcoded) accounts not in DB
        if (!$user) {
            return redirect()->back()->with('error', 'Password change is not available for this account.');
        }

        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()->with('error', 'Current password is incorrect.');
        }

        $user->update([
            'password' => Hash::make($request->new_password),
        ]);

        return redirect()->route('auth.change-password')->with('success', 'Password updated successfully.');
    }
}
