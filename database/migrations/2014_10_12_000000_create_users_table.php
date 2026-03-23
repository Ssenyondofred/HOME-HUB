<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('gender');
            $table->string('phone')->unique();
            $table->string('display_image')->default('default.png')->nullable;
            $table->string('email')->unique();
            $table->unsignedBigInteger('title_id');
            $table->foreign('title_id')->references('id')->on('titles');
            $table->boolean('is_active')->default(true);
            $table->date('date_of_birth')->nullable;
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('tag_line')->default('Save a mother by just a click');
            $table->string('address_line')->default('Mbarara Uganda');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
