<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('steps', 'idea_id')) {
            Schema::table('steps', function (Blueprint $table): void {
                $table->foreignId('idea_id')
                    ->nullable()
                    ->constrained('ideas')
                    ->cascadeOnDelete();
            });
        }

        if (! Schema::hasColumn('steps', 'completed')) {
            Schema::table('steps', function (Blueprint $table): void {
                $table->boolean('completed')->default(false);
            });
        }

        if (Schema::hasColumn('steps', 'user_id')) {
            Schema::table('steps', function (Blueprint $table): void {
                $table->foreignId('user_id')->nullable()->change();
            });
        }

        if (Schema::hasColumn('steps', 'title')) {
            Schema::table('steps', function (Blueprint $table): void {
                $table->string('title')->nullable()->change();
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('steps', 'user_id') || ! Schema::hasColumn('steps', 'title')) {
            return;
        }

        if (
            DB::table('steps')->whereNotNull('idea_id')->exists()
            || DB::table('steps')->whereNull('user_id')->exists()
            || DB::table('steps')->whereNull('title')->exists()
        ) {
            throw new \RuntimeException('The steps schema cannot be rolled back without losing data.');
        }

        Schema::table('steps', function (Blueprint $table): void {
            $table->dropForeign(['idea_id']);
            $table->dropColumn(['idea_id', 'completed']);
            $table->foreignId('user_id')->nullable(false)->change();
            $table->string('title')->nullable(false)->change();
        });
    }
};
