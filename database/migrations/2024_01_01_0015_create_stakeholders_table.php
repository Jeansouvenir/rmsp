
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stakeholders', function (Blueprint $table) { 
            $table->id();
            $table->string('name')->unique();
            $table->string('short_name')->nullable();
            $table->string('logo')->nullable();
            $table->dateTime('date_established');
            $table->enum('registration_status', ['active', 'inactive'])->default('active');
            $table->string('registration_number');
            $table->text('description')->nullable();
            $table->text('mission')->nullable();
            $table->text('vision')->nullable();
            $table->string('physical_address')->nullable();
            $table->foreignId('district_id')->constrained()->cascadeOnDelete();
            $table->foreignId('sector_id')->constrained()->cascadeOnDelete();
            $table->string('website')->nullable();
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->json('social_media_links')->nullable();
            $table->softDeletes();
            $table->timestamps();
            //$table->enum('status', ['active', 'inactive'])->default('active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stakeholders');
    }
};
