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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description');
            $table->string('event_type')->nullable();
            $table->string('venue');
            // $table->string('district');
            $table->foreignId('district_id');
            $table->dateTime('start_date');
            $table->dateTime('end_date');
            $table->foreignId('stakeholder_id');
            $table->foreignId('event_category_id');
            $table->foreignId('event_tag_id');
            $table->string('contact_person');
            $table->string('registration_link');
            $table->enum('visibility_status', ['active', 'inactive'])->default('active');
            $table->string('event_report')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
