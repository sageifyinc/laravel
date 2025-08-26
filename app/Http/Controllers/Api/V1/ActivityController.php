<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Activity\StoreActivityRequest;
use App\Http\Requests\V1\Activity\UpdateActivityRequest;
use App\Http\Resources\V1\Activity\ActivityResource;
use App\Models\Activity;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ActivityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $activities = Activity::with('recurrence')->orderBy('order')->get();
        return ActivityResource::collection($activities);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreActivityRequest $request): ActivityResource
    {
        $data = $request->validated();

        $activity = Activity::create($data);

        if (isset($data['recurrence'])) {
            $activity->recurrence()->create($data['recurrence']);
        }

        ActivityResource::withMessage('created activity successfully', 201);
        return new ActivityResource($activity->load('recurrence'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Activity $activity): ActivityResource
    {
        ActivityResource::withMessage('get activity successfullt', 200);
        return new ActivityResource($activity->load('recurrence'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateActivityRequest $request, Activity $activity): ActivityResource
    {
        $data = $request->validated();

        $activity->update($data);

        if (isset($data['recurrence'])) {
            if ($activity->recurrence) {
                $activity->recurrence->update($data['recurrence']);
            } else {
                $activity->recurrence()->create($data['recurrence']);
            }
        }

        ActivityResource::withMessage('updated activity successfully', 200);
        return new ActivityResource($activity->load('recurrence'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Activity $activity): JsonResponse
    {
         $activity->delete();
        return response()->json(null, 204);
    }

    public function removeOccurrence(Request $request, $id)
    {
        $activity = Activity::with('recurrence')->findOrFail($id);
        $date = $request->input('date');
        $occurrence = $request->input('occurrence');

        if ($activity->date === $date) {
            $activity->date = null;
            $activity->save();
        }

        elseif ($activity->days_of_week && in_array(Carbon::parse($date)->dayOfWeek, $activity->days_of_week)) {
            $day = Carbon::parse($date)->dayOfWeek;
            $activity->days_of_week = array_values(array_diff($activity->days_of_week, [$day]));
            $activity->save();
        }

        elseif ($activity->recurrence) {
            $recurrence = $activity->recurrence;
            $excluded = $recurrence->excluded_dates ?? [];
            if (!in_array($date, $excluded)) {
                $excluded[] = $date;
                $recurrence->occurrences = $excluded;
                $recurrence->save();
            }
        }

        return new ActivityResource($activity->fresh('recurrence'));
    }

    public function updateOrder(Request $request)
    {
        $data = $request->validate([
            'order' => 'required|array',
            'order.*.id' => 'required|integer|exists:activities,id',
            'order.*.order' => 'required|integer',
        ]);

        foreach ($data['order'] as $item) {
            Activity::where('id', $item['id'])
                ->update(['order' => $item['order']]);
        }

        return response()->json(['message' => 'Order updated successfully']);
    }

}
