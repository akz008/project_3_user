<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tambah kolom birthdate ke tabel users
        Schema::table('users', function (Blueprint $table) {
            $table->date('birthdate')->nullable()->after('address');
        });

        // Buat tabel vouchers
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('code')->unique();
            $table->integer('discount_percent')->default(15);
            $table->date('valid_from');
            $table->date('valid_until');
            $table->boolean('is_used')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vouchers');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('birthdate');
        });
    }
};