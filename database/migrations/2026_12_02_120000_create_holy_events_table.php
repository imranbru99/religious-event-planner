<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('holy_events', function (Blueprint $table) {
            $table->id();
            $table->string('event_name');
            $table->string('tradition');
            $table->dateTime('meets_on')->nullable();
            $table->string('hall_name');
            $table->boolean('guests_invited')->default(false);
            $table->unsignedInteger('expected')->default(0);
            $table->text('plan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('holy_events');
    }
};
