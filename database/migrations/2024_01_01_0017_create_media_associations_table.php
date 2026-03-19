
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media_associations', function (Blueprint $table) { 
            $table->id();
            $table->foreignId('stakeholder_id')->constrained()->cascadeOnDelete(); 
            $table->string('membership_type')->nullable(); 
            $table->string('target_group')->nullable(); 
            $table->string('area_of_work')->nullable(); 
            $table->unsignedBigInteger('number_of_members')->nullable(); 
            $table->string('services_offered')->nullable(); // create migration somehow...
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media_associations');
    }
};
