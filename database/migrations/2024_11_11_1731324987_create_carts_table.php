<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCartsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
			$table->string('ip_address')->nullable();
			$table->foreignId('product_id')
			->constrained()
			->onDelete('cascade');
			$table->foreignId('user_id')
            ->nullable()
			->constrained()
			->onDelete('cascade');
			$table->integer('quantity')->default(1);
            $table->decimal('amount', 20, 2);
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
        Schema::dropIfExists('carts');
    }
}
