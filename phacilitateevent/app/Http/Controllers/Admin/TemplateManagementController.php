<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

use App\Models\Event;
use App\Models\Template;

class TemplateManagementController extends Controller
{   
    // List Template
    public function index(Request $request){

        $pageHeader = "Template List"; 

        // $query = DB::table('templates')->where('is_delete', 0);
        $data = session()->all();

        // $allData = $query->get();

        $allData = DB::table('templates')
                    ->leftJoin('events', 'templates.event_id', '=', 'events.event_id')
                    ->where('templates.is_delete', 0)
                    ->select('templates.*', 'events.event_name')
                    ->get();


        return view('admin.template_management.list_template_view', compact('pageHeader','allData'));
    }

    // Add template 
    public function addTemplate(Request $request){

        //Load events for dropdown 
        $events = Event::where('event_status', 1)
                        ->where('is_delete', 0)
                        ->get();

        return view('admin.template_management.add_template_view', compact('events'));
    }

    // template store.
    public function storeTemplate(Request $request)
    {

        // echo"Hii..";
        // exit;

        $validateData = $request->validate([
            'template_name' => 'required',
            'template_image' => 'required|file|mimes:jpeg,png,jpg|max:2048',
            'source_code'   => 'required',
        ]);

        // Create New Template Object
        $template = new Template();

        $eventId = session('event_id') ?? $request->input('event_id');

        // Fetch event_code from DB using event_id
        $event = Event::where('event_id', $eventId)->first();
        if (!$event) {
            return back()->withErrors(['event_id' => 'Invalid event ID.']);
        }

        $eventCode = $event->event_code;

        // Create folder the Path: public/eventcode/{event_code}/template
        $folderPath = public_path("eventcode/$eventCode/template");

        //  Check if Folder Exists
        if (!File::exists($folderPath)) {
            File::makeDirectory($folderPath, 0755, true);  // Create the Folder
        }

        // Store image

        // step 1: Check if a file is uploaded
        if ($request->hasFile('template_image')) {

            //step 2: Get the file instance
            $image = $request->file('template_image');

            // step 3: Generate a unique filename
            $imageName = time() . '_' . $image->getClientOriginalName();

            $image->move($folderPath, $imageName); // moves to: public/eventcode/ev4/template/...

            // Save relative path
            // $template->template_image = $imageName;
            $template->template_image = "eventcode/$eventCode/template/$imageName";

        }

        $template->event_id = $eventId;
        $template->template_name = $request->input('template_name');
        $template->source_code = $request->input('source_code');

        $template->save();

        return redirect()->route('template.list')->with('message', 'Template Added Successfully.');
    }


    // Edit Template
   public function editTemplate($id)
    {
        $template = DB::table('templates')
                    ->leftJoin('events', 'templates.event_id', '=', 'events.event_id')
                    ->where('templates.id', $id)
                    ->select('templates.*', 'events.event_name')
                    ->first();

        return view('admin.template_management.edit_template_view', compact('template'));
    }

    // Update Template
    public function updateTemplate(Request $request, $id)
    {
        $request->validate([
            'template_name' => 'required',
            'template_image' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
            'source_code'   => 'required',
        ]);

        $template = Template::findOrFail($id);
        $template->template_name = $request->input('template_name');
        $template->source_code = $request->input('source_code');

        // Update image if new one uploaded
        if ($request->hasFile('template_image')) {
            $event = Event::where('event_id', $template->event_id)->first();
            $eventCode = $event->event_code;
            $folderPath = public_path("eventcode/$eventCode/template");

            if (!File::exists($folderPath)) {
                File::makeDirectory($folderPath, 0755, true);
            }

            $image = $request->file('template_image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move($folderPath, $imageName);

            $template->template_image = "eventcode/$eventCode/template/$imageName";
        }

        $template->save();

        // Conditional redirection
        if (session('event_id') > 0 && session('role_id') > 1) {
            return redirect()->route('template.detaills', ['id' => $template->id])
                            ->with('message', 'Template updated successfully.');
        }

        return redirect()->route('template.list')->with('message', 'Template updated successfully.');
    }

    // Delete Template.
    public function delete($id)
    {
        $template = Template::find($id);

        if (!$template) {
            return redirect()->back()->withErrors(['Template not found.']);
        }

        // Delete the image file from public path
        if ($template->template_image && file_exists(public_path($template->template_image))) {
            unlink(public_path($template->template_image));
        }

        // Soft delete logic (if you have `is_delete` column)
        $template->is_delete = 1;
        $template->save();

        // OR hard delete:
        // $template->delete();

        return redirect()->route('template.list')->with('message', 'Template deleted successfully.');
    }

    // Template Detaills

    public function templateDetaills($id) {
        $template = Template::with('event')->find($id); // Use actual template ID

        if (!$template) {
            return redirect()->back()->withErrors(['Template not found.']);
        }

        return view('admin.template_management.show_template_detaills', compact('template'));
    }



}