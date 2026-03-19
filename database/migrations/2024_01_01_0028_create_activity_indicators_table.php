
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_indicators', function (Blueprint $table) { 
            $table->id();
            //$table->foreignId('activity_id')->constrained()->cascadeOnDelete(); 
            $table->foreignId('planned_activity_id')->constrained()->cascadeOnDelete(); 
            $table->foreignId('indicator_id')->constrained()->cascadeOnDelete(); 
            $table->text('baseline')->nullable(); 
            $table->decimal('current_value', 10,2)->nullable(); 
            $table->decimal('target_value', 10,2)->nullable(); 
            $table->enum('reporting_frequency', ['daily', 'weekly', 'monthly', 'quarterly', 'semiannual', 'annual'])->default('daily'); 
            $table->unique(['planned_activity_id','indicator_id']); 
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_indicators');
    }
};
