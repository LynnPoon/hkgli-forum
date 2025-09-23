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
        Schema::create('hkgliforums', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_Id')->unsigned();
            $table->bigInteger('category_Id')->unsigned();
            $table->string('thread');
            $table->text('post');
            $table->integer('views')->default(0);
            $table->integer('replies')->default(0);
            $table->integer('votes')->default(0);
            $table->integer('downs')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hkgliforums');
    }
};
