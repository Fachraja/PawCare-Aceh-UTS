<?php

namespace App\Http\Controllers;

use App\Models\AdoptionRequest;
use App\Models\Cat;
use App\Models\Entrustment;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * /dashboard hanya perantara: arahkan user ke dashboard sesuai rolenya.
     */
    public function index(Request $request)
    {
        return redirect()->route($request->user()->dashboardRoute());
    }

    public function admin()
    {
        return view('admin.dashboard', [
            'totalUsers' => User::count(),
            'totalAdmins' => User::where('role', User::ROLE_ADMIN)->count(),
            'totalOwners' => User::where('role', User::ROLE_OWNER)->count(),
            'totalAdopters' => User::where('role', User::ROLE_ADOPTER)->count(),
            'totalCats' => Cat::count(),
            'catsAvailable' => Cat::where('status', 'tersedia')->count(),
            'catsAdopted' => Cat::where('status', 'diadopsi')->count(),
            'totalEntrustments' => Entrustment::count(),
            'pendingAdoptions' => AdoptionRequest::where('status', 'menunggu')->count(),
        ]);
    }

    public function owner(Request $request)
    {
        $user = $request->user();

        return view('owner.dashboard', [
            'myCats' => Cat::where('user_id', $user->id)->count(),
            'myCatsAvailable' => Cat::where('user_id', $user->id)->where('status', 'tersedia')->count(),
            'myCatsAdopted' => Cat::where('user_id', $user->id)->where('status', 'diadopsi')->count(),
            'myEntrustments' => Entrustment::where('user_id', $user->id)->count(),
            'incomingAdoptions' => AdoptionRequest::whereHas('cat', fn ($q) => $q->where('user_id', $user->id))->count(),
        ]);
    }

    public function adopter(Request $request)
    {
        $user = $request->user();

        return view('adopter.dashboard', [
            'myPending' => AdoptionRequest::where('user_id', $user->id)->where('status', 'menunggu')->count(),
            'myApproved' => AdoptionRequest::where('user_id', $user->id)->where('status', 'disetujui')->count(),
            'catsAvailable' => Cat::where('status', 'tersedia')->count(),
            'latestCats' => Cat::where('status', 'tersedia')->latest()->take(3)->get(),
        ]);
    }
}
