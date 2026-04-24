<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('photos', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('description')->nullable();
            $table->string('image_mime');
        });

        DB::statement('ALTER TABLE photos ADD image_data LONGBLOB');
    }

    public function down(): void
    {
        Schema::dropIfExists('photos');
    }
};