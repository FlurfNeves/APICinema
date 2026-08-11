<?php

namespace App\Services;

use App\Models\Equipamento;

class EquipamentoService
{
    public function getAll()
    {
        return Equipamento::with('tipo')->get();
    }

    public function find($id)
    {
        return Equipamento::with('tipo')->find($id);
    }

    public function create(array $data)
    {
        $equipamento = Equipamento::create($data);
        return $equipamento->load('tipo');
    }

    public function update($id, array $data)
    {
        $equipamento = Equipamento::find($id);
        if ($equipamento) {
            $equipamento->update($data);
            return $equipamento->load('tipo');
        }
        return null;
    }

    public function delete($id)
    {
        $equipamento = Equipamento::find($id);
        if ($equipamento) {
            return $equipamento->delete();
        }
        return false;
    }
}
