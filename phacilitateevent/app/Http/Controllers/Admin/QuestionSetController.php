<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Carbon;
use App\Models\Event;
use App\Models\QuestionsSets;

use Illuminate\Support\Facades\Session;

class QuestionSetController extends Controller
{
    public function index()
    {
        $eventId = session('event_id');

        $questionSets = QuestionsSets::with('event')
            ->when($eventId && $eventId > 0, function ($query) use ($eventId) {
                return $query->where('event_id', $eventId);
            })
            ->where('status', 1)
            ->get();

        return view('admin.question.question_set_view', compact('questionSets'));
    }


    public function addQuestionSet() {
        $events = Event::where('event_status', 1)->where('is_delete', 0)->get();
        return view('admin.question.add_question_set_view', compact('events'));
    }


    // store the data int the database.
    public function storeQuestionSet(Request $request) {
        // Use session event_id if exists, otherwise validate and use from form
        $event_id = session('event_id') ?? $request->input('event_id');

        if (!$event_id) {
            return redirect()->back()->with('error', 'Event ID is missing.');
        }

        $request->validate([
            'question_list' => 'required|string|max:255',
        ]);

        QuestionsSets::create([
            'question_set_name' => $request->input('question_list'),
            'event_id' => $request->input('event_id'),
            'status' => 1,
            
        ]);

        return redirect()->back()->with('success', 'Question Set added successfully!');
    }

    // Edit Function
    public function editQuestionSet($id)
    {
        $questionSet = QuestionsSets::findOrFail($id);
        // dd($questionSet);

        $events = Event::where('event_status', 1)->where('is_delete', 0)->get();
        // dd($events);

        return view('admin.question.edit_question_set_view', compact('questionSet', 'events'));
    }   

    // Update Function.
    public function update(Request $request, $id)
    {
        $request->validate([
            'event_id' => 'required|exists:events,event_id',
            'question_list' => 'required|string|max:255',
        ]);
        $questionSet = QuestionsSets::findOrFail($id);
        $questionSet->update([
            'event_id' => $request->event_id,
            'question_set_name' => $request->question_list,
        ]);

        return redirect()->route('dashboard.question.set')->with('success', 'Question Set updated successfully!');
    }

    // Delete Function
    public function destroy($id)
    {
        $questionSet = QuestionsSets::findOrFail($id);
        $questionSet->delete();

        return redirect()->back()->with('success', 'Question Set deleted successfully!');
    }

    public function settings($id){
        $questionSet = QuestionsSets::findOrFail($id);
        return view('admin.setting.setting_view', compact('questionSet'));
    }

}