<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany; // 👈 faltaba

class Table extends Model
{
    protected $fillable = ['number', 'capacity', 'is_active'];

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function isAvailable(string $date, string $time): bool
    {
        return !$this->reservations()
            ->where('date', $date)
            ->where('time', $time)
            ->whereIn('status', ['pendiente', 'confirmada'])
            ->exists();
    }
}