<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCustomersTable extends Migration
{
    public function up()
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone_number')->unique();
            $table->string('address');
            $table->string('rt');
            $table->string('rw');
            $table->string('city');
            $table->string('province');
            $table->enum('type', ['regular', 'member'])->default('regular');
            $table->decimal('monthly_fee', 10, 2)->default(50000);
            $table->integer('late_payment_count')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('customers');
    }
}