<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
			$table->foreignId('product_id')
			->constrained()
			->onDelete('cascade');
			$table->foreignId('user_id')
			->constrained()
			->onDelete('cascade');
			$table->decimal('amount', 20, 2);
			$table->integer('quantity')->default(1);
			$table->date('end_subscription_date')->nullable();
			$table->enum('status', ['pending', 'validated', 'rejected',
            'in-delivery', 'delivered', 'returned', 'canceled'])->default('pending');
			$table->enum('type', ['subscription', 'sale'])->default('sale');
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
        Schema::dropIfExists('orders');
    }
}
