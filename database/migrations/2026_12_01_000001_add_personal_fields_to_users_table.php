<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('full_name')->nullable()->after('name');
            $table->string('father_name')->nullable()->after('full_name');
            $table->string('cnic')->nullable()->after('father_name');
            $table->string('phone')->nullable()->after('cnic');
            $table->string('mobile')->nullable()->after('phone');
            $table->string('address')->nullable()->after('mobile');
            $table->string('picture')->nullable()->after('address');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'full_name',
                'father_name',
                'cnic',
                'phone',
                'mobile',
                'address',
                'picture',
            ]);
        });
    }
};
