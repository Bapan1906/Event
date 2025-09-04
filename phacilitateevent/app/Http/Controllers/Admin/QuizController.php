<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Questions;
use App\Models\Options;
use App\Models\Answer;
use App\Models\Event;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{
    // Show all questions with options
    public function index($event_code)
    {
        $event = Event::where('event_code', $event_code)->first();

        // print_r($event);

        $questions = Questions::with('options')->where('event_id', $event->event_id)->get();

        $quizData = $questions->map(function ($q) {
            return [
                'id' => $q->id, // question ID for tracking
                'question' => $q->question, // actual question text
                'options' => $q->options->pluck('option')->toArray(),
               'correct_answer_index' => $q->options->search(function ($option) {
                    return $option->answer === 'correct'; // find the correct answer's index
                }),
            ];
        });

        return view('quiz.quiz_view', [
            'quizData' => $quizData,
            'eventCode' => $event_code //  This must be passed to the view
        ]);
    }


    // For save the Answers into database
   public function saveAnswer(Request $request)
    {
    
        try {
            // Step 1: Validate the input data
            $request->validate([
                'question_id' => 'required|exists:questions,id', // must be a valid question ID
                'option' => 'required|string', // selected option must be a string
            ]);

            // print_r($request->all());
            // exit;

            // Step 2: Get logged-in user
            $user = Auth::user();
        
            // dd($user);

            // Step 3: Get data from request
            $questionId = $request->input('question_id');
            $option = $request->input('option');

            // Step 4: Get question with Its options
            $question = Questions::with('options')->find($questionId);
            if (!$question) {
                return response()->json(['success' => false, 'message' => 'Question not found'], 404);
            }

            // Step 5: Check if selected option exists in the options list
            if (!$question->options->pluck('option')->contains($option)) {
                return response()->json(['success' => false, 'message' => 'Invalid option selected'], 422);
            }

            // Step 6: Save or update the answer in the database
            Answer::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'question_id' => $questionId,
                ],
                [
                    'option' => $option,
                    'updated_at' => now(),
                ]
            );

            return response()->json(['success' => true, 'message' => 'Answer saved']);
        } catch (\Exception $e) {
            // Server error
            return response()->json(['success' => false, 'message' => 'Server error: ' . $e->getMessage()], 500);
        }
    }



    // Get the selected answer of the logged-in user for a particular question
    public function getAnswer($questionId)
    {
        try {
            $user = Auth::user();
            
            // print_r($user);

            // Step: Find the answer submitted by this user for the given question
            $answer = Answer::where('user_id', $user->id)
                ->where('question_id', $questionId)
                ->first();

                // print_r($answer);
                // exit;

            // Return selected option if found
            return response()->json(['option' => $answer ? $answer->option : null]);
        } catch (\Exception $e) {
            return response()->json(['option' => null, 'message' => 'Server error: ' . $e->getMessage()], 500);
        }
    }

    

    // For submit the quiz and calculate the score
    public function submitQuiz(Request $request)
    {
        try {
            // Step 1: Validate submitted answers
            $request->validate([
                'answers' => 'required|array',
                'answers.*.question_id' => 'required|exists:questions,id',
                'answers.*.option' => 'nullable|string',
            ]);

            // print_r($request);
            // exit;

            $user = Auth::user();
            

            $answers = $request->input('answers');
            $score = 0; // initialize score

            // Step 2: Check each answer
            foreach ($answers as $answer) {
                if (!isset($answer['option']) || $answer['option'] === null) {
                    continue; // skip if user did not answer
                }

                // Step 3: Find question and its correct option
                $question = Questions::with('options')->find($answer['question_id']);
                if (!$question) {
                    continue;
                }

                // Step 4: Get the correct option from DB
                $correctOption = $question->options->firstWhere('answer', 'correct');

                // Step 5: Compare selected answer with correct one
                if ($correctOption && $correctOption->option === $answer['option']) {
                    $score++; // increase score if correct
                }
            }

            // Step 6: Return score
            return response()->json([
                'success' => true,
                'message' => 'Quiz submitted successfully',
                'score' => $score,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false, 
                'message' => 'Server error: ' . $e->getMessage()
            ], 500);
        }
    }

    // Show the landing page of the quiz
    public function landing_page($event_code = null)
    {
        return view('quiz.landing_view',['eventCode' => $event_code]);
    }

    // Show the about page of the quiz
    public function about_page()
    {
        return view('quiz.about_view');
    }
}
