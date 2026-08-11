<?php

namespace App\Http\Controllers;

use OpenApi\Attributes as OA;
use Illuminate\Http\Request;
use App\Services\TipoService;

class TipoController extends Controller
{
    protected $service;

    public function __construct(TipoService $service)
    {
        $this->service = $service;
    }

    #[OA\Get(path: "/api/tipos", summary: "Listar tipos")]
    #[OA\Response(response: 200, description: "Lista de tipos")]
    public function index()
    {
        $tipos = $this->service->getAll();
        return response()->json(['tipos' => $tipos]);
    }

    #[OA\Post(path: "/api/tipos", summary: "Criar tipo", security: [["bearerAuth" => []]])]
    #[OA\RequestBody(content: new OA\JsonContent(properties: [new OA\Property(property: "nome", type: "string")]))]
    #[OA\Response(response: 201, description: "Criado")]
    public function store(Request $request)
    {
        $data = $request->validate([
            'nome' => 'required|string|max:255'
        ]);

        $tipo = $this->service->create($data);
        return response()->json($tipo, 201);
    }
}
