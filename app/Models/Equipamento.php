<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipamento extends Model
{
    use HasFactory;

    protected $table = 'equipamentos';
    protected $fillable = ['nome', 'tipo_id'];

    public function tipo()
    {
        return $this->belongsTo(Tipo::class);
    }
}
