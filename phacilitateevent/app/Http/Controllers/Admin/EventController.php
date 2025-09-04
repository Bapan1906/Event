<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use App\Models\Event;

class EventController extends Controller
{
    public function index(Request $request)
    {
        //$data = session()->all();
        //echo '<pre>'; print_r($data);

        $pageHeader = "Event Management";
        $data = session()->all();

        //echo '<pre>'; print_r($data);

        $query = DB::table('events')->where('is_delete', 0);
        
        // Filter by session event_id for Event Admins (role_id > 1)
        if (session('role_id') > 1 && session('event_id') > 0) {
            $query->where('event_id', session('event_id'));
        }

        $allEvt = $query->get();
        $test = 'Event';
        
        return view('admin.event.list', compact('allEvt', 'pageHeader', 'test'));
    }

    // Add Event 
    public function add(Request $request)
    {
        $pageHeader = "Add Event";
        $data = session()->all();

        return view('admin.event.add_event', compact('pageHeader'));
    }

    // Store Event
    public function store(Request $request)
    {
        $validateData = $request->validate([
            'event_name'        => 'required',
            'event_code'        => 'required',
            'event_address'     => 'required',
            'event_start_date'  => 'required',
            'event_end_date'    => 'required',
            'event_image'       => 'nullable|file|mimes:jpeg,png,jpg|max:2048'
        ], [
            'event_name.required' => 'Please Enter Event Name',
        ]);

        $event = new Event();

        $chkEvent = DB::table('events')
            ->where('event_code', $request->input('event_code'))
            ->where('is_delete', 0)
            ->first();
        
        if (!empty($chkEvent)) {
            return redirect()->route('event.index')->with('message', 'Event already added');
        }

        if ($request->hasFile('event_image')) {
            $filename = time() . "." . $request->file('event_image')->getClientOriginalExtension();
            $path = public_path() . '/storage/uploads/events';

            if (!File::exists($path)) {
                File::makeDirectory($path, 0777, true, true);
            }

            $request->file('event_image')->move($path, $filename);
            $event->event_image = $filename;
        }

        $event->event_name = $request->input('event_name');
        $event->event_code = $request->input('event_code');
        $event->event_details = $request->input('event_details');
        $event->event_address = $request->input('event_address');
        $event->event_start_date = $request->input('event_start_date');
        $event->event_end_date = $request->input('event_end_date');
        $event->save();

        return redirect()->route('event.index')->with('message', 'Event added successfully');
    }

    // Edit Functionality.
    public function edit($event_id)
    {
        $pageHeader = "Edit Event";
        $eventOne = Event::findOrFail($event_id);
        //echo '<pre>'; print_r($eventOne); exit();

        return view('admin.event.edit_event', compact('pageHeader', 'eventOne'));
    }

    // Update Event Functionlity.
    public function update(Request $request, $event_id)
    {
        $validateData = $request->validate([
            'event_name'        => 'required',
            'event_code'        => 'required',
            'event_address'     => 'required',
            'event_start_date'  => 'required',
            'event_end_date'    => 'required',
            'event_image'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ], [
            'event_name.required' => 'Please Enter Event Name',
        ]);

        $event = Event::findOrFail($event_id);

        $chkEvent = DB::table('events')
            ->where('event_code', $request->input('event_code'))
            ->where('event_id', '!=', $event_id)
            ->where('is_delete', 0)
            ->first();


        if (!empty($chkEvent)) {
            return redirect()->route('event.index')->with('message', 'Event code already in use');
        }

        $event->event_name = $request->input('event_name');
        $event->event_code = $request->input('event_code');
        $event->event_details = $request->input('event_details');
        $event->event_address = $request->input('event_address');
        $event->event_start_date = $request->input('event_start_date');
        $event->event_end_date = $request->input('event_end_date');

        if ($request->input('remove_image') == 1) {
            $event->event_image = null;
        } elseif ($request->hasFile('event_image')) {
            $filename = time() . "." . $request->file('event_image')->getClientOriginalExtension();
            $path = public_path() . '/storage/uploads/events';
            $request->file('event_image')->move($path, $filename);
            $event->event_image = $filename;
        }
        
        $event->save();
         
        // Condition redirect
        if(session('event_id') > 0 && session('role_id') > 1){
            return redirect()->route('event.detaills', ['event_id' => $event->event_id])
                            ->with('message', 'Event updated successfully.');
        }

        return redirect()->route('event.index')->with('message', 'Event updated successfully');
    }

    // Delete functionality.
    public function delete($event_id)
    {
        $eventUseCheck = DB::table('app_login_log')
            ->where('event_id', $event_id)
            ->first();
        if (!empty($eventUseCheck)) {
            return redirect()->route('event.index')->with('message', 'Event already in use');
        }

        $event = Event::findOrFail($event_id);
        $event->is_delete = 1;
        $event->save();
        return redirect()->route('event.index')->with('message', 'Event deleted successfully');
    }

    // For status.
    public function eventStatus(Request $request)
    {
        $eventId = $request->input('eventId');
        $checkStatus = Event::where('event_id', $eventId)->first();
        $updateArray = [
            'event_status' => $checkStatus->event_status == 1 ? 0 : 1
        ];
        $result = Event::where('event_id', $eventId)->update($updateArray);
        return 1;
    }

    // Show Event Detaills.
    public function showEventDetaills($event_id)
    {
        $event = Event::where('event_id', $event_id)->first();
        return view('admin.event.show_event', ['events' => [$event]]);
    }
}