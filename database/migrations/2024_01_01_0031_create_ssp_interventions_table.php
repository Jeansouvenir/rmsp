
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ssp_interventions', function (Blueprint $table) { 
            // revise db
            $table->id(); 
            $table->foreignId('ssp_output_id')->constrained()->cascadeOnDelete(); 
            $table->foreignId('institution_id')->constrained()->cascadeOnDelete(); 
            $table->string('title');
            $table->text('description'); 
            $table->softDeletes();
            $table->timestamps(); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ssp_interventions');
    }
};
