<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('aspirations', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Siswa yang melapor
        $table->string('subject'); // Judul singkat laporan
        $table->text('description'); // Detail kerusakan/saran
        $table->string('category'); // Kategori sarana (bisa dibuat tabel terpisah nanti)
        $table->string('photo')->nullable(); // Foto bukti kerusakan
        $table->enum('status', ['pending', 'process', 'done'])->default('pending');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aspirations');
    }
};
