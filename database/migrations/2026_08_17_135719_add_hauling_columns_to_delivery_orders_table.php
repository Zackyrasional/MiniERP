<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('delivery_orders', function (Blueprint $table) {
            $table->string('document_image')->nullable()->after('destination');
            $table->integer('gross')->nullable()->after('document_image');
            $table->integer('tara')->nullable()->after('gross');
            $table->integer('netto')->nullable()->after('tara');
        });
    }

    public function down(): void
    {
        Schema::table('delivery_orders', function (Blueprint $table) {
            $table->dropColumn(['document_image', 'gross', 'tara', 'netto']);
        });
    }
};