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
        Schema::table('document_records', function (Blueprint $table) {
            $table->foreignId('document_record_tag_id')
                ->nullable() // Allows documents without a tag
                ->after('document_record_category_id') // Positions it logically in the DB
                ->constrained('document_record_tags') // Links to the tags table
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('document_records', function (Blueprint $table) {
            $table->dropForeign(['document_record_tag_id']);
            $table->dropColumn('document_record_tag_id');
        });
    }
};
