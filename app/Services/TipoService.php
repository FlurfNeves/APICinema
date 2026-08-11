<?php

namespace App\Services;

use App\Models\Tipo;

class TipoService
{
    public function getAll()
    {
        return Tipo::all();
    }

    public function find($id)
    {
        return Tipo::find($id);
    }

    public function create(array $data)
    {
        return Tipo::create($data);
    }
}
