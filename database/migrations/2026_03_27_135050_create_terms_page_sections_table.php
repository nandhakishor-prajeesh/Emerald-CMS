<?php
// database/migrations/xxxx_xx_xx_xxxxxx_create_terms_page_sections_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTermsPageSectionsTable extends Migration
{
    public function up()
    {
        Schema::create('terms_page_sections', function (Blueprint $table) {
            $table->id();
            $table->string('section_key', 191)->unique();
            $table->json('content')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('terms_page_sections');
    }
}