<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('master_bukus', function (Blueprint $table) {
            if (!Schema::hasColumn('master_bukus', 'cover')) {
                $table->string('cover')->nullable()->after('deskripsi');
            }
        });
    }

    public function down(): void
    {
        Schema::table('master_bukus', function (Blueprint $table) {
            $table->dropColumn('cover');
        });
    }
};