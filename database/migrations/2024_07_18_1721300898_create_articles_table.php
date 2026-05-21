<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateArticlesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
			$table->string('display_img_url')->nullable()->default('');
			$table->string('title');
			$table->string('slug')->unique();
			$table->text('excerpt')->nullable();
			$table->text('content')->nullable();
			$table->integer('time_estimate');
			$table->json('tag_list');
			$table->foreignId('blog_category_id')
            ->nullable()
			->constrained()
			->nullOnDelete();
			$table->foreignId('admin_id')
            ->nullable()
			->constrained()
			->nullOnDelete();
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
        Schema::dropIfExists('articles');
    }
}
