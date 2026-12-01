<?php

use App\Enums\Priority;
use App\Enums\Status\BookingStatus;
use App\Enums\Type\ServiceType;
use App\Enums\WorkRequestSource;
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
     *
     * work_requests
     * ├── id
     * ├── company_id
     * ├── booking_id (nullable)
     * ├── client_id (nullable)
     * ├── vehicle_id (nullable)
     * ├── reference
     * ├── source
     * ├── status
     * ├── title (nullable)
     * ├── description (nullable)
     * ├── requested_at (nullable)
     * ├── received_at (nullable)
     * ├── due_at (nullable)
     * ├── internal_notes (nullable)
     * ├── created_by (nullable)
     * ├── assigned_to (nullable)
     * ├── accepted_at (nullable)
     * ├── closed_at (nullable)
     * ├── created_at
     * └── updated_at
     */
    public function up(): void
    {
        Schema::create('work_requests', function (Blueprint $table) {
            $table->id();
            $table->string('number')->nullable();
            $table->string('status')->default(BookingStatus::PENDING->value);
            $table->string('source')->default(WorkRequestSource::INTERNAL->value);
            $table->string('service_type')->default(ServiceType::SERVICE->value);
            $table->string('priority')->default(Priority::LOW->value);

            $table->foreignIdFor(Company::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Client::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Vehicle::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(User::class, 'advisor_id')->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Booking::class)->nullable()->constrained()->cascadeOnDelete();

            $table->auditColumns();

            $table->index('number', 'wr_number_idx');
            $table->index('status', 'wr_status_idx');
            $table->index('service_type', 'wr_servicetype_idx');
            $table->index('priority', 'wr_priority_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('work_requests');
    }
};
