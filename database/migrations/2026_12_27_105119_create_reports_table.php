<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();

            // User reporting the listing
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Reported property
            $table->foreignId('property_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->enum('reason', [
                'fake_listing',
                'incorrect_information',
                'fraud',
                'inappropriate_content',
                'other'
            ]);

            $table->text('description')->nullable();

            $table->enum('status', [
                'pending',
                'reviewed',
                'resolved',
                'dismissed'
            ])->default('pending');

            $table->timestamps();

            $table->index(['property_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};