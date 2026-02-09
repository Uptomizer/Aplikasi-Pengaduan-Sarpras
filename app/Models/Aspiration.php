<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aspiration extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'subject', 'description', 'category', 'photo', 'status'];

    /**
     * Relasi ke User (Siswa)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * PERBAIKAN: Relasi ke Feedback
     * Aspirasi memiliki satu Feedback (One-to-One)
     */
    public function feedback()
    {
        return $this->hasOne(Feedback::class, 'aspiration_id');
    }
}