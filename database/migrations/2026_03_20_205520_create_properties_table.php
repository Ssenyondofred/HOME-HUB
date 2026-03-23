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
            $table->string('title');                        // e.g. "Luxury 3-Bedroom Apartment in Kololo"
            $table->foreignId('type_id')->constrained('property_types')->onDelete('restrict');
            $table->foreignId('owner_id')->constrained('users')->onDelete('restrict');     // property owner
            $table->foreignId('created_by')->constrained('users')->onDelete('restrict');
            $table->foreignId('village_id')->nullable()->constrained('villages')->onDelete('set null');
            $table->text('location_description')->nullable(); // e.g. "Near Garden City Mall, 5 min walk to Acacia Mall"
            $table->integer('units')->default(1);             // number of units / apartments in the building
            $table->decimal('rent_fee', 12, 2)->nullable();   // monthly or per period
            $table->integer('fee_duration_days')->default(30); // e.g. 30 = monthly, 365 = yearly
            $table->text('description')->nullable();
            $table->string('display_image')->nullable();      // filename or path to main photo
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};