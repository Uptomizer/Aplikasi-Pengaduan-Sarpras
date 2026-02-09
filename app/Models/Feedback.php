<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    use HasFactory;

    // Tambahkan baris ini untuk memastikan Laravel mencari tabel yang benar
    protected $table = 'feedbacks';

    protected $fillable = ['aspiration_id', 'feedback_message'];

    public function aspiration()
    {
        return $this->belongsTo(Aspiration::class);
    }
}