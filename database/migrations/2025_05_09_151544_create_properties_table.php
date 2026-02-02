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
        // 1. Tabel Kontrakan (properties)
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('address');
            $table->string('city');
            $table->string('province');
            $table->string('postal_code')->nullable();
            $table->string('type'); // Tipe kontrakan 'Room', 'House','Boarding House'
            $table->enum('class_type', ['kelas_1', 'kelas_2', 'kelas_3'])->default('kelas_3');
            $table->integer('size'); // Ukuran dalam meter persegi
            $table->integer('bedrooms')->default(1);
            $table->integer('bathrooms')->default(1);
            $table->boolean('is_furnished')->default(false);
            $table->boolean('has_ac')->default(false);
            $table->boolean('has_water_heater')->default(false);
            $table->boolean('has_wifi')->default(false);
            $table->boolean('has_parking')->default(false);
            $table->decimal('monthly_price', 12, 2); // Harga sewa bulanan
             $table->decimal('daily_price', 12, 2); //HARGA HARIAN
            $table->enum('status', ['available', 'booked', 'maintenance'])->default('available');
            $table->date('available_from')->nullable();
            $table->unsignedBigInteger('created_by'); // Admin yang membuat data
            $table->foreign('created_by')->references('id')->on('users')->onDelete('restrict');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
