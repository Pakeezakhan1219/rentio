
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');

            // Property location
            $table->string('country')->default('Pakistan');
            $table->string('city');
            $table->string('area');
            $table->text('address')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            // Property details
            $table->enum('property_type', [
                'house',
                'apartment',
                'portion',
                'room',
                'hostel',
                'commercial'
            ]);

            $table->unsignedTinyInteger('bedrooms')->default(0);
            $table->unsignedTinyInteger('bathrooms')->default(0);
            $table->unsignedSmallInteger('area_size')->nullable();
            $table->string('area_unit')->default('marla');
            $table->boolean('furnished')->default(false);

            // Rental details
            $table->enum('rental_type', [
                'daily',
                'weekly',
                'monthly'
            ]);

            $table->decimal('price', 12, 2);
            $table->decimal('security_deposit', 12, 2)->nullable();
            $table->decimal('advance_rent', 12, 2)->nullable();

            // Listing status
            $table->enum('status', [
                'pending',
                'approved',
                'rejected',
                'rented',
                'inactive'
            ])->default('pending');

            $table->boolean('is_verified')->default(false);

            $table->timestamps();

            $table->index(['city', 'area']);
            $table->index(['property_type', 'rental_type']);
            $table->index(['price', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
