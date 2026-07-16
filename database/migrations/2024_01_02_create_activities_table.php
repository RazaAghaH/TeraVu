<?php
// ============================================================
// MIGRASI: Tabel activities
// Relasi  : user_id → users.id (foreign key)
// Proyek  : Eco Step – Carbon Tracker (SDGs Lingkungan)
// ============================================================

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activities', function (Blueprint $table) {
            $table->id();

            // Foreign Key ke tabel users
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade');

            $table->string('name');                    // Nama aktivitas lingkungan
            $table->enum('category', [                // Kategori SDGs
                'transport',
                'energy',
                'food',
                'waste',
                'other',
            ])->default('other');
            $table->decimal('carbon_value', 8, 2);    // Nilai CO₂ yang dikurangi (kg)
            $table->date('date');                      // Tanggal aktivitas
            $table->text('description')->nullable();   // Deskripsi opsional
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
