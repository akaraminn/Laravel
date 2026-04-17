<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    /**
     * Atribut yang boleh diisi (mass assignable).
     * Sesuaikan dengan kolom yang kamu buat di migration.
     */
    protected $fillable = [
        'user_id',
        'title',
        'description',
    ];

    /**
     * Relasi ke model User (Kebalikan dari hasMany).
     * Banyak Task dimiliki oleh satu User.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}