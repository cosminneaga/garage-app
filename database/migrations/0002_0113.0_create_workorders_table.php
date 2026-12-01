<?php

use App\Enums\JobName;
use App\Enums\Status\WorkorderStatus;
use App\Models\Booking;
use App\Models\Client;
use App\Models\Company;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('workorders', function (Blueprint $table) {
            $table->id();
            $table->string('number')->nullable();
            $table->text('title')->default(JobName::OTHER->value);
            $table->string('status')->default(WorkorderStatus::PENDING->value);
            $table->integer('odometer_on_start')->nullable();
            $table->integer('odometer_on_finish')->nullable();
            $table->longText('complaint')->nullable();
            $table->longText('initial_inspection_notes')->nullable();
            $table->longText('notes')->nullable();
            $table->longText('part_notes')->nullable();
            $table->decimal('labour_rate', 10, 2)->default(0.00);
            // $table->decimal('labour_total_cost', 10, 2)->default(0.00);
            // $table->decimal('part_total_cost', 10, 2)->default(0.00);
            $table->dateTime('completed_at')->nullable();
            $table->dateTime('cancelled_at')->nullable();
            $table->dateTime('in_progress_at')->nullable();
            $table->dateTime('in_pause_at')->nullable();

            $table->foreignIdFor(Booking::class)->nullable()->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Company::class)->nullable()->constrained()->cascadeOnDelete();
            $table->foreignIdFor(User::class, 'technician_id')->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Client::class)->nullable()->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Vehicle::class)->nullable()->constrained()->cascadeOnDelete();

            $table->auditColumns();

            $table->index('title', 'wo_title_idx');
            $table->index('number', 'wo_number_idx');
            $table->index('status', 'wo_status_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('workorders', function (Blueprint $table) {
            $table->dropIndex('wo_title_idx');
            $table->dropIndex('wo_number_idx');
            $table->dropIndex('wo_status_idx');
        });

        Schema::dropIfExists('workorders');
    }
};
