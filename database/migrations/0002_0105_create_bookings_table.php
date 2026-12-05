<?php

use App\Models\Client;
use App\Models\Company;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('number')->nullable();
            $table->dateTime('confirmed_at')->nullable();
            $table->dateTime('reminder_sent_at')->nullable();
            $table->dateTime('checked_in_at')->nullable();
            $table->dateTime('cancelled_at')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->dateTime('in_review_at')->nullable();
            $table->dateTime('in_progress_at')->nullable();
            $table->longText('notes')->nullable();
            $table->longText('client_notes')->nullable();
            $table->longText('client_complaint')->nullable();

            $table->foreignIdFor(Company::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Client::class)->constrained()->cascadeOnDelete();
            $table->nullableMorphs('bookable');
            $table->auditColumns();

            $table->index('confirmed_at', 'bk_confirmedat_idx');
            $table->index('reminder_sent_at', 'bk_remindersentat_idx');
            $table->index('checked_in_at', 'bk_checkedinat_idx');
            $table->index('cancelled_at', 'bk_cancelledat_idx');
            $table->index('completed_at', 'bk_completedat_idx');
            $table->index('in_review_at', 'bk_inreviewat_idx');
            $table->index('in_progress_at', 'bk_inprogressat_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropIndex('bk_confirmedat_idx');
            $table->dropIndex('bk_remindersentat_idx');
            $table->dropIndex('bk_checkedinat_idx');
            $table->dropIndex('bk_cancelledat_idx');
            $table->dropIndex('bk_completedat_idx');
            $table->dropIndex('bk_inreviewat_idx');
            $table->dropIndex('bk_inprogressat_idx');
        });

        Schema::dropIfExists('bookings');
    }
};
