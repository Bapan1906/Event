<?php



namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Category;
use App\Models\Event;
use App\Models\Role;
use App\Models\FacilitedItem;
use App\Models\EventCatFacilityMaps;
use App\Models\UserFacilityMaps;
use App\Models\User;



class CategoryController extends Controller
{

    public function index()
    {

        $category = DB::table('category')->get();

        $pageHeader = "Category MANAGEMENT";

        return view('admin.category.add', compact('category', 'pageHeader'));
    }



    public function add(Request $request)
    {

        $data = new Category();   

        $data->title = $request->title;

        $data->parent = $request->parent;

        $data->status = $request->status;

        dd($data);

        $data->save();

        session()->flash('message', 'Category successfully Created.');

        return redirect('/connect/category/list');
    }

    public function list()
    {

        $data = DB::table('category')->get();

        //dd($data);

        $pageHeader = "Category MANAGEMENT";

        return view('admin.category.list', compact('data', 'pageHeader'));
    }

    public function create()
    {
        $categories = Category::where('status', 1)->get();
        $roles = Role::all();
        return view('admin.facilited_items.create', compact('categories', 'roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'facilited_items.*' => 'required',
            //'category_id.*' => 'required',
            //'role_id.*' => 'required',
        ]);
       
        foreach ($request->facilited_items as $index => $item) {
            FacilitedItem::create([
                'facilited_items' => $item,
                //'category_id' => $request->category_id[$index],
                //'role_id' => $request->role_id[$index],
            ]);
        }

        return redirect()->back()->with('success', 'Facilited items added successfully.');
    }
    public function view()
    {
        $facilitedItems = FacilitedItem::with('category', 'role')->get();
        return view('admin.facilited_items.index', compact('facilitedItems'));
    }

    public function edit($facilited_id)
    {
        $facilitedItem = FacilitedItem::findOrFail($facilited_id);
        $categories = Category::where('status', 1)->get();
        $roles = Role::all();
        return view('admin.facilited_items.edit', compact('facilitedItem', 'categories', 'roles'));
    }
    
    public function update(Request $request, $facilited_id)
    {
        $request->validate([
            'facilited_items' => 'required|string',
            //'category_id' => 'required|exists:categories,id',
            //'role_id' => 'required|exists:roles,id',
        ]);
    
        $facilitedItem = FacilitedItem::findOrFail($facilited_id);
        $facilitedItem->update([
            'facilited_items' => $request->facilited_items,
            //'category_id' => $request->category_id,
            //'role_id' => $request->role_id,
        ]);
    
        return redirect()->route('facilited_items.index')->with('success', 'Facilited item updated successfully.');
    }
    public function delete($facilited_id)
    {

        $check = DB::table('event_cat_facility_maps')->where('facility_id', $facilited_id)->first();
        
        if(is_null($check))
        {
            $facilitedItem = FacilitedItem::findOrFail($facilited_id);
            $facilitedItem->delete();
            return redirect()->route('facilited_items.index')->with('message', 'Facilited item deleted successfully.');
        }
        else
        {
            return redirect()->route('facilited_items.index')->with('message', 'Item already in use.');   
        }
    }  

    public function eventToFacilityList(Request $request)
    {
        $list = DB::table('event_cat_facility_maps')->get();
        $events = Event::where('event_status', 1)->get();
        $categories = Category::where('status', 1)->get();

        $pageHeader = "Event Category Facility List";

        //return view('admin.facilited_items.', compact('list', 'pageHeader', 'events', 'categories'));
        return view('admin.facilited_items.event_cat_facility_list', compact('list', 'pageHeader', 'events', 'categories'));
    }

    public function eventToFacilityAdd(Request $request)
    {
        $pageHeader = "Add Facility To Event";
        $data = session()->all();

        $events = Event::where('event_status', 1)->get();
        $categories = Category::where('status', 1)->get();
        $facilitedItems = FacilitedItem::where('status', 1)->get();

        

        return view('admin.facilited_items.add_event_cat_facility', compact('pageHeader', 'events', 'categories', 'facilitedItems')); // Pass the categories to the view
    }

    public function eventToFacilityStore(Request $request)
    {
        $validateData = $request->validate([
                'event' => 'required',
                'category' => 'required',
                'facility' => 'required'
            ], [
                'event.required' => 'Please select Event',
                'category.required' => 'Please select Category',
        ]);

        $facility = $request->input('facility');


            foreach($facility as $fac)
            {
                 EventCatFacilityMaps::create([
                    'event_id' => $request->input('event'),
                    'category_id' => $request->input('category'),
                    'facility_id' => $fac,
                ]);   
            }
           
            return redirect()->route('event.facilited_items.index')->with('message', 'facilities mapped successfully');
    }

