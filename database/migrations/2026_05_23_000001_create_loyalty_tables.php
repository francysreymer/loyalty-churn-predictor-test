<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loyalty_members', function (Blueprint $table): void {
            $table->id();
            $table->string('tier');
            $table->unsignedInteger('tenure_months');
            $table->unsignedInteger('visits_30d');
            $table->decimal('spend_30d', 10, 2);
            $table->dateTime('last_visit_at');
            $table->boolean('churned');
            $table->timestamps();
        });

        Schema::create('retention_offer_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('loyalty_member_id')->constrained()->cascadeOnDelete();
            $table->timestamp('sent_at');
            $table->timestamps();
        });

        Schema::create('churn_predictions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('loyalty_member_id')->unique()->constrained()->cascadeOnDelete();
            $table->decimal('churn_probability', 8, 6);
            $table->timestamp('predicted_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('churn_predictions');
        Schema::dropIfExists('retention_offer_logs');
        Schema::dropIfExists('loyalty_members');
    }
};
