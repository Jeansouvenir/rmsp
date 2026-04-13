<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('journalist_media_house', function (Blueprint $table) {
            $table->id();
            $table->foreignId('journalist_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('media_house_id')->constrained()->cascadeOnDelete();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('journalist_media_house');
    }
};