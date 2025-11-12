<?php

namespace App\Http\Controllers;

use App\Models\CalendarDate;
use Illuminate\Http\Request;

class CalendarDateController extends Controller
{
    public function index()
    {
        return CalendarDate::with('calendarMark')->get();
    }
    public function store(Request $request)
    {
        $request->validate([
            'calendar_mark_id' => 'required|exists:calendar_marks,id',
        ]);

        $date = CalendarDate::query()->create($request->only(['calendar_mark_id']));

        return response()->json($date, 201);
    }
    public function update(Request $request, CalendarDate $calendarDate)
    {
        $request->validate([
            'calendar_mark_id' => 'sometimes|required|exists:calendar_marks,id',
        ]);

        $calendarDate->update($request->only(['calendar_mark_id']));

        return response()->json($calendarDate);
    }
    public function destroy(CalendarDate $calendarDate)
    {
        $calendarDate->delete();
        return response()->json(null, 204);
    }
}
