
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contacts', function (Blueprint $table) { 
            $table->id(); 
            $table->foreignId('stakeholder_id')->constrained()->cascadeOnDelete(); 
            $table->string('full_name'); 
            $table->string('position_title'); 
            $table->string('email')->nullable(); 
            $table->string('phone')->nullable(); 
            $table->string('preferred_contact')->nullable(); 
            $table->enum('status', ['active', 'inactive'])->default('active'); 
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};
