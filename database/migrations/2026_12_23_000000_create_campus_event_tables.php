<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('venues', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('building');
            $table->string('room');
            $table->unsignedInteger('capacity');
            $table->boolean('is_accessible')->default(false);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('venue_id')->index()->constrained()->restrictOnDelete();
            $table->foreignId('organizer_id')->index()->constrained('users')->restrictOnDelete();
            $table->dateTime('starts_at')->index();
            $table->string('format');
            $table->boolean('is_published')->default(false);
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->restrictOnDelete();
            $table->string('attendee_name');
            $table->string('email');
            $table->date('registered_on');
            $table->boolean('checked_in')->default(false);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['event_id', 'email']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrations');
        Schema::dropIfExists('events');
        Schema::dropIfExists('venues');
    }
};
