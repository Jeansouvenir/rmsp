
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('journalist_profiles', function (Blueprint $table) { 
            $table->id(); 
            $table->string('full_name');
            $table->enum('gender', ['male','female', 'other']);
            $table->date('date_of_birth');
            $table->string('email')->unique();
            $table->string('phone')->unique();
            $table->enum('accreditation_status', ['active','inactive'])->default('active');
            $table->string('press_card_number');
            $table->text('specialization')->nullable();
            $table->foreignId('district_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('sector_id')->nullable()->constrained()->nullOnDelete();
            $table->text('disability_inclusion_info')->nullable();
            $table->text('bio')->nullable();
            $table->string('photo')->nullable();
            $table->enum('public_visibility_status', ['active','inactive'])->default('active');
            $table->softDeletes();
            $table->timestamps(); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('journalist_profiles');
    }
};
