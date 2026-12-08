<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class ApiAuthController extends Controller
{
     
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ]);

        $usuario = User::where('email', $request->email)->first();

        if (!$usuario || !Hash::check($request->password, $usuario->password)) {
            return response()->json([
                'mensaje' => 'Credenciales incorrectas'
            ], 401);
        }

        $token = auth('api')->login($usuario);

        return response()->json([
            'mensaje' => 'Inicio de sesión correcto',
            'usuario' => $usuario->name,
            'token' => $token,
            'tipo' => 'bearer'
        ]);
    }

    public function logout()
    {
        auth('api')->logout();

        return response()->json([
            'mensaje' => 'Sesión cerrada correctamente'
        ]);
    }
}