<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('user_clicks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attempt_id')->constrained('user_attempts')->cascadeOnDelete();
            $table->float('click_second', 8, 3);
            $table->integer('score_awarded')->default(0);
            $table->foreignId('threat_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('user_clicks');
    }
};