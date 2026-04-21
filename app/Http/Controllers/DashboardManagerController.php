<?php

// app/Http/Controllers/DashboardManagerController.php

namespace App\Http\Controllers;

use App\Models\User;

class DashboardManagerController extends Controller
{
    public function index()
    {
        $userCount = User::count();
        $managerCount = User::where('statut', 'manager')->count(); // <-- correction ici

        return view('dashboard.manager', [
            'userCount' => $userCount,
            'managerCount' => $managerCount,
        ]);
    }
}
