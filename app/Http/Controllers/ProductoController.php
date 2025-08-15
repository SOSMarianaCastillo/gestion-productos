<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Bodega;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProductoController extends Controller
{
    /**
     * Muestra la lista de productos, con filtros opcionales.
     */
    public function index(Request $request)
    {
        $productos = Producto::with('bodega')
            ->when($request->input('search'), function ($query, $search) {
                $query->where('nombre', 'like', "%{$search}%");
            })
            ->when($request->input('status'), function ($query, $status) {
                if ($status !== 'todos') {
                    $query->where('estado', $status);
                }
            })
            ->get();
        
        return Inertia::render('Dashboard', [
            'productos' => $productos,
            'bodegas' => Bodega::all(),
            'filters' => $request->only(['search', 'status'])
        ]);
    }

    /**
     * Guarda un nuevo producto en la base de datos.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nombre' => 'required|string|max:255',
            'codigo' => 'required|string|unique:productos,codigo',
            'existencia' => 'required|integer|min:0',
            'id_bodega' => 'required|integer|exists:bodegas,id',
            'descripcion' => 'required|string',
        ]);

        Producto::create($validatedData);

        return redirect()->back()->with('success', 'Producto creado.');
    }

    /**
     * Actualiza un producto existente.
     */
    public function update(Request $request, Producto $producto)
    {
        $validatedData = $request->validate([
            'nombre'      => 'required|string|max:255',
            'existencia'  => 'required|integer|min:0',
            'descripcion' => 'nullable|string',
            'estado'      => 'required|in:activo,inactivo,pendiente',
        ]);

        $producto->update($validatedData);

        return redirect()->back()->with('success', 'Producto actualizado.');
    }

    /**
     * Elimina un producto de la base de datos.
     */
    public function destroy(Producto $producto)
    {
        $producto->delete();

        return redirect()->back()->with('success', 'Producto eliminado.');
    }
}