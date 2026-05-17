<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // إضافة عمود last_activity لتتبع آخر نشاط للمستخدم
            $table->timestamp('last_activity')->nullable()->after('remember_token');
            
            $table->index('last_activity');
        });
    }

    
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['last_activity']);
            $table->dropColumn('last_activity');
        });
    }
};