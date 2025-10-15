<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('threats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('video_id')->constrained()->cascadeOnDelete();
            $table->integer('second_mark');
            $table->integer('max_score')->default(5);
            $table->integer('pre_awareness_window')->default(3);
            $table->integer('decrement_per_second')->default(1);
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('threats');
    }
};