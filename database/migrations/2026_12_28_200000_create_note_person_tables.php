<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('family_note_members', function (Blueprint $table) {
            $table->foreignId('note_id')->constrained('family_notes')->cascadeOnDelete();
            $table->foreignId('family_member_id')->constrained('family_members')->cascadeOnDelete();
            $table->primary(['note_id', 'family_member_id']);
        });

        Schema::create('family_note_children', function (Blueprint $table) {
            $table->foreignId('note_id')->constrained('family_notes')->cascadeOnDelete();
            $table->foreignId('family_child_id')->constrained('family_children')->cascadeOnDelete();
            $table->primary(['note_id', 'family_child_id']);
        });

        DB::table('family_note_members')->insertUsing(
            ['note_id', 'family_member_id'],
            DB::table('family_notes')
                ->join('family_members', 'family_members.id', '=', 'family_notes.attached_family_member_id')
                ->whereColumn('family_members.family_id', 'family_notes.family_id')
                ->whereNull('family_members.deleted_at')
                ->select('family_notes.id', 'family_members.id'),
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('family_note_children');
        Schema::dropIfExists('family_note_members');
    }
};
