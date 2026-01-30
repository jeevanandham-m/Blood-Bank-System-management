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
        Schema::create('donors', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('donor_name');
            $table->string('contact_number');
            $table->string('blood_type'); 
            $table->string('location');
            $table->json('health_assessment')->nullable();
            $table->date('appointment_date')->nullable();
            

            $table->enum('approval_status', ['pending', 'approved', 'rejected'])
                ->default('pending');
            $table->date('last_donation_date')->nullable(); 
            $table->timestamps();
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donors');
    }
};
