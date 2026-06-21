<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Staff extends Controller
{
    public function dashboard()
    {
        return view('staff_dashboard');
    }
}
