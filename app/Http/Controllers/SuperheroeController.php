<?php

namespace App\Http\Controllers;

use App\Models\Superheroe;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SuperheroeController extends Controller
{
    /**
     * Mostrar el listado de superhéroes.
     */
    public function index(): View
    {
        $superheroes = Superheroe::orderBy('id', 'desc')->get();

        return view('superheroes.index', compact('superheroes'));
    }

    /**
     * Mostrar el formulario para crear un nuevo superhéroe.
     */
    public function create(): View
    {
        return view('superheroes.create');
    }

    /**
     * Almacenar un nuevo superhéroe en la base de datos.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nombre_real'           => 'required|string|max:100',
            'nombre_conocido'       => 'required|string|max:100',
            'fotografia'            => 'required|url|max:500',
            'informacion_adicional' => 'required|string',
        ], [
            'nombre_real.required'           => 'El nombre real es obligatorio.',
            'nombre_conocido.required'       => 'El nombre conocido es obligatorio.',
            'fotografia.required'            => 'La URL de la fotografía es obligatoria.',
            'fotografia.url'                 => 'La fotografía debe ser una URL válida.',
            'informacion_adicional.required' => 'La información adicional es obligatoria.',
        ]);

        Superheroe::create($data);

        return redirect()->route('superheroes.index')
            ->with('success', 'Superhéroe registrado exitosamente.');
    }

    /**
     * Mostrar el detalle de un superhéroe.
     */
    public function show(Superheroe $superheroe): View
    {
        return view('superheroes.show', compact('superheroe'));
    }

    /**
     * Mostrar el formulario para editar un superhéroe.
     */
    public function edit(Superheroe $superheroe): View
    {
        return view('superheroes.edit', compact('superheroe'));
    }

    /**
     * Actualizar un superhéroe en la base de datos.
     */
    public function update(Request $request, Superheroe $superheroe): RedirectResponse
    {
        $data = $request->validate([
            'nombre_real'           => 'required|string|max:100',
            'nombre_conocido'       => 'required|string|max:100',
            'fotografia'            => 'required|url|max:500',
            'informacion_adicional' => 'required|string',
        ], [
            'nombre_real.required'           => 'El nombre real es obligatorio.',
            'nombre_conocido.required'       => 'El nombre conocido es obligatorio.',
            'fotografia.required'            => 'La URL de la fotografía es obligatoria.',
            'fotografia.url'                 => 'La fotografía debe ser una URL válida.',
            'informacion_adicional.required' => 'La información adicional es obligatoria.',
        ]);

        $superheroe->update($data);

        return redirect()->route('superheroes.index')
            ->with('success', 'Superhéroe actualizado exitosamente.');
    }

    /**
     * Eliminar un superhéroe de la base de datos.
     */
    public function destroy(Superheroe $superheroe): RedirectResponse
    {
        $superheroe->delete();

        return redirect()->route('superheroes.index')
            ->with('success', 'Superhéroe eliminado exitosamente.');
    }
}
