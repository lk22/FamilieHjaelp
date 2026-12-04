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
        Schema::create('calendar_events', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index('user_id_index');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->unsignedBigInteger('family_id')->index('family_id_index');
            $table->foreign('family_id')->references('id')->on('families')->onDelete('cascade');
            $table->unsignedBigInteger('tagged_family_member_id');
            $table->foreign('tagged_family_member_id')->references('id')->on('family_members')->onDelete('cascade');
            $table->string('title');
            $table->datetime('start_datetime')->index('start_datetime_index');
            $table->datetime('end_datetime')->index('end_datetime_index');
            $table->boolean('is_all_day');
            $table->unsignedBigInteger('category_id');
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
            $table->string('color_code');
            $table->string('location');
            $table->boolean('has_reminder');
            $table->integer('reminder_minutes_before');
            $table->boolean('is_recurring');
            $table->string('recurrence_pattern');
            $table->boolean('is_archived');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('calendar_events');
    }
};
