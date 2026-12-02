<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('amal_checks', function (Blueprint $table) {
            $table->id();
            $table->string('amal_name');
            $table->date('checked_on')->nullable();
            $table->boolean('kept')->default(false);
            $table->unsignedInteger('streak')->default(0);
            $table->boolean('broke')->default(false);
            $table->string('category');
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('amal_checks');
    }
};
