<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::table('suggestions', function (Blueprint $table) {
        $table->text('review_comment')->nullable()->after('status');
    });
}

public function down()
{
    Schema::table('suggestions', function (Blueprint $table) {
        $table->dropColumn('review_comment');
    });
}
};
