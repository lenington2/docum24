<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImportRule extends Model
{
    protected $fillable = [
        'user_id', 'provider', 'name', 'filters',
        'proyecto_id', 'categoria_id', 'tipologia_id',
        'auto_categorize', 'active', 'frequency',
        'last_run_at', 'imported_count',
    ];

    protected $casts = [
        'filters' => 'array',
        'auto_categorize' => 'boolean',
        'active' => 'boolean',
        'last_run_at' => 'datetime',
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function proyecto() { return $this->belongsTo(Proyecto::class); }
    public function categoria() { return $this->belongsTo(Categoria::class); }
    public function tipologia() { return $this->belongsTo(Tipologia::class); }
}
