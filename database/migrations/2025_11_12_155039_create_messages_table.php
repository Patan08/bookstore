<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    Schema::create('messages', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('user_id'); // pengirim user
    $table->unsignedBigInteger('admin_id')->nullable(); // pengirim admin
    $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
    $table->foreign('admin_id')->references('id')->on('users')->onDelete('cascade');
    $table->text('message');
    $table->unsignedBigInteger('parent_id')->nullable(); // untuk reply
    $table->timestamps();
});

}

public function down(): void
{
    Schema::dropIfExists('messages');
}

};
