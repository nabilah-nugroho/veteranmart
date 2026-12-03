<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('categories') && ! Schema::hasColumn('categories', 'slug')) {
            Schema::table('categories', function (Blueprint $table): void {
                $table->string('slug')->nullable()->unique();
            });

            foreach (DB::table('categories')->select(['id', 'name'])->get() as $category) {
                DB::table('categories')->where('id', $category->id)->update([
                    'slug' => trim(strtolower(preg_replace('/[^a-z0-9]+/i', '-', $category->name)), '-'),
                ]);
            }
        }

        if (Schema::hasTable('products') && ! Schema::hasColumn('products', 'seller_id')) {
            Schema::table('products', function (Blueprint $table): void {
                $table->foreignId('seller_id')->nullable()->constrained('users')->cascadeOnDelete();
            });

            if (Schema::hasColumn('products', 'user_id')) {
                DB::statement('UPDATE products SET seller_id = user_id WHERE seller_id IS NULL');
            }
        }
    }

    public function down(): void
    {
        // Legacy schema normalization is intentionally not reversed automatically.
    }
};
