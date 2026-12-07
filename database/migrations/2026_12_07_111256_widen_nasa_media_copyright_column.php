<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('nasa_media', function (Blueprint $table) {
            $table->text('copyright')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('nasa_media', function (Blueprint $table) {
            $table->string('copyright')->nullable()->change();
        });
    }
};
