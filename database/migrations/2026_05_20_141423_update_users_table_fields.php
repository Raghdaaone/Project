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
       Schema::table('users', function (Blueprint $table) {
            // ملاحظة: الـ enum يحتاج أحياناً لإعادة كتابته بالكامل أو استخدام دالة change
            $table->enum('role', ['admin', 'patient'])->default('patient')->change();
            
            // تعديل حقل الـ boolean
            $table->boolean('is_active')->default(true)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
       Schema::table('users', function (Blueprint $table) {
            // هنا تعيد الحقول إلى ما كانت عليه قبل التعديل (في حال أردت التراجع عن الـ migration)
            // كمثال، لو كانت القيمة الافتراضية السابقة لـ is_active هي false:
            $table->boolean('is_active')->default(false)->change();
            
            // ملاحظة: تراجع الـ enum في قواعد البيانات مثل MySQL قد يتطلب حذفه وإعادة إنشائه 
            // أو تركه كما هو إذا لم يتغير الهيكل الأساسي.
        });
    }
};
