<?php

namespace App\Http\Controllers;

use App\Models\Prize;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PrizeController extends Controller
{
    public function index(): View
    {
        $prizes = Prize::orderBy('nombre')->orderBy('id')->paginate(20);

        return view('prizes.index', compact('prizes'));
    }

    public function create(): View
    {
        return view('prizes.form', ['prize' => new Prize]);
    }

    public function store(Request $request): RedirectResponse
    {
        Prize::create($this->validated($request));

        return redirect()->route('prizes.index')
            ->with('success', 'Premio registrado correctamente.');
    }

    public function edit(Prize $prize): View
    {
        return view('prizes.form', compact('prize'));
    }

    public function update(Request $request, Prize $prize): RedirectResponse
    {
        $prize->update($this->validated($request));

        return redirect()->route('prizes.index')
            ->with('success', 'Premio actualizado correctamente.');
    }

    public function destroy(Prize $prize): RedirectResponse
    {
        $prize->delete();

        return redirect()->route('prizes.index')
            ->with('success', 'Premio eliminado correctamente.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string', 'max:2000'],
        ], [
            'nombre.required' => 'Ingresa el nombre del premio.',
            'nombre.string' => 'El nombre debe ser texto.',
            'nombre.max' => 'El nombre admite hasta 255 caracteres.',
            'descripcion.string' => 'La descripción debe ser texto.',
            'descripcion.max' => 'La descripción admite hasta 2000 caracteres.',
        ]);
    }
}
