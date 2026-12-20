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
        Schema::create('inquiries', function (Blueprint $table) {
            $table->id();


            $table->foreignId('customer_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('subject');
            $table->text('message');

            $table->string('source')->default('website');

            $table->string('category')->nullable();
            $table->string('intent')->nullable();
            $table->string('priority')->nullable();

            $table->decimal('ai_confidence', 5, 4)->nullable();
            $table->text('ai_summary')->nullable();

            $table->string('status')->default('pending');

            $table->timestamps();

            $table->index(['category', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inquiries');
    }
};
