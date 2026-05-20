<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('business_certificates', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('business_id');
            $table->uuid('booking_id')->nullable();
            $table->uuid('agency_id')->nullable();
            $table->string('type')->nullable();
            $table->string('title')->nullable();
            $table->json('items')->nullable();
            $table->double('total_weight')->default(0);
            $table->integer('total_items')->default(0);
            $table->double('co2_saved')->default(0);
            $table->json('materials_recovered')->nullable();
            $table->json('compliance_standards')->nullable();
            $table->string('disposal_method')->nullable();
            $table->json('issued_by')->nullable();
            $table->string('status')->default('issued');
            $table->date('valid_until')->nullable();
            $table->timestamp('issued_at')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('business_certificates');
    }
};
