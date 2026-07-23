<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Item extends Model
{
    protected $table = 'itens';
    protected $primaryKey = 'id';
    protected $fillable = ['id', 'idUser', 'idTipo', 'nome', 'descricao', 'endereco', 'contato', 'latitude', 'longitude', 'data', 'ativo'];
    protected $casts = ['data' => 'date'];
    public function users() : BelongsTo
    {
        return $this->belongsTo(User::class, 'id', 'idUser');
    }

    public function fotos() : HasMany
    {
        return $this->hasMany(Foto::class, 'idItem', 'id');
    }

    public function tipo() : BelongsTo 
    {
        return $this->belongsTo(Tipo::class, 'id', 'idTipo');
    }
}
