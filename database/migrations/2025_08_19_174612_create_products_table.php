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
       Schema::create('products', function (Blueprint $table) {
    $table->id();
    $table->string('name');             // ≥ 3 أحرف
    $table->decimal('price', 10, 2);    // رقم موجب
    $table->text('description');        // ≥ 10 أحرف
 $table->enum('status', ['active','inactive'])->default('active'); // الحالة
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
