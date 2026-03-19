
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('institutions', function (Blueprint $table) { 
            $table->id(); 
            $table->foreignId('stakeholder_id')->constrained()->cascadeOnDelete(); 
            $table->string('institution_role')->nullable(); 
            $table->text('legal_mandate')->nullable(); 
            $table->text('jurisdiction')->nullable(); 
            $table->string('services_provided')->nullable(); 
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('institutions');
    }
};
