<?php
// ============================================================
// run: php artisan migrate
// ============================================================

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// ── 1. Users (extends default Laravel users table) ───────────
return new class extends Migration {
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->enum('role', ['admin', 'client'])->default('client');
            $table->string('phone', 30)->nullable();
            $table->date('date_of_birth')->nullable();
            $table->enum('gender', ['male','female','non_binary','prefer_not'])->nullable();
            $table->text('address')->nullable();
            $table->string('emergency_contact')->nullable();
            $table->text('medical_notes')->nullable();
            $table->string('profile_photo')->nullable();
            $table->boolean('is_active')->default(true);
            $table->rememberToken();
            $table->timestamps();
        });

        // ── 2. Programs ──────────────────────────────────────
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('category'); // nutrition, physio, yoga, mental, cardio …
            $table->unsignedInteger('duration_weeks');
            $table->unsignedInteger('max_clients')->default(20);
            $table->decimal('price', 8, 2);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // ── 3. Client–Program pivot ──────────────────────────
        Schema::create('client_programs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('program_id')->constrained()->cascadeOnDelete();
            $table->enum('status', ['pending','active','completed','cancelled'])->default('pending');
            $table->date('start_date')->nullable();
            $table->unsignedTinyInteger('progress_pct')->default(0);
            $table->timestamps();
        });

        // ── 4. Appointments ──────────────────────────────────
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('practitioner_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('program_id')->nullable()->constrained()->nullOnDelete();
            $table->string('type'); // consult, session, check-in, assessment …
            $table->dateTime('scheduled_at');
            $table->unsignedSmallInteger('duration_minutes')->default(60);
            $table->enum('status', ['pending','confirmed','completed','cancelled','no_show'])->default('pending');
            $table->text('notes')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->timestamps();
        });

        // ── 5. Health metrics ────────────────────────────────
        Schema::create('health_metrics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('users')->cascadeOnDelete();
            $table->date('recorded_at');
            $table->decimal('weight_kg', 5, 2)->nullable();
            $table->decimal('height_cm', 5, 1)->nullable();
            $table->decimal('bmi', 4, 1)->nullable();
            $table->string('blood_pressure', 10)->nullable(); // "120/80"
            $table->unsignedSmallInteger('resting_hr')->nullable();
            $table->decimal('sleep_hours', 3, 1)->nullable();
            $table->unsignedTinyInteger('energy_level')->nullable(); // 1–10
            $table->unsignedTinyInteger('mood_score')->nullable();   // 1–10
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // ── 6. Wellness scores ───────────────────────────────
        Schema::create('wellness_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('users')->cascadeOnDelete();
            $table->date('week_of');
            $table->unsignedTinyInteger('nutrition')->default(0);
            $table->unsignedTinyInteger('activity')->default(0);
            $table->unsignedTinyInteger('sleep')->default(0);
            $table->unsignedTinyInteger('mental')->default(0);
            $table->unsignedTinyInteger('overall')->default(0);
            $table->timestamps();
        });

        // ── 7. Invoices ──────────────────────────────────────
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('users')->cascadeOnDelete();
            $table->string('invoice_number')->unique();
            $table->decimal('amount', 8, 2);
            $table->enum('status', ['draft','sent','paid','overdue','cancelled'])->default('draft');
            $table->date('issued_at');
            $table->date('due_at');
            $table->date('paid_at')->nullable();
            $table->string('payment_method')->nullable();
            $table->text('line_items')->nullable(); // JSON
            $table->timestamps();
        });

        // ── 8. Staff (linked to users with admin role) ───────
        Schema::create('staff_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('specialisation')->nullable();
            $table->string('qualifications')->nullable();
            $table->text('bio')->nullable();
            $table->timestamps();
        });

        // ── 9. Audit log ─────────────────────────────────────
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action');        // created, updated, deleted, viewed
            $table->string('model_type');    // App\Models\User, Appointment …
            $table->unsignedBigInteger('model_id')->nullable();
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamp('performed_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('staff_profiles');
        Schema::dropIfExists('invoices');
        Schema::dropIfExists('wellness_scores');
        Schema::dropIfExists('health_metrics');
        Schema::dropIfExists('appointments');
        Schema::dropIfExists('client_programs');
        Schema::dropIfExists('programs');
        Schema::dropIfExists('users');
    }
};