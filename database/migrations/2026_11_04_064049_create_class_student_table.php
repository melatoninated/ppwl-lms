<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('class_student', function (Blueprint $table) {
            $table->id();

            $table->foreignId('mata_pelajaran_id')
                ->constrained('mata_pelajarans')
                ->cascadeOnDelete();

            $table->foreignId('student_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->timestamp('joined_at')->useCurrent();

            $table->timestamps();

            $table->unique(
                ['mata_pelajaran_id', 'student_id'],
                'class_student_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('class_student');
    }
};
