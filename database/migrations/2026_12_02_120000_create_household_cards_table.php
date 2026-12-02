<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('household_cards', function (Blueprint $table) {
            $table->id();
            $table->string('household');
            $table->string('ministry');
            $table->date('joined_on')->nullable();
            $table->boolean('printable')->default(false);
            $table->unsignedInteger('adults')->default(0);
            $table->string('status');
            $table->text('pastoral')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('household_cards');
    }
};
