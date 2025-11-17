<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('datalansia', function (Blueprint $table) {
            if (!Schema::hasColumn('datalansia', 'id_keluarga')) {
                $table->unsignedBigInteger('id_keluarga')->nullable()->after('id');
                $table->foreign('id_keluarga')->references('id')->on('keluarga')->onDelete('cascade');
            }
        });
    }

    public function down(): void
    {
        Schema::table('datalansia', function (Blueprint $table) {
            if (Schema::hasColumn('datalansia', 'id_keluarga')) {
                $table->dropForeign(['id_keluarga']);
                $table->dropColumn('id_keluarga');
            }
        });
    }
};
