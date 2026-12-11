<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->unsignedInteger('copies_available')
                ->default(1)
                ->after('author');
        });

        Schema::table('borrowings', function (Blueprint $table) {
            $table->string('id_number')
                ->nullable()
                ->after('borrower_name');

            $table->renameColumn('due_at', 'due_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            $table->renameColumn('due_date', 'due_at');
            $table->dropColumn('id_number');
        });

        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn('copies_available');
        });
    }
};
