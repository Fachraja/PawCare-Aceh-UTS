<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Role yang dipakai: admin, owner, adopter.
     * Role lama ("user") dipindahkan menjadi "adopter".
     */
    public function up(): void
    {
        DB::table('users')->where('role', 'user')->update(['role' => 'adopter']);

        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('adopter')->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('user')->change();
        });

        DB::table('users')->where('role', 'adopter')->update(['role' => 'user']);
    }
};
