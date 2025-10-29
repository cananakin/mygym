<?php

namespace App\Http\Controllers;

use App\Events\ClassCancelled;
use App\Models\ClassType;
use App\Models\ScheduledClass;
use Illuminate\Http\Request;

class ScheduledClassController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $scheduledClasses = auth()->user()->scheduledClasses()->upcoming()->oldest('date_time')->get();
        return view('instructor.index')->with('scheduledClasses', $scheduledClasses);;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $classTypes = ClassType::get();
        return view('instructor.create', ['classTypes' => $classTypes]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $date_time = $request->input('date').' '.$request->input('time');

        $request->merge([
            'date_time' => $date_time,
            'instructor_id' => auth()->id()
        ]);

        $validated = $request->validate(([
            'class_type_id' => 'required',
            'instructor_id' => 'required',
            'date_time' => 'required|unique:scheduled_classes,date_time|after:now ',
        ]));

        ScheduledClass::create($validated);

        return to_route('schedule.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(ScheduledClass $scheduledClass)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ScheduledClass $schedule)
    {
        if(auth()->user()->cannot('delete', $schedule)) {
            abort(403);
        }

        ClassCancelled::dispatch($schedule);

        //$schedule->delete();
        //$schedule->members()->detach();

        return to_route('schedule.index');
    }
}
