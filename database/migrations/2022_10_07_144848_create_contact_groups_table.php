<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('contact_groups', function (Blueprint $table) {
            $table->id();

            $table->string('name')->nullable();
            $table->string('prefix')->nullable();
            $table->string('active')->default(1);

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('contact_groups');
    }
};
