<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class DashboardController extends BaseController
{
    public function index()
    {
        // Data admin bisa diambil dari session jika perlu
        $data = [
            'username' => session()->get('admin_username')
        ];
        
        // Tampilkan view dashboard
        return view('admin/dashboard', $data);
    }
}