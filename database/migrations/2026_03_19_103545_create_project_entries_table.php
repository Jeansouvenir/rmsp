<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('project_entries', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('implementer')->nullable();
            $table->string('partners')->nullable();
            $table->date('start_date');
            $table->date('end_date');
            $table->enum('status', ['planned', 'ongoing','completed'])->default('ongoing');
            $table->enum('geographic_coverage', ['international', 'national','provincial', 'district', 'sector'])->default('national');
            $table->string('themes')->nullable();
            $table->text('objectives')->nullable();
            $table->text('outputs')->nullable();
            $table->string('links_to_evidence')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_entries');
    }
};
