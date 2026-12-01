<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = ['user_id', 'nome', 'cognome', 'telefono', 'email', 'azienda', 'note'];

    public function user() { return $this->belongsTo(User::class); }

    public function fullName(): string {
        return trim($this->nome . ' ' . ($this->cognome ?? ''));
    }

    /**
     * Buscar contacto por nombre (fuzzy)
     */
    public static function findByName(int $userId, string $name): ?self
    {
        $lower = strtolower(trim($name));

        // Match exacto nombre
        $c = self::where('user_id', $userId)
            ->whereRaw('LOWER(nome) = ?', [$lower])
            ->first();
        if ($c) return $c;

        // Match nombre + cognome
        $c = self::where('user_id', $userId)
            ->whereRaw("LOWER(CONCAT(nome, ' ', COALESCE(cognome, ''))) = ?", [$lower])
            ->first();
        if ($c) return $c;

        // Match parcial (el nombre contiene el texto)
        $c = self::where('user_id', $userId)
            ->where(function($q) use ($lower) {
                $q->whereRaw('LOWER(nome) LIKE ?', ["%{$lower}%"])
                  ->orWhereRaw('LOWER(cognome) LIKE ?', ["%{$lower}%"])
                  ->orWhereRaw("LOWER(CONCAT(nome, ' ', COALESCE(cognome, ''))) LIKE ?", ["%{$lower}%"]);
            })
            ->first();
        return $c;
    }
}
