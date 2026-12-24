<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50);
            $table->string('email');
            $table->string('phone', 20)->nullable();
            $table->text('body');
            $table->string('status', 20);
            $table->dateTime('completed_at')->nullable()->index();
            $table->uuid('submission_token')->unique();
            $table->dateTime('privacy_agreed_at');
            $table->dateTime('notified_at')->nullable();
            $table->dateTime('auto_replied_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};
