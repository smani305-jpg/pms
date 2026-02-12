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
         Schema::create('parking', function (Blueprint $table) {
            $table->id();
            $table->string('slot_number', 20);
            $table->string('vehicle_type', 20);
            $table->string('vehicle_number', 50);
            $table->dateTime('entry_time')->useCurrent();
            $table->dateTime('exit_time')->nullable();
             $table->decimal('total_hours', 20, 2)->change();
            $table->integer('fee')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users');
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parkings');
    }
};
