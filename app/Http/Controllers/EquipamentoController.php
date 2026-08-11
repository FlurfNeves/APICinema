<?php

namespace App\Http\Controllers;

use OpenApi\Annotations as OA;

use Illuminate\Http\Request;
use App\Services\EquipamentoService;

class EquipamentoController extends Controller
{
    protected $service;

    public function __construct(EquipamentoService $service)
    {
        $this->service = $service;
    }

    
    public function index()
    {
        $equipamentos = $this->service->getAll();
        return response()->json(['equipamentos' => $equipamentos]);
    }

    
    public function show($id)
    {
        $equipamento = $this->service->find($id);
        if (!$equipamento) {
            return response()->json(['error' => 'Não encontrado'], 404);
        }
        return response()->json($equipamento);
    }

    
    public function store(Request $request)
    {
        $data = $request->validate([
            'nome' => 'required|string|max:255',
            'tipo_id' => 'required|exists:tipos,id'
        ]);

        $equipamento = $this->service->create($data);
        return response()->json($equipamento, 201);
    }

    
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'nome' => 'sometimes|string|max:255',
            'tipo_id' => 'sometimes|exists:tipos,id'
        ]);

        $equipamento = $this->service->update($id, $data);
        
        if (!$equipamento) {
            return response()->json(['error' => 'Não encontrado'], 404);
        }

        return response()->json($equipamento);
    }

    
    public function destroy($id)
    {
        $deleted = $this->service->delete($id);
        
        if (!$deleted) {
            return response()->json(['error' => 'Não encontrado'], 404);
        }

        return response()->json(['success' => ['text' => 'equipamento removido']]);
    }
}
