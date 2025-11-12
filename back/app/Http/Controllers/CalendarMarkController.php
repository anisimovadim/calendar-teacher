<?php

namespace App\Http\Controllers;

use App\Models\CalendarMark;
use Illuminate\Http\Request;

class CalendarMarkController extends Controller
{
    public function index()
    {
        return CalendarMark::all();
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required|string|max:255',
            'color'=>'nullable|string|max:20'
        ]);

        $mark = CalendarMark::query()->create($request->only(['name', 'color']));

        return response()->json($mark, 201);
    }
    public function update(Request $request, CalendarMark $calendarMark)
    {
        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'color' => 'nullable|string|max:20',
        ]);

        $calendarMark->update($request->only(['name', 'color']));

        return response()->json($calendarMark);
    }

    public function destroy(CalendarMark $calendarMark)
    {
        $calendarMark->delete();
        return response()->json(null, 204);
    }
}
