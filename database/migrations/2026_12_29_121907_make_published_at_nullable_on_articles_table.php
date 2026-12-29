<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * An article without a publication date is a draft.
     */
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dateTime('published_at')->nullable()->change();
        });
    }

    /**
     * Fails while drafts remain: give them a date or delete them first.
     */
    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dateTime('published_at')->nullable(false)->change();
        });
    }
};
