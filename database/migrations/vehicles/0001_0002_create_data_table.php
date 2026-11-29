<?php

use App\Models\Vehicle\VehicleMake;
use App\Models\Vehicle\VehicleModel;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::connection('vehicles')->create('data', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('cylinders');
            $table->decimal('displacement', 3, 1);
            $table->string('drive');
            $table->string('transmission');

            $table->foreignIdFor(VehicleMake::class, 'make_id')->constrained()->cascadeOnDelete();
            $table->foreignIdFor(VehicleModel::class, 'model_id')->constrained()->cascadeOnDelete();

            $table->timestamps();

            $table->index('name', 'vdt_name_idx');
            $table->index('cylinders', 'vdt_cylinders_idx');
            $table->index('displacement', 'vdt_displacement_idx');
            $table->index('drive', 'vdt_drive_idx');
            $table->index('transmission', 'vdt_transmission_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('vehicles')->table('data', function (Blueprint $table) {
            $table->dropIndex('vdt_name_idx');
            $table->dropIndex('vdt_cylinders_idx');
            $table->dropIndex('vdt_displacement_idx');
            $table->dropIndex('vdt_drive_idx');
            $table->dropIndex('vdt_transmission_idx');
        });

        Schema::connection('vehicles')->dropIfExists('data');
    }
};
