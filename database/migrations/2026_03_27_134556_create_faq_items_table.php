<?php
// database/migrations/xxxx_xx_xx_xxxxxx_create_faq_items_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFaqItemsTable extends Migration
{
    public function up()
    {
        Schema::create('faq_items', function (Blueprint $table) {
            $table->id();
            $table->string('category' , 191)->index(); // biogas, boats, solar, frp, general
            $table->string('question');
            $table->text('answer');
            $table->integer('order')->default(0);
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('faq_items');
    }
}