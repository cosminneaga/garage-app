<?php

use App\Models\Vehicle\VehicleMake;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::connection('vehicles')->create('models', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable(false);
            $table->string('class');

            $table->foreignIdFor(VehicleMake::class, 'make_id')->constrained()->cascadeOnDelete();

            $table->timestamps();

            $table->index('name', 'vmd_name_idx');
            $table->index('class', 'vmd_class_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('vehicles')->table('models', function (Blueprint $table) {
            $table->dropIndex('vmd_name_idx');
            $table->dropIndex('vmd_class_idx');
        });
        Schema::connection('vehicles')->dropIfExists('models');
    }
};
