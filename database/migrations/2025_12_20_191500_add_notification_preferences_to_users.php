<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('email_notifications')->default(true);
            $table->boolean('reservation_alerts')->default(true);
            $table->boolean('low_stock_alerts')->default(true);
            $table->boolean('user_registration_alerts')->default(false);
        });
    }
};
