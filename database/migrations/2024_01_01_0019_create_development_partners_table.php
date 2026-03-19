
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('development_partners', function (Blueprint $table) { 
            $table->id(); 
            $table->foreignId('stakeholder_id')->constrained()->cascadeOnDelete(); 
            $table->string('partner_type'); 
            $table->string('thematic_focus')->nullable(); 
            $table->string('support_type')->nullable();
            $table->string('operational_period')->nullable(); 
            $table->string('geographic_scope')->nullable(); 
            $table->softDeletes();
            $table->timestamps(); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('development_partners');
    }
};
