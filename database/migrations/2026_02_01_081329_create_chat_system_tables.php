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
    Schema::create('bots', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('avatar')->nullable();
        $table->string('type')->default('endpoint'); 
        $table->string('source_url'); // URL Public Endpoint kamu
        $table->string('api_key')->nullable(); // Jaga-jaga kalau endpoint butuh header Auth
        $table->text('system_prompt')->nullable();
        $table->timestamps();
    });

    Schema::create('messages', function (Blueprint $table) {
        $table->id();
        $table->foreignId('bot_id')->constrained('bots')->onDelete('cascade');
        $table->text('message');
        $table->boolean('is_from_bot')->default(false);
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('messages');
    Schema::dropIfExists('bots');
}
};
