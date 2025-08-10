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
        Schema::create('laundry_receive', function (Blueprint $table) {
            $table->id();
            $table->foreignId('send_id')->constrained('laundry_send')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('towel_type_id')->constrained('towel_types')->onDelete('cascade')->onUpdate('cascade');
            $table->date('receive_date');
            $table->unsignedInteger('quantity_received');
            $table->string('note', 255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laundry_receive');
    }
};
