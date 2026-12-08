<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use App\Models\Prize;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('dashboard', [
            'reservedCount' => Participant::count(),
            'prizeCount' => Prize::count(),
        ]);
    }
}