    public function eventFacilitedList(Request $request)
    {
        $event_id = $request->event_id;
        $category_id = $request->category_id;

        $allfacilities = DB::table('facilitated_items')

                            ->select('facilitated_items.facilited_items', 'facilitated_items.facilited_id', 'event_cat_facility_maps.id as efId')
                            ->join('event_cat_facility_maps', 'event_cat_facility_maps.facility_id', '=', 'facilitated_items.facilited_id')
                            ->where('event_cat_facility_maps.event_id', $event_id)
                            ->where('event_cat_facility_maps.category_id', $category_id)
                            ->where('facilitated_items.status', 1)
                            ->get();
        $showFaci = '';
        $showFaci.='<p style="font-weight:bold;">Facilities Are:</p>';
        if($allfacilities->isNotEmpty())
        {
            $showFaci.='<div class="row">';
            

            foreach($allfacilities as $faci)
            {
                $showFaci.='<div class="col-lg-2">'.ucfirst($faci->facilited_items).'&nbsp;<i class="fa fa-times" aria-hidden="true" onclick="delfacility('.$faci->efId.');" style="color:#FF0000;"></i></div>';
            }
            $showFaci.='</div>';
        }
        else
        {
            $showFaci.='Sorry No Record Found';
        }

        echo $showFaci;
    }

    public function eventFacilitedDelete(Request $request)
    {
        $id = $request->input('mapId');
        //echo $id;
        $res=DB::table('event_cat_facility_maps')->where('id',$id)->delete();
        echo 1;
    }

    /*
    * facility to User
    */
    public function facilityToUserList()
    {

        $events = Event::where('event_status', 1)->get();
        $facility = FacilitedItem::where('status', 1)->get();
        

        $pageHeader = "User Category Facility List";

        return view('admin.facilited_items.user_cat_facility_list', compact('pageHeader', 'events', 'facility'));
    }

    public function userToFacilityAdd(Request $request)
    {
        $pageHeader = "Add Facility To User";
        $data = session()->all();

        $events = Event::where('event_status', 1)->get();
        $users = DB::table('users')->where('status', 1)->get();
        $facilitedItems = FacilitedItem::where('status', 1)->get();

        return view('admin.facilited_items.add_user_cat_facility', compact('pageHeader', 'events', 'users', 'facilitedItems')); // Pass the categories to the view
    }

    public function userToFacilityStore(Request $request)
    {
        $validateData = $request->validate([
            'event' => 'required',
            'facility' => 'required',
            'all_user' => 'required'
            ],
            [
                'event.required' => 'Please select Event',
                'facility.required' => 'Please select Facility',
                'all_user.required' => 'Please select user'
            ]);

        $UserFacility = new UserFacilityMaps(); 

        $event_id = $request->input('event');
        $facility_id = $request->input('facility');
        $user_id = $request->input('all_user');
        
        $check = DB::table('user_to_facility_maps')
                        ->where('event_id', $event_id)
                        //->where('facility_id', $facility_id)
                        ->where('user_id', $user_id)
                        ->first();

        //echo '<pre>'; print_r($check); exit();
        if(is_null($check))
        { 
        
            $UserFacility->event_id = $event_id;
            $UserFacility->facility_id = $facility_id;
            $UserFacility->user_id = $user_id;
            $UserFacility->save();

            $user = User::findOrFail($UserFacility->user_id);
            $user->facility_id = $request->input('facility');
            $user->save();

            return redirect()->route('user.facilited_items.index')->with('message', 'Facility  mapped successfully');
        
        }
        else
        {
            return redirect()->route('user.facilited_items.index')->with('message', 'User already in use');
        }
        
    }

    public function userFacilitedList(Request $request)
    {
        $event_id = $request->event_id;
        $facility_id = $request->facility_id;
        $showUser = '';

        /*
        $allUsers = DB::table('user_to_facility_maps')
                            ->where('event_id', $event_id)
                            ->where('facility_id', $facility_id)
                            //->first();
                            ->get();
        */
        $allUsers = DB::table('user_to_facility_maps')
                        ->select('users.name', 'user_to_facility_maps.id')
                        ->join('users', 'user_to_facility_maps.user_id', '=', 'users.id')
                        ->where('user_to_facility_maps.event_id', $event_id)
                        ->where('user_to_facility_maps.facility_id', $facility_id)
                        //->first();
                        ->get();
        if(is_null($allUsers))
        {
            $showUser.= 0;
        }
        else
        {
            $showUser.='<p style="font-weight:bold;">User:</p>';
            $showUser.='<div class="container">';
                $showUser.='<div class="row">';

                    foreach($allUsers as $all)
                    {
                        
                        //echo '<pre>'; print_r($allUsers); exit();

                        
                        $showUser.='<div class="col-lg-2">'.ucfirst($all->name).'&nbsp;<i class="fa fa-times" aria-hidden="true" onclick="delMap('.$all->id.');" style="color:#FF0000;"></i></div>';
                       
                        
                    }
            
                $showUser.='</div>';
            $showUser.='</div>';

            echo $showUser;
        }
    }

    public function userFacilitedDelete(Request $request)
    {
        $id = $request->input('mapId');
        //echo $id;
        $allUsers = DB::table('user_to_facility_maps')
                            ->where('id', $id)
                            ->first();
        $user_id = $allUsers->user_id;

        $updateUser = User::findOrFail($user_id);
        $updateUser->facility_id = null;
        $updateUser->save();

        $res=DB::table('user_to_facility_maps')->where('id',$id)->delete();
        echo 1;
    }
}



        