<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('book_stand_enquiry_forms', function (Blueprint $table) {
            $table->id();
            $table->string('booking')->nullable();
            $table->string('first_name');
            $table->string('last_name')->nullable();
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->string('company_name')->nullable();
            $table->string('job_title')->nullable();
            $table->string('product_category')->nullable();
            $table->string('others')->nullable();
            $table->string('country')->nullable();
            $table->string('agreement')->default('off');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('book_stand_enquiry_forms');
    }
};