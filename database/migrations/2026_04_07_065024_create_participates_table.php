<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('participates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('admin_id')->nullable();

            $table->string('participate_heading')->nullable();
            $table->string('participate_title')->nullable();
            $table->string('participate_sub_title')->nullable();
            $table->text('participate_description')->nullable();
            $table->string('participate_image')->nullable();

            $table->string('whyvisit_sub_title')->nullable();
            $table->text('whyvisit_description')->nullable();

            // foreign key after column
            $table->foreign('admin_id')
                ->references('id')
                ->on('admins')
                ->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('participates');
    }
};
