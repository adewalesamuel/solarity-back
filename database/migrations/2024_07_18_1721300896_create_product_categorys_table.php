<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductCategorysTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_categories', function (Blueprint $table) {
            $table->id();
			$table->string('display_img_url')->nullable()->default('');
			$table->string('logo_img_url')->nullable()->default('');
			$table->string('name');
			$table->text('description')->nullable();
			$table->string('slug')->unique();
			$table->foreignId('product_category_id')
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
        Schema::dropIfExists('product_categories');
    }
}
