<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMenuItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();
			$table->string('icon_img_url')->nullable()->default('');
			$table->string('name');
			$table->string('slug')->unique();
			$table->enum('type', ['link', 'button_primary', 'button_secondary'])->default('link');
			$table->foreignId('menu_item_id')
            ->nullable()
			->constrained()
			->nullOnDelete();
			$table->foreignId('menu_id')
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
        Schema::dropIfExists('menu_items');
    }
}
