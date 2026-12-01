<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ubah kolom status pada tabel equipments agar mendukung nilai 'maintenance'.
     */
    public function up(): void
    {
        Schema::table('equipments', function (Blueprint $table) {
            $table->string('status', 50)->default('available')->change();
        });
    }

    /**
     * Kembalikan kolom status ke enum awal.
     */
    public function down(): void
    {
        DB::table('equipments')
            ->whereNotIn('status', ['available', 'borrowed'])
            ->update(['status' => 'available']);

        Schema::table('equipments', function (Blueprint $table) {
            $table->enum('status', ['available', 'borrowed'])->default('available')->change();
        });
    }
};
