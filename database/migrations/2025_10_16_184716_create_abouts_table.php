<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('abouts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('content')->nullable(); // simpan HTML/Markdown yang diedit admin
            $table->string(column: 'image')->nullable();
            $table->timestamps();
        });

        // Insert default row supaya selalu ada
        DB::table('abouts')->insert([
            'title' => '<h1>BookNest</h1>',
            'content' => '<p>BookNest hadir untuk menghubungkan pembaca dengan buku terbaik.</p>',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('abouts');
    }
};
