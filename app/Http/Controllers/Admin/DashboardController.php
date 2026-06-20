<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Medicine;

class DashboardController extends Controller
{
     public function index()
    {
        $data = [
            'total_users' => User::query()->get()->count(),

            'total_patients' => User::query()->where('role','patient')->get()->count(),

            'total_medicines' => Medicine::query()->get()->count(),

            'active_users' => User::query()->where('is_active', true)->get()->count(),

            'inactive_users' => User::query()->where('is_active', false)->get()->count(),
        ];

return view('admin.dashboard', compact('data'));    }
}
