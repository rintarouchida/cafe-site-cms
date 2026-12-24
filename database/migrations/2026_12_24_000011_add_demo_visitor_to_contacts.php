<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['contacts', 'contact_replies'] as $name) {
            Schema::table($name, fn (Blueprint $table) => $table->uuid('demo_visitor')->nullable()->index());
        }
    }

    public function down(): void
    {
        foreach (['contacts', 'contact_replies'] as $name) {
            Schema::table($name, fn (Blueprint $table) => $table->dropColumn('demo_visitor'));
        }
    }
};
