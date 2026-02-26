<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('uploads', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->unique();      // For individual images (if needed)
            $table->string('task_uuid')->index();  // The shareable link ID
            $table->string('title');
            $table->string('path');
            $table->timestamp('expires_at');
            $table->boolean('is_blocked')->default(false);
            $table->integer('report_count')->default(0);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('uploads'); }
};