<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_tickets', function (Blueprint $table) {
            $table->id();
            $table->string('event_name');
            $table->string('holder_name');
            $table->date('event_on')->nullable();
            $table->decimal('price', 12, 2)->default(0);
            $table->boolean('scanned')->default(false);
            $table->string('seat_code');
            $table->text('door_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_tickets');
    }
};
