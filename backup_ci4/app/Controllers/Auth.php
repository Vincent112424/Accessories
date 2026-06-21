<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class Auth extends Controller
{
    public function index()
    {
        $session = session();
        if ($session->get('isLoggedIn')) {
            $role = $session->get('role');
            if ($role === 'admin' || $role === 'staff') {
                return redirect()->to('/admin-dashboard');
            } else {
                return redirect()->to('/kesey');
            }
        }

        return view('login');
    }

    public function signup()
    {
        return view('signup');
    }

    public function register()
    {
        $userModel = new UserModel();
        $fullname = $this->request->getPost('fullname');
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $confirm = $this->request->getPost('confirm_password');

        // Validate password confirmation
        if ($password !== $confirm) {
            return redirect()->back()->withInput()->with('error', 'Passwords do not match.');
        }

        // Prevent duplicate emails
        if ($userModel->where('email', $email)->first()) {
            return redirect()->back()->withInput()->with('error', 'Email already exists.');
        }

        $data = [
            'fullname' => $fullname,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role' => 'user'
        ];

        $userModel->save($data);

        return redirect()->to('/')->with('success', 'Account created successfully. Please log in.');
    }

    public function login()
    {
        $session = session();
        $userModel = new UserModel();

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        // 🔹 Hardcoded admin and staff accounts
        $predefinedAccounts = [
            'admin1@gmail.com' => [
                'password' => 'adminpass1',
                'role' => 'admin'
            ],
            'staff1@gmail.com' => [
                'password' => 'staffpass1',
                'role' => 'staff'
            ]
        ];

        // ✅ Check hardcoded accounts first
        if (array_key_exists($email, $predefinedAccounts)) {
            $account = $predefinedAccounts[$email];

            if ($password === $account['password']) {
                $session->set([
                    'email' => $email,
                    'role' => $account['role'],
                    // Ensure staff hardcoded accounts are treated as active
                    'is_active' => ($account['role'] === 'staff') ? 1 : null,
                    'isLoggedIn' => true
                ]);

                return redirect()->to('/admin-dashboard');
            } else {
                return redirect()->back()->with('error', 'Wrong password.');
            }
        }

        // 🔹 Then check database accounts
        $user = $userModel->where('email', $email)->first();

        if ($user && password_verify($password, $user['password'])) {
            // Block disabled staff accounts
            if (($user['role'] === 'staff') && (int)($user['is_active'] ?? 1) !== 1) {
                return redirect()->back()->with('error', 'Your staff account has been disabled by the admin.');
            }

            $session->set([
                'id' => $user['id'],
                'email' => $user['email'],
                'role' => $user['role'],
                'is_active' => (int)($user['is_active'] ?? 1),
                'isLoggedIn' => true
            ]);

            // Redirect based on role
            if ($user['role'] === 'admin' || $user['role'] === 'staff') {
                return redirect()->to('/admin-dashboard');
            }
            return redirect()->to('/kesey'); // user's homepage
        } else {
            return redirect()->back()->with('error', 'Invalid email or password.');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }

    public function changePassword()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/');
        }
        return view('auth/change_password');
    }

    public function updatePassword()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/');
        }

        $current = $this->request->getPost('current_password');
        $new = $this->request->getPost('new_password');
        $confirm = $this->request->getPost('confirm_password');

        if ($new !== $confirm) {
            return redirect()->back()->with('error', 'New password and confirmation do not match.');
        }

        $email = $session->get('email');
        $userModel = new UserModel();
        $user = $userModel->where('email', $email)->first();

        // Block password change for predefined (hardcoded) accounts not in DB
        if (!$user) {
            return redirect()->back()->with('error', 'Password change is not available for this account.');
        }

        if (!password_verify($current, $user['password'])) {
            return redirect()->back()->with('error', 'Current password is incorrect.');
        }

        $userModel->update($user['id'], [
            'password' => password_hash($new, PASSWORD_DEFAULT),
        ]);

        return redirect()->to('/auth/change-password')->with('success', 'Password updated successfully.');
    }
}
