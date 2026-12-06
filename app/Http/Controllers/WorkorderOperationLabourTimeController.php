<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\WorkorderOperation;
use App\Models\WorkorderOperationLabourTime;
use App\Traits\RelatedModelGuard;
use App\Traits\ResponseMessage;
use Illuminate\Support\Carbon;

class WorkorderOperationLabourTimeController extends Controller
{
    use RelatedModelGuard;
    use ResponseMessage;

    public function store(WorkorderOperation $operation)
    {
        $this->authorize('store', WorkorderOperationLabourTime::class);
        $operation->times()->create([
            'start' => Carbon::now()->format('d-m-Y H:i'),
        ]);

        return back()
            ->with(self::flashMessage(
                'success',
                'Resource update',
                'Time has started'
            ));
    }

    public function destroy(WorkorderOperation $operation)
    {
        $this->authorize('update', $operation->times->last());
        $operation->times->last()->update([
            'end' => Carbon::now()->format('d-m-Y H:i'),
        ]);

        return back()
            ->with(self::flashMessage(
                'success',
                'Resource update',
                'Time has ended'
            ));
    }
}
