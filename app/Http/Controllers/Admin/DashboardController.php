<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\MemberProfile;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalUsers' => User::count(),
            'totalMembers' => MemberProfile::count(),
            'activeMembers' => User::where('status_keaktifan', 'aktif')->count(),
            'alumni' => User::where('status_keaktifan', 'alumni')->count(),

            'totalPenggalang' => MemberProfile::where('tingkatan', 'penggalang')->count(),
            'totalRamu' => MemberProfile::where('tingkatan', 'penggalang_ramu')->count(),
            'totalRakit' => MemberProfile::where('tingkatan', 'penggalang_rakit')->count(),
            'totalTerap' => MemberProfile::where('tingkatan', 'penggalang_terap')->count(),
        ]);
    }
}