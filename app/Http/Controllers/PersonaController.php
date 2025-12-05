<?php

namespace App\Http\Controllers;

use App\Models\Persona;
use App\Http\Controllers\Controller;
use App\Http\Requests\PersonaRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class PersonaController extends Controller
{
    /**
     * Muestra una lista de todas las personas.
     */
    public function index(): JsonResponse
    {
        $personas = Persona::all();
        return response()->json($personas);
    }

    /**
     * Almacena un recurso recién creado en el almacenamiento.
     */
    public function store(PersonaRequest $request): JsonResponse
    {
        Persona::create($request->validated());
        return response()->json([
            'status' => true,
            'message' => 'Persona registrada correctamente', 
        ], 201);
    }
    
    /**
     * Muestra el recurso especificado (Persona) usando Route Model Binding.
     * * Laravel busca la persona usando la columna 'dni' gracias al método 
     * getRouteKeyName() en el modelo.
     */
    public function show(Persona $persona): JsonResponse
    {
        return response()->json([
            'status' => true,
            'data' => $persona
        ], 200);
    }

    /**
     * Actualiza el recurso especificado en el almacenamiento.
     */
    public function update(Request $request, Persona $persona): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:50',
            'lastname' => 'nullable|string',
            'dni' => 'required|string|max:8',
            'email' => 'nullable|string',
            'address' => 'nullable|string'
        ]);

        // La instancia $persona ya fue resuelta por Laravel.
        $persona->update($request->all());

        return response()->json($persona);
    }

    /**
     * Elimina el recurso especificado del almacenamiento.
     */
    public function destroy(Persona $persona): JsonResponse
    {
        // La instancia $persona ya fue resuelta por Laravel.
        $persona->delete();
        return response()->json(null, 204);
    }

    /**
     * Personaliza la respuesta JSON cuando la validación falla (generalmente se coloca 
     * en el Form Request, pero se mantiene aquí si no puedes moverlo).
     */
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'status' => false,
            'message' => 'Error de validación',
            'errors' => $validator->errors()
        ], 422));
    }
}