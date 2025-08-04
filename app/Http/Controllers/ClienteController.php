<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class ClienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clientes = Cliente::activos()
            ->orderBy('fecha_registro', 'desc')
            ->get(['id', 'nombre', 'correo', 'telefono', 'direccion', 'estado', 'fecha_registro']);

        return view('clientes.index', compact('clientes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $estados = Cliente::getEstados();
        return view('clientes.create', compact('estados'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate(Cliente::rules());
            
            // Verificar si el correo ya existe
            if (Cliente::where('correo', $validated['correo'])->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'El correo electrónico ya está registrado.'
                ], 422);
            }

            $cliente = Cliente::create([
                'nombre' => $validated['nombre'],
                'correo' => $validated['correo'],
                'telefono' => $validated['telefono'],
                'direccion' => $validated['direccion'],
                'estado' => $validated['estado'],
                'fecha_registro' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Cliente creado exitosamente.',
                'cliente' => $cliente
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación.',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear el cliente: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Cliente $cliente)
    {
        return view('clientes.show', compact('cliente'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cliente $cliente)
    {
        $estados = Cliente::getEstados();
        return view('clientes.edit', compact('cliente', 'estados'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cliente $cliente)
    {
        try {
            $validated = $request->validate(Cliente::rules($cliente->id));
            
            // Verificar si el correo ya existe en otro cliente
            $correoExiste = Cliente::where('correo', $validated['correo'])
                ->where('id', '!=', $cliente->id)
                ->exists();
                
            if ($correoExiste) {
                return response()->json([
                    'success' => false,
                    'message' => 'El correo electrónico ya está registrado por otro cliente.'
                ], 422);
            }

            $cliente->update([
                'nombre' => $validated['nombre'],
                'correo' => $validated['correo'],
                'telefono' => $validated['telefono'],
                'direccion' => $validated['direccion'],
                'estado' => $validated['estado'],
                'fecha_modificacion' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Cliente actualizado exitosamente.',
                'cliente' => $cliente
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación.',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar el cliente: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cliente $cliente)
    {
        try {
            $cliente->delete();
            return response()->json([
                'success' => true,
                'message' => 'Cliente eliminado exitosamente.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar el cliente: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * API para obtener clientes activos
     */
    public function getClientesActivos()
    {
        $clientes = Cliente::activos()
            ->orderBy('fecha_registro', 'desc')
            ->get(['id', 'nombre', 'correo', 'telefono']);

        return response()->json([
            'success' => true,
            'clientes' => $clientes
        ]);
    }
}
