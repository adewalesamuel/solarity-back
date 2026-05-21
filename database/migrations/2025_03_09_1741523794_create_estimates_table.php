<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEstimatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('estimates', function (Blueprint $table) {
            $table->id();
			$table->string('number')->nullable();
			$table->string('subject')->nullable();
			$table->date('date');
			$table->text('footer')->nullable();
            $table->decimal('amount', 20, 2);
			$table->text('description')->nullable();
			$table->enum('status', ['sent', 'validated', 'draft'])->default('draft');
			$table->foreignId('user_id')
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
        Schema::dropIfExists('estimates');
    }
}
