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
        Schema::create('file_storages', function (Blueprint $table) {
            $table->id();
            $table->string('integrate_id');
            $table->string('storage');
            $table->string('file_name');
            $table->string('extension')->nullable();
            $table->bigInteger('file_size')->nullable();
            $table->string('file_path');
            $table->longText('base64')->nullable(); 
            $table->unsignedBigInteger('cloud_id')->nullable();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');   
            $table->index('user_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('file_storages');
    }
};
