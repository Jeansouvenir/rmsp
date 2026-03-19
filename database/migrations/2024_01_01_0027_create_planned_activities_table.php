
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('planned_activities', function (Blueprint $table) { 
            $table->id(); 
            $table->foreignId('stakeholder_plan_id')->constrained()->cascadeOnDelete(); 
            $table->string('title'); 
            $table->text('description')->nullable(); 
            $table->date('start_date'); 
            $table->date('end_date'); 
            $table->string('location'); 
            $table->text('expected_output'); 
            $table->text('responsible_unit'); 
            $table->decimal('budget', 10,2); 
            $table->softDeletes();
            $table->timestamps(); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('planned_activities');
    }
};
