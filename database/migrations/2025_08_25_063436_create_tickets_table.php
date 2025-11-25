<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTicketsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('schedul_id')->constrained('schedules');
            //nullable() : datanya boleh ga di isi
            $table->foreignId('promo_id')->nullable()->constrained('promos');
            $table->date('date');
            $table->string('rows_of_seats');
            $table->integer('quantity');
            $table->integer('total_price');
            $table->boolean('actived');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tickets');
    }
}
