<?php

namespace App\Services;

use App\Models\WorkorderOperation;

class WorkorderOperationService
{
    public function __construct(protected WorkorderOperation $model)
    {
        //
    }

    public function refreshCosts(): void
    {
        $hours = round($this->model->times?->sum('minutes') / 60, 2);

        $this->model->update([
            'labour_cost' => $this->model->workorder->labour_rate * $hours,
        ]);
    }
}
