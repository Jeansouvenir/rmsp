
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('progress_reports', function (Blueprint $table) { 
            $table->id(); 
            $table->foreignId('planned_activity_id')->constrained()->cascadeOnDelete(); 
            $table->enum('reporting_period', ['daily', 'weekly', 'monthly', 'quarterly', 'semiannual', 'annual'])->default('daily'); 
            $table->text('progress_description')->nullable(); 
            $table->decimal('achieved_value', 10,2)->nullable(); 
            $table->string('evidence_document')->nullable(); 
            $table->date('submitted_date')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('progress_reports');
    }
};
