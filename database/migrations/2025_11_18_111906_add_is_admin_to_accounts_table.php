<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('accounts', 'is_admin')) {
            Schema::table('accounts', function (Blueprint $table): void {
                $table->boolean('is_admin')->default(false);
            });
        }
    }

    public function down(): void
    {
        // Preserve administrator assignments on existing installations.
    }
};
