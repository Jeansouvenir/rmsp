
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('indicators', function (Blueprint $table) { 
            $table->id(); 
            $table->string('name'); 
            $table->string('indicator_type'); 
            $table->string('unit_of_measure')->nullable(); 
            $table->foreignId('sector_priority_id')->constrained()->cascadeOnDelete();
            $table->text('description')->nullable(); 
            $table->date('submitted_date')->nullable(); 
            $table->enum('status', ['approved', 'draft'])->default('draft'); 
            $table->softDeletes();
            $table->timestamps(); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('indicators');
    }
};
