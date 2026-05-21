<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCoursesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
			$table->string('name');
            $table->text('content')->nullable();
            $table->integer('duration')->nullable(); // in minutes
			$table->string('slug')->unique();
			$table->text('description')->nullable();
			$table->string('display_img_url')->nullable();
			$table->foreignId('course_category_id')
			->constrained()
			->onDelete('cascade');
            $table->foreignId('admin_id')
			->constrained()
			->onDelete('cascade');
			$table->softDeletes();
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
        Schema::dropIfExists('courses');
    }
}
