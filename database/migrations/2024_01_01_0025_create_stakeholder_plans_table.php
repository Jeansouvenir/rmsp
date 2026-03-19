
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stakeholder_plans', function (Blueprint $table) { 
            $table->id(); 
            $table->foreignId('stakeholder_id')->constrained()->cascadeOnDelete(); 
            $table->string('title'); 
            $table->text('description'); 
            $table->string('strategic_objectives'); 
            $table->date('date')->nullable(); 
            $table->decimal('planned_budget', 10,2); 
            $table->softDeletes();
            $table->timestamps(); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stakeholder_plans');
    }
};
