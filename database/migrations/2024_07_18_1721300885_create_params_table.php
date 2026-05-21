<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateParamsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('params', function (Blueprint $table) {
            $table->id();
			$table->string('site_name')->nullable()->default(config('app.name'));
			$table->string('site_logo')->nullable()->default('');
			$table->string('site_slogan')->nullable()->default('');
			$table->string('primary_color')->nullable()->default('');
			$table->string('secondary_color')->nullable()->default('');
			$table->string('default_color')->nullable()->default('');
			$table->string('accent_color')->nullable()->default('');
			$table->string('font_family')->nullable()->default('');
			$table->integer('product_tax')->nullable();
			$table->text('copy_text')->nullable();
			$table->integer('max_gift_point')->nullable();
			$table->integer('single_gift_point')->nullable();
			$table->enum('state', ['up', 'down', 'maintenance'])->default('up');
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
        Schema::dropIfExists('params');
    }
}
