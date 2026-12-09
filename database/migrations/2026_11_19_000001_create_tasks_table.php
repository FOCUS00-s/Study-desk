<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title', 90);
            $table->string('subject', 30);
            $table->date('due');
            $table->string('priority', 10)->default('normal');
            $table->text('notes')->nullable();
            $table->boolean('done')->default(false);
            $table->timestamps();
            $table->index(['user_id', 'due']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
