<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Check if the foreign key exists before dropping
            $foreignKeys = DB::select(
                "SELECT CONSTRAINT_NAME 
                 FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
                 WHERE TABLE_SCHEMA = DATABASE() 
                   AND TABLE_NAME = 'users' 
                   AND COLUMN_NAME = 'role_id' 
                   AND CONSTRAINT_NAME != 'PRIMARY'"
            );

            foreach ($foreignKeys as $fk) {
                $table->dropForeign($fk->CONSTRAINT_NAME);
            }

            // Make the column nullable (requires doctrine/dbal)
            $table->unsignedBigInteger('role_id')->nullable()->change();

            // Re-add foreign key
            $table->foreign('role_id')->references('id')->on('roles')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Drop foreign key if exists
            $foreignKeys = DB::select(
                "SELECT CONSTRAINT_NAME 
                 FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
                 WHERE TABLE_SCHEMA = DATABASE() 
                   AND TABLE_NAME = 'users' 
                   AND COLUMN_NAME = 'role_id' 
                   AND CONSTRAINT_NAME != 'PRIMARY'"
            );

            foreach ($foreignKeys as $fk) {
                $table->dropForeign($fk->CONSTRAINT_NAME);
            }

            // Make column not nullable
            $table->unsignedBigInteger('role_id')->nullable(false)->change();

            // Re-add foreign key
            $table->foreign('role_id')->references('id')->on('roles')->nullOnDelete();
        });
    }
};


