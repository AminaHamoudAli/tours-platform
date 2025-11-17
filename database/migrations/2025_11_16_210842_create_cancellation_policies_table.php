<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cancellation_policies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_id')->constrained()->onDelete('cascade');
            $table->string('policy_name'); // اسم السياسة، مثل: مرنة، صارمة
            $table->text('description')->nullable(); // وصف السياسة
            $table->integer('days_before')->nullable(); // كم يوم قبل الرحلة مسموح بالإلغاء
            $table->decimal('refund_percentage', 5, 2)->default(0); // نسبة الاسترجاع
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cancellation_policies');
    }
};
