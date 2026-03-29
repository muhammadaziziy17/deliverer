<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deliveries', function (Blueprint $blueprint) {
            $blueprint->id();
            $blueprint->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Market va Product ma'lumotlari (Controller bo'yicha string ko'rinishida)
            $blueprint->string('market_name');
            $blueprint->string('market_phone_number');
            $blueprint->string('product_name');
            $blueprint->string('product_type')->nullable();

            // Hisob-kitoblar
            $blueprint->decimal('all_cost', 15, 2); // Umumiy summa
            $blueprint->integer('amount'); // Miqdori
            $blueprint->boolean('qarz')->default(0); // 0 yoki 1 holati uchun

            // Monitoring uchun sana (Y-m formatida saqlanyapti)
            $blueprint->string('date');

            $blueprint->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deliveries');
    }
};
