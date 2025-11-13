<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('datalansia', function (Blueprint $table) {
            $table->string('no_kamar_lansia', 50)->nullable();
            $table->string('status_lansia', 50)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('datalansia', function (Blueprint $table) {
            $table->dropColumn(['no_kamar_lansia', 'status_lansia']);
        });
    }
};
