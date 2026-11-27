<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Messagerie : une conversation par (annonce, étudiant)
        if (! Schema::hasTable('conversations')) {
            Schema::create('conversations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('listing_id')->constrained('listings')->cascadeOnDelete();
                $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
                $table->timestamps();
                $table->unique(['listing_id', 'student_id']);
            });
        }

        if (! Schema::hasTable('messages')) {
            Schema::create('messages', function (Blueprint $table) {
                $table->id();
                $table->foreignId('conversation_id')->constrained('conversations')->cascadeOnDelete();
                $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
                $table->text('body');
                $table->timestamp('read_at')->nullable();
                $table->timestamps();
            });
        }

        // Demandes de visite
        if (! Schema::hasTable('visit_requests')) {
            Schema::create('visit_requests', function (Blueprint $table) {
                $table->id();
                $table->foreignId('listing_id')->constrained('listings')->cascadeOnDelete();
                $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
                $table->date('proposed_date');
                $table->text('message')->nullable();
                $table->string('status')->default('pending'); // pending, accepted, rejected
                $table->timestamps();
            });
        }

        // Colocation
        if (! Schema::hasTable('roommate_posts')) {
            Schema::create('roommate_posts', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('city');
                $table->foreignId('establishment_id')->nullable()->constrained('establishments')->nullOnDelete();
                $table->unsignedInteger('budget');
                $table->string('gender_pref')->default('any'); // any, female, male
                $table->text('description');
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('roommate_posts');
        Schema::dropIfExists('visit_requests');
        Schema::dropIfExists('messages');
        Schema::dropIfExists('conversations');
    }
};
