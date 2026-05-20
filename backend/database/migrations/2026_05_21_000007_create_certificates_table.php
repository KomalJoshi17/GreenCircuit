<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('certificates', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('user_id')->nullable();
            $table->uuid('booking_id')->nullable();
            $table->uuid('agency_id')->nullable();
            $table->date('issue_date')->nullable();
            $table->double('total_weight')->default(0);
            $table->json('items_recycled')->nullable();
            $table->json('environmental_impact')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('certificates');
    }
};
