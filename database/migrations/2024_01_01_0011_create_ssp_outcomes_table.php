
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ssp_outcomes', function (Blueprint $table) { 
            $table->id(); 
            $table->string('title'); 
            $table->text('description'); 
            $table->string('reference_document'); 
            $table->softDeletes();
            $table->timestamps(); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ssp_outcomes');
    }
};
