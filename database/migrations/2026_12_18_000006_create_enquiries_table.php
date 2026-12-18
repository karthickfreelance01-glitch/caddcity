<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('type', 20)->default('enquiry'); // enquiry | contact
            $table->string('name');
            $table->string('phone', 30);
            $table->string('email')->nullable();
            $table->string('qualification')->nullable();
            $table->string('batch')->nullable();
            $table->string('stream')->nullable();
            $table->string('course')->nullable();
            $table->text('message')->nullable();
            $table->string('status', 20)->default('new'); // new | contacted | converted | closed
            $table->text('admin_note')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('source_url')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enquiries');
    }
};
