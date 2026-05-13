<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'staff', 'customer'])->default('customer')->after('email');
            $table->string('phone', 20)->nullable()->after('role');
            $table->string('photo')->nullable()->after('phone');
            $table->enum('status', ['active', 'inactive'])->default('active')->after('photo');
            $table->timestamp('staff_approved_at')->nullable()->after('status');
            $table->string('address')->nullable()->after('staff_approved_at');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'phone', 'photo', 'status', 'staff_approved_at', 'address']);
        });
    }
};
