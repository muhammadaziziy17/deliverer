<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('markets', function (Blueprint $blueprint) {
            $blueprint->id();
            // User bilan bog'lanish (Laravel 12 standarti)
            $blueprint->foreignId('user_id')->constrained()->cascadeOnDelete();
            $blueprint->string('name');
            $blueprint->string('phone_number');
            $blueprint->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('markets');
    }
};
