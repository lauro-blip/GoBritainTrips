<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enquiries', function (Blueprint $t) {
            $t->id();
            $t->string('form_name');                        // hero_quiz, header_modal, package_quote, package_question, contact_page, tour_type_quote
            $t->foreignId('package_id')->nullable()->constrained()->nullOnDelete();
            $t->string('package_name')->nullable();

            $t->string('first_name');
            $t->string('last_name');
            $t->string('email')->index();
            $t->string('phone_country_code', 8);
            $t->string('phone_national', 32);
            $t->string('phone_e164', 20);
            $t->string('travel_date')->nullable();
            $t->string('second_quote')->nullable();
            $t->text('message')->nullable();
            $t->string('time_of_year')->nullable();
            $t->string('group_size')->nullable();
            $t->string('nights')->nullable();
            $t->json('quiz_answers')->nullable();

            // consent / chargeback evidence
            $t->boolean('consent_given');
            $t->text('consent_text');
            $t->string('terms_version', 32);
            $t->timestamp('consented_at');
            $t->string('ip_address', 45)->nullable();
            $t->text('user_agent')->nullable();
            $t->text('page_url')->nullable();

            // tracking (first touch and latest touch)
            $t->json('tracking_first')->nullable();
            $t->json('tracking_last')->nullable();

            $t->enum('status', ['new', 'contacted', 'quoted', 'won', 'lost'])->default('new')->index();

            // CRM sync
            $t->string('ghl_status', 16)->default('disabled'); // disabled, pending, synced, failed
            $t->string('ghl_contact_id')->nullable();
            $t->text('ghl_error')->nullable();
            $t->timestamp('ghl_synced_at')->nullable();

            $t->timestamps();
        });

        Schema::create('enquiry_notes', function (Blueprint $t) {
            $t->id();
            $t->foreignId('enquiry_id')->constrained()->cascadeOnDelete();
            $t->foreignId('admin_user_id')->nullable()->constrained('admin_users')->nullOnDelete();
            $t->text('body');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enquiry_notes');
        Schema::dropIfExists('enquiries');
    }
};
