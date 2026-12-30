<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inquiries', function (Blueprint $table) {
            $table->id();

            // Property being discussed
            $table->foreignId('property_id')
                ->constrained()
                ->cascadeOnDelete();

            // Person sending the inquiry
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('subject')->nullable();
            $table->text('message');

            $table->enum('status', [
                'new',
                'read',
                'replied',
                'closed'
            ])->default('new');

            $table->timestamps();

            $table->index(['property_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inquiries');
    }
};