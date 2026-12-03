<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    Schema::table('user_books', function (Blueprint $table) {
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->foreignId('book_id')->constrained()->onDelete('cascade');
        $table->integer('quantity')->default(1);
        $table->timestamp('purchased_at')->nullable();
    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
  public function down()
{
    Schema::table('user_books', function (Blueprint $table) {
        $table->dropForeign(['user_id']);
        $table->dropForeign(['book_id']);
        $table->dropColumn([
            'user_id',
            'book_id',
            'quantity',
            'purchased_at'
        ]);
    });
}
};