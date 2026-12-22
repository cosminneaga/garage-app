<?php

use App\Models\World\Country;
use App\Models\World\State;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Nnjeim\World\Database\Migrations\BaseMigration;

return new class () extends BaseMigration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable(config('world.migrations.cities.table_name'))) {
            return;
        }

        Schema::create(config('world.migrations.cities.table_name'), function (Blueprint $table) {
            $table->id();
            // $table->foreignId('country_id');
            // $table->foreignId('state_id');
            $table->foreignIdFor(Country::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(State::class)->constrained()->cascadeOnDelete();

            $table->string('name');

            foreach (config('world.migrations.cities.optional_fields') as $field => $value) {
                if ($value['required']) {
                    $table->string($field, $value['length'] ?? null);
                }
            }
        });
    }
};
