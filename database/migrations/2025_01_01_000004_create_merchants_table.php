<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('merchants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('company_name');
            $table->string('slug')->unique();
            $table->string('city', 100)->index();
            $table->text('address');
            $table->string('contact_phone', 30);
            $table->string('contact_email')->nullable();
            $table->string('specialty', 100)->default('Nasi Box & Harian Kantor');
            $table->text('description')->nullable();
            $table->unsignedInteger('min_order_portions')->default(10);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('merchants');
    }
};
