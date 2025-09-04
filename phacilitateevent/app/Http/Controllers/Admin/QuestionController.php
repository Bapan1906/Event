<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

use App\Models\Questions;
use App\Models\Options;
use App\Models\Event;
use App\Models\QuestionsSets;
use Illuminate\Support\Facades\DB;

class QuestionController extends Controller
{
    // view the add question section.
    public function index(){
        
        $eventId = session('event_id');
        
        // Load only active and not deleted events
        $events = Event::where('event_status', 1)
                       ->where('is_delete', 0)
                       ->get();
        
        // dd($events);        

        // Load active question sets, filtered by session event_id if exists
        $questionsets = QuestionsSets::where('status', 1)
                ->when($eventId, function ($query, $eventId){
                    return $query->where('event_id', $eventId);
                })
                ->get();

            // dd($questionsets);

        return view('admin.question.question_view', compact('events', 'questionsets'));
    }


    // store the questions.
    public function store(Request $request)
    {
        $request->validate([
            'event_id' => 'required|exists:events,event_id',
            'question_set' => 'required|exists:question_set,id',
            'question' => 'required|string',
            'options' => 'required|array|min:2',
            'options.*' => 'required|string',
            'correct_answer' => 'required|integer|min:0',
        ]);

        // Use session event_id if available
        $event_id = session('event_id') ?? $request->event_id;

        // if (!$event_id) {
        //     return redirect()->back()->with('error', 'Event ID is missing.');
        // }

        // Save the question
        $question = Questions::create([
            'event_id' => $request->event_id,
            'question_set_id' => $request->question_set,
            'question' => $request->question,
        ]);

        // Save each option
        foreach ($request->options as $index => $optionText) {
            Options::create([
                'question_id' => $question->id,
                'option' => $optionText,
                'answer' => ($index == $request->correct_answer) ? 'correct' : null,
            ]);
        }

        return redirect()->back()->with('success', 'Question and options saved successfully.');
    }


    // public function listQuestions()
    // {
        
    //     $questions = Questions::with('options')->get();
    //     return view('admin.question.list_question_view', compact('questions'));
    // }
   
    public function listQuestions()
    {
        $eventId = session('event_id');
        $query = Questions::with('options', 'event');

        if(!empty($eventId)){
            $query->where('event_id', $eventId);
        }

        $questions = $query->get();

        return view('admin.question.list_question_view', compact('questions'));
    }

}