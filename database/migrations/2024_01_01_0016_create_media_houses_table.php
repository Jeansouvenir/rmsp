
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media_houses', function (Blueprint $table) { 
            $table->id(); 
            $table->string('name')->nullable();
            $table->foreignId('stakeholder_id')->constrained()->cascadeOnDelete(); 
            $table->enum('media_category', ['radio','tv', 'print', 'online', 'multimedia', 'community'])
            ->default('radio');
            $table->enum('ownership_type', ['public','private', 'faith-based', 'community', 'non-profit'])
            ->default('private');
            $table->enum('broadcast_scope', ['national','provincial', 'district', 'local', 'international'])
            ->default('national');
            $table->string('primary_language')->nullable();
            $table->string('secondary_language')->nullable(); 
            $table->text('editorial_focus')->nullable(); 
            $table->enum('licence_status', ['valid', 'expired'])->default('valid'); 
            $table->string('licence_issuer'); 
            $table->date('licence_expiry_date'); 
            $table->unsignedBigInteger('audience_size_estimate')->nullable();
            $table->unsignedBigInteger('newsroom_size')->nullable();
            $table->date('year_started_operations');
            $table->softDeletes();
            $table->timestamps(); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media_houses');
    }
};
