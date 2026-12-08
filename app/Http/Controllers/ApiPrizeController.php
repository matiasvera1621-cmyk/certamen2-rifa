<?php

namespace App\Http\Controllers;

use App\Models\Prize;
use Illuminate\Http\JsonResponse;

class ApiPrizeController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $prizes = Prize::orderBy('nombre')->orderBy('id')->get();

        return response()->json(['data' => $prizes]);
    }
}
