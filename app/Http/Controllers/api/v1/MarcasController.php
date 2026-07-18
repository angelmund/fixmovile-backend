<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\MarcaResource;
use Illuminate\Http\Request;
use App\Models\Marca;

class MarcasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Marca::query();

        // Buscar
        if ($request->filled('search')) {
            $query->where('nombre', 'ILIKE', '%' . $request->search . '%' )->orWhere('id', $request->search);
        }

        // Ordenamiento
        $sortBy = $request->get('sortBy', 'id');
        $sortDir = $request->get('sortDir', 'asc');

        $query->orderBy($sortBy, $sortDir);

        // Cantidad por página
        $perPage = $request->get('perPage', 10);

        return MarcaResource::collection(
            $query->paginate($perPage)
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
