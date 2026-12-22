<?php

use App\Models\World\Country;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Nnjeim\World\Database\Migrations\BaseMigration;

return new class () extends BaseMigration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable(config('world.migrations.states.table_name'))) {
            return;
        }

        Schema::create(config('world.migrations.states.table_name'), function (Blueprint $table) {
            $table->id();
            // $table->foreignId('country_id');
            $table->foreignIdFor(Country::class)->constrained()->cascadeOnDelete();
            $table->string('name');

            foreach (config('world.migrations.states.optional_fields') as $field => $value) {
                if ($value['required']) {
                    $table->string($field, $value['length'] ?? null)->nullable();
                }
            }
        });
    }
};
