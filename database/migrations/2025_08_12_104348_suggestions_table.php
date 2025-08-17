<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('suggestions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('body');
            $table->boolean('is_private')->default(true); // Only managers can view
            $table->string('status')->default('new'); // new, reviewed, implemented, etc.
            $table->timestamps();

            
        });
    }

    public function down() {
        Schema::dropIfExists('suggestions');
    }

    
};

