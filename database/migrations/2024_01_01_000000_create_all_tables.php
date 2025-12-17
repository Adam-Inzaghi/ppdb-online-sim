<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // 1. Table Users
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('email', 150)->unique();
            $table->string('password');
            $table->string('phone', 20)->nullable();
            $table->string('role', 20)->default('customer'); 
            $table->timestamps();
        });

        // 2. Table Templates
        Schema::create('templates', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->text('description')->nullable();
            $table->string('sample_image')->nullable();
            $table->float('width_cm')->nullable();
            $table->float('height_cm')->nullable();
            $table->timestamps();
        });

        // 3. Table Designs
        Schema::create('designs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('template_id')->constrained('templates')->onDelete('cascade');
            $table->text('design_json')->nullable(); 
            $table->string('preview_image')->nullable();
            $table->timestamp('saved_at')->useCurrent();
            $table->timestamps();
        });

        // 4. Table Orders
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('design_id')->constrained('designs')->onDelete('cascade');
            $table->string('status', 30)->default('pending');
            $table->integer('quantity')->default(1);
            $table->integer('price_total');
            $table->text('note')->nullable();
            $table->timestamps();
        });

        // 5. Table Order Status History
        Schema::create('order_status_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->string('old_status', 30)->nullable();
            $table->string('new_status', 30);
            $table->foreignId('changed_by')->constrained('users'); 
            $table->timestamp('changed_at')->useCurrent();
        });

        // 6. Table Admin Actions
        Schema::create('admin_actions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->constrained('users');
            $table->string('action_type', 50);
            $table->unsignedBigInteger('target_id')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // 7. Table Teks Design
        Schema::create('teks_design', function (Blueprint $table) {
            $table->id();
            $table->foreignId('design_id')->constrained('designs')->onDelete('cascade');
            $table->text('content'); 
            $table->string('font_family', 50)->nullable();
            $table->string('color', 20)->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('teks_design');
        Schema::dropIfExists('admin_actions');
        Schema::dropIfExists('order_status_history');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('designs');
        Schema::dropIfExists('templates');
        Schema::dropIfExists('users');
    }
};