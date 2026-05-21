<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
			$table->string('img_url')->nullable()->default('');
			$table->json('img_url_list');
			$table->string('name');
			$table->string('slug')->unique();
			$table->enum('type', ['product', 'service'])->default('product');
			$table->decimal('primary_price', 20, 2);
			$table->decimal('other_price', 20, 2)->nullable();
			$table->decimal('full_price', 20, 2)->nullable();
			$table->decimal('discount_amount', 5, 2)->nullable();
			$table->decimal('first_deposit_amount', 20, 2)->nullable();
			$table->date('discount_end_date')->nullable();
			$table->integer('primary_period')->nullable();//months
			$table->integer('other_period')->nullable();//months
			$table->integer('full_period')->nullable();//months
			$table->text('details')->nullable();
			$table->text('description')->nullable();
			$table->text('excerpt')->nullable();
            $table->integer('amount_in_stock')->unsigned()->default(1);
			$table->json('feature_list')->nullable();
			$table->json('characteristic_list')->nullable();
			$table->boolean('has_documents')->default(false);
			$table->string('technical_doc_url')->nullable()->default('');
			$table->foreignId('product_category_id')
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
        Schema::dropIfExists('products');
    }
}
