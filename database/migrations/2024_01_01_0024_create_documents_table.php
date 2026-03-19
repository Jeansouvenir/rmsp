
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) { 
            $table->id(); 
            $table->string('title'); 
            $table->string('document_type'); 
            $table->text('summary'); 
            $table->string('file_path'); 
            $table->date('publication_date'); 
            $table->string('authoring_organisation'); 
            $table->foreignId('stakeholder_id')->nullable()->constrained()->nullOnDelete(); 
            $table->foreignId('theme_id')->nullable()->constrained()->nullOnDelete(); 
            $table->json('keywords')->nullable();
            $table->json('languages')->nullable();
            $table->string('access_level')->nullable();
            $table->date('date_uploaded')->nullable();
            //$table->foreignId('category_id')->nullable()->constrained()->nullOnDelete(); 
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->softDeletes(); 
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
