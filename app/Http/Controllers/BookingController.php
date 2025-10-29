<?php

namespace App\Http\Controllers;

use App\Models\ScheduledClass;
use Illuminate\Http\Request;
use Illuminate\View\View as View;

class BookingController extends Controller
{
    public function index(): View 
    {
        $bookings = auth()->user()->bookings()->upcoming()->get();
        return view('bookings.index', ['bookings'=>$bookings]);
    }

    public function create(): View
    {
        $schedule_classes = ScheduledClass::upcoming()
        ->notBooked()
        ->with(['classType','instructor'])
        ->oldest('date_time')->get();
        return view('bookings.create', ['classes' => $schedule_classes]);
    }

    public function store(Request $request)  
    {
        auth()->user()->bookings()->attach($request->scheduled_class_id);
        
        return to_route('booking.index');
    }

    public function destroy(int $id)  
    {
        auth()->user()->bookings()->detach($id);
        
        return to_route('booking.index');
    }
}
