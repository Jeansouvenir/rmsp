
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ssp_indicators', function (Blueprint $table) { 
            $table->id(); 
            $table->foreignId('ssp_intervention_id')->constrained()->cascadeOnDelete(); 
            $table->string('name'); 
            $table->string('unit_of_measure')->nullable();
            $table->string('baseline')->nullable();
            $table->decimal('target')->nullable(); 
            $table->enum('reporting_frequency', ['daily', 'weekly', 'monthly', 'quarterly', 'semiannual', 'annual'])->default('daily');
            $table->softDeletes();
            $table->timestamps(); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ssp_indicators');
    }
};
