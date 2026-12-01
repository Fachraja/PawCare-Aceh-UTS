<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel adoption_requests dari UTS hanya berisi id + timestamps (belum dipakai),
     * jadi dibuat ulang dengan kolom lengkap.
     */
    public function up(): void
    {
        Schema::dropIfExists('adoption_requests');

        Schema::create('adoption_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cat_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // adopter
            $table->string('nomor_hp', 20);
            $table->text('alasan');
            $table->string('status')->default('menunggu'); // menunggu | disetujui | ditolak
            $table->text('catatan_admin')->nullable();
            $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('adoption_requests');

        Schema::create('adoption_requests', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
        });
    }
};
