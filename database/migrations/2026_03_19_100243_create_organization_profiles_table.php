<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('organization_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('unique_id');
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->unique();
            $table->foreignId('organization_profile_category_id');
            $table->foreignId('media_type_id')->nullable();
            $table->enum('ownership_type', ['public','private', 'non_profit','faith-based', ])->default('private');
            $table->date('established_date');
            $table->enum('coverage_area', ['national','province', 'district'])->nullable();
            // to get district and sector data
            $table->foreignId('district_id')->constrained('districts')->onDelete('restrict');
            $table->foreignId('sector_id')->constrained('sectors')->onDelete('restrict');
            $table->string('website')->nullable();
            $table->json('social_media')->nullable();
            $table->text('description')->nullable();
            $table->text('services')->nullable();
            $table->enum('status', ['draft','verified'])->default('draft');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organization_profiles');
    }
};
