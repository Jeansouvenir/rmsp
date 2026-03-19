
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ssp_outputs', function (Blueprint $table) { 
            $table->id(); 
            $table->foreignId('ssp_outcome_id')->constrained()->cascadeOnDelete(); 
            $table->string('title'); 
            $table->text('description')->nullable(); 
            $table->softDeletes();
            $table->timestamps(); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ssp_outputs');
    }
};
