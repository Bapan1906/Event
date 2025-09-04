<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Beautician;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// use App\Models\Booking;
use Carbon\Carbon;

use App\Models\Event;
use App\Models\Customer;
use App\Models\FacilitedItem;
use App\Models\Category;


class DashboardController extends Controller
{

    public function index()
    {
        $data = DB::table('site_settings')->first();
        $pageHeader = "Dashboard";

        $customers = Customer::where('status', 1)->get();
        $totalCustomers = count($customers);

        $categories = Category::where('status', 1)->get();
        $totalCategories = count($categories);

        //DB::enableQueryLog();
        
        $events = DB::table('events')
                        ->where('event_status', 1)
                        ->whereDate('event_end_date', '>=', date('Y-m-d'))
                        ->orderBy('event_id', 'ASC')
                        //->skip(0)    
                        //->take(1)  
                        ->first();
                        //->get();
        //DD(DB::getQueryLog());
        

        //echo '<pre>'; print_r($events); exit();
        /*
          $entry_time = DB::table('app_login_log')
                            ->where('event_id', $events->event_id)
                            ->where('customer_id', 4)
                            //->where('customer_entry_point', 1)
                            ->where('role_id', 1)
                            ->orderBy('id', 'ASC')
                            ->get();
                            
          //echo '<pre>'; print_r($entry_time);
          $entry = array();
          if($entry_time->isNotEmpty())
          {
            foreach($entry_time as $et1)
            {
              $entry[] = [

                //'entry_time' => $et1->scan_time
                $et1->scan_time
              ];
            }
            
          }

          $exit_time = DB::table('app_login_log')
                            ->where('event_id', $events->event_id)
                            ->where('customer_id', 4)
                            //->where('customer_entry_point', 2)
                            ->where('role_id', 2)
                            ->orderBy('id', 'DESC')
                            ->get();

          //echo '<pre>'; print_r($exit_time); exit();

          $exit = array();
          if($exit_time->isNotEmpty())
          {
            foreach($exit_time as $ex1)
            {
              $exit[] = [

                //'exit_time' => $ex1->scan_time
                $ex1->scan_time
              ];
            }
          }

          //echo '<pre>'; print_r($entry); print_r($exit); 
        
          echo '<pre>';
          $res = array();

          foreach($entry as $ent1)
          {
            foreach($ent1 as $en)
            {
              //print_r($en);
              $tt[] = $en;
            }
          }
          print_r($tt); 

          foreach($exit as $ext1)
          {
            foreach($ext1 as $ex)
            {
              //print_r($en);
              $tt2[] = $ex;
            }
          }

          print_r($tt2); 

          for($i=0; $i < count($tt); $i++)
          {
            $res[$i] = strtotime($tt2[$i]) - strtotime($tt[$i]);
          }
          print_r($res);

          $kk = strtotime($tt2[0]) - strtotime($tt[0]);
          echo $kk;
          echo '<br>';
          // Calculate the hours 
          $hours = floor($kk / 3600); 
        
          // Calculate the remaining seconds 
          // into minutes 
          $minutes = floor(($kk % 3600) / 60); 

          echo $hours; echo $minutes;
          
          exit();
        */

        $lastEvent = $events->event_name;
        $eventId = $events->event_id;

        //category Wise Doc Count
        $newArray = array();

        foreach($categories as $cat)
        {
            $docList = DB::table('customers')
                ->where('category_id', $cat->id)    
                ->where('event_id', $events->event_id)
                ->get();

            $newArray[] = [
                'category' => $cat->category_name,
                'docCount' =>count($docList)
            ];
        }

        //echo '<pre>'; print_r($newArray); exit();
        
        $newArray2 = array();
        

          $kuku = DB::table('app_login_log')
                      ->select('login_id', DB::raw('COUNT(DISTINCT customer_id) as unique_customers'))
                      ->where('event_id', $events->event_id)
                      ->groupBy('login_id')
                      ->get();

            foreach($kuku as $ku)
            {

              //echo '<pre>'; print_r($ku);                 
                $wao =DB::table('user_to_facility_maps')
                      ->select('facilitated_items.facilited_items', 'user_to_facility_maps.user_id')
                      ->join('facilitated_items', 'user_to_facility_maps.facility_id', '=', 'facilitated_items.facilited_id')
                      ->where('user_id', $ku->login_id)
                      ->get();
                  
                 //echo '<pre>'; print_r($wao);
                 foreach($wao as $ww)
                 {

                    $newArray2[] = [
                      'facility' => $ww->facilited_items,
                      'docCount' => $ku->unique_customers
                    ];
                  }

                  
            }
            

        //echo '<pre>'; print_r($newArray2); exit();


        $eventCustomers = DB::table('customers')
                                ->select('customers.id','customers.full_name', 'customers.email', 'customers.phone_no', 'categories.category_name')
                                ->join('categories','customers.category_id', '=', 'categories.id')
                                ->where('is_delete', 0)
                                ->where('is_verified', 1)
                                ->where('event_id', $events->event_id)
                                ->offset(0)
                                ->take(10)
                                ->get();
        //echo '<pre>'; print_r($eventCustomers); exit();
        if($eventCustomers->isNotEmpty())
        {
          $attendingDoc = array();
          $entry = array();
          $exit = array();
          $res = array();
          foreach ($eventCustomers as $key=>$ec) 
          {

            $entry_time = DB::table('app_login_log')
                            ->where('event_id', $events->event_id)
                            ->where('customer_id', $ec->id)
                            //->where('role_id', 1)
                            ->where('customer_entry_point', 'in')
                            ->orderBy('id', 'ASC')
                            //->get();
                            ->first();
            
            $exit_time = DB::table('app_login_log')
                            ->where('event_id', $events->event_id)
                            ->where('customer_id', $ec->id)
                            //->where('role_id', 2)
                            ->where('customer_entry_point', 'out')
                            ->orderBy('id', 'DESC')
                            //->get();
                            ->first();

            if(isset($entry_time->scan_time)){
              $entry_time_final = $entry_time->scan_time;
            }else{
              $entry_time_final = '';
            }

            if(isset($exit_time->scan_time)){
              $exit_time_final = $exit_time->scan_time;
            }else{
              $exit_time_final = '';
            }

            if($entry_time_final!='' && $exit_time_final!='')
            { 
              $res = strtotime($exit_time_final) - strtotime($entry_time_final);
            }
            elseif($entry_time_final!='' && $exit_time_final=='')
            {
              $res  = $entry_time->scan_time;
            }
          
            $attendingDoc[] = [
              'custId' => $ec->id,
              'name'=> $ec->full_name,
              'phone' => $ec->phone_no,
              'email' => $ec->email,
              'category' => $ec->category_name,
              'timeSpend' => $res
            ];
          }
          //echo '<pre>'; print_r($entry_time);
          //echo '<pre>'; print_r($exit_time);

          //print_r($res);
          //echo '<pre>'; print_r($attendingDoc); exit();
        }
        else
        {

          $attendingDoc = array();
        }

          $totEventDocCount = count($eventCustomers); 

          $inactiveEventCustomers = DB::table('customers')
                                ->where('is_delete', 0)
                                ->where('is_verified', 0)
                                ->where('event_id', $events->event_id)
                                ->offset(0)
                                ->take(10)
                                ->get();

          $totInactiveEventDocCount = count($inactiveEventCustomers); 


          //echo '<pre>'; print_r($attendingDoc); exit();
       return view('admin.dashboard_admin', compact('pageHeader','totalCustomers', 'totalCategories', 'lastEvent', 'totEventDocCount', 'inactiveEventCustomers', 'attendingDoc', 'totInactiveEventDocCount','data', 'newArray', 'eventId', 'newArray2'));
    }
    
    public function viewAll($verified, $event)
    {
      $pageHeader = 'Attending Doctors';
      //echo $verified;
      //echo $event;

        $attendingDoc = array();
        
        $res = array();

        $eventCustomers = DB::table('customers')
                                ->select('customers.id','customers.full_name', 'customers.email', 'customers.phone_no', 'categories.category_name')
                                ->join('categories','customers.category_id', '=', 'categories.id')
                                ->where('is_delete', 0)
                                ->where('is_verified', $verified)
                                ->where('event_id', $event)
                                ->get();
        if($verified == 1)
        {
          foreach ($eventCustomers as $key=>$ec) 
          {

              $entry_time = DB::table('app_login_log')
                              ->where('event_id', $event)
                              ->where('customer_id', $ec->id)
                              //->where('role_id', 1)
                              ->where('customer_entry_point', 'in')
                              ->orderBy('id', 'ASC')
                              //->get();
                              ->first();
              
              $exit_time = DB::table('app_login_log')
                              ->where('event_id', $event)
                              ->where('customer_id', $ec->id)
                              //->where('role_id', 2)
                              ->where('customer_entry_point', 'out')
                              ->orderBy('id', 'DESC')
                              //->get();
                              ->first();
                
              $res = strtotime($exit_time->scan_time) - strtotime($entry_time->scan_time);
            
              $attendingDoc[] = [
                'name'=> $ec->full_name,
                'phone' => $ec->phone_no,
                'email' => $ec->email,
                'category' => $ec->category_name,
                'timeSpend' => $res
              ];
          }


          return view('admin.dashboard_atten_viewAll', compact('pageHeader','attendingDoc', 'verified'));
        }
        else
        {
          foreach ($eventCustomers as $key=>$ec) 
          {
              $attendingDoc[] = [
                'name'=> $ec->full_name,
                'phone' => $ec->phone_no,
                'email' => $ec->email,
                'category' => $ec->category_name,
              ];
          }

          return view('admin.dashboard_not_atten_viewAll', compact('pageHeader','attendingDoc', 'verified'));
        }

      
    }

    public function viewSpent($customer, $event) {
        // Fetch the customer's name (assuming you have a customer table)
        $customerProp = DB::table('customers')->where('id', $customer)->first();
        $custName = $customerProp->full_name;
    
        // Fetch the login logs for the customer and event
        $results = DB::table('app_login_log')
                     ->select('login_id', 'customer_entry_point', 'scan_time')
                     ->where('customer_id', $customer)
                     ->where('event_id', $event)
                     ->orderBy('login_id')
                     ->orderBy('scan_time')
                     ->get()
                     ->toArray();
    
        // Initialize arrays for the output and to track times
        $finalOutPut = [];
        $finalOutPut2 = [];
        $login_sessions = [];
    
        // Loop through the results and organize by login_id
        foreach ($results as $row) {
            $login_id = $row->login_id;
            $entry_point = $row->customer_entry_point;
            $scan_time = $row->scan_time;
    
            // Store the login events by login_id
            if (!isset($login_sessions[$login_id])) {
                $login_sessions[$login_id] = [];
            }
    
            // Separate the 'in' and 'out' times based on customer_entry_point
            if ($entry_point == 'in') {
                $login_sessions[$login_id]['in'][] = $scan_time;
            } elseif ($entry_point == 'out') {
                $login_sessions[$login_id]['out'][] = $scan_time;
            }
        }

        //echo '<pre>'; print_r($login_sessions);
    
        // Calculate time spent per login session
        foreach ($login_sessions as $login_id => $session) {
            $total_time_spent = 0;
    
            if (isset($session['in']) && isset($session['out'])) 
            {
                // If both 'in' and 'out' are present, calculate the difference
                foreach ($session['in'] as $index => $in_time) {
                    if (isset($session['out'][$index])) {
                        $out_time = $session['out'][$index];
                        $time_diff = strtotime($out_time) - strtotime($in_time);
                        $total_time_spent += $time_diff;
                    } else {
                        // No 'out' for this 'in', just take the 'in' time as-is
                        //$finalOutPut2[$login_id][] = "Only 'in' recorded at: " . $in_time;
                      $finalOutPut2[$login_id] = [
                          'cust_name' => $custName,
                          'login_id' => $login_id,
                          'total_time_spent' => $in_time
                      ];
                    }
                }

               // Store the total time spent in the final output with the customer name
              $finalOutPut[$login_id] = [
                  'cust_name' => $custName,
                  'login_id' => $login_id,
                  'total_time_spent' => gmdate("H:i:s", $total_time_spent)
              ];
            } 
            elseif (isset($session['in'])) 
            {
                // Only 'in' times present, no 'out'
                foreach ($session['in'] as $in_time) {
                    //$finalOutPut2[$login_id][] = "Only 'in' recorded at: " . $in_time;
                  $finalOutPut2[$login_id] = [
                          'cust_name' => $custName,
                          'login_id' => $login_id,
                          'total_time_spent' => $in_time
                      ];
                }
            }
    
            // Store the total time spent in the final output with the customer name
            /*
            $finalOutPut[$login_id] = [
                'cust_name' => $custName,
                'login_id' => $login_id,
                'total_time_spent' => gmdate("H:i:s", $total_time_spent) . " seconds"
            ];
            */
        }
    
        // Print the results
        /*
        echo '<pre>';
        print_r($finalOutPut);
        print_r($finalOutPut2);
        exit;
        */
        
        
        $outPut = [];
        $outPut2 = [];
        $pageHeader = 'Doctor Spent Time';

        if(!empty($finalOutPut))
        {
          foreach($finalOutPut as $f1)
          {
            $final_out = DB::table('user_to_facility_maps')
                                ->select('facilitated_items.facilited_items')
                                ->join('facilitated_items', 'user_to_facility_maps.facility_id', '=', 'facilitated_items.facilited_id')
                                ->where('user_to_facility_maps.user_id', $f1['login_id'])
                                ->get();
              foreach($final_out as $fine)
                  {
                      //echo '<pre>'; print_r($fine);
                    //echo $fine->facilited_items;
                      $outPut[] = [
                        'facilitated_items' => $fine->facilited_items,
                        'actualTime' => $f1['total_time_spent']
                      ];
                    
                  }
          }
        }
        else
        {
          $outPut ='';
        }

        if(!empty($finalOutPut2))
        {
          foreach($finalOutPut2 as $f2)
          {
            $final_out2 = DB::table('user_to_facility_maps')
                              ->select('facilitated_items.facilited_items')
                              ->join('facilitated_items', 'user_to_facility_maps.facility_id', '=', 'facilitated_items.facilited_id')
                              ->where('user_to_facility_maps.user_id', $f2['login_id'])
                              ->get();
              
                foreach($final_out2 as $fine2)
                {
                    //echo '<pre>'; print_r($fine);
                  //echo $fine->facilited_items;
                    $outPut2[] = [
                      'facilitated_items' => $fine2->facilited_items,
                      'actualTime' => $f2['total_time_spent']
                    ];
                  
                }


          }
        }
        else
        {
          $outPut2 ='';
        }
        //echo '<pre>'; print_r($outPut);
        //echo '<pre>'; print_r($outPut2);
        
        //exit();
        return view('admin.dashboard_spent_time_viewAll', compact('pageHeader', 'finalOutPut', 'finalOutPut2', 'custName', 'outPut', 'outPut2', 'event'));
    }
    
    
  
    public function viewAllAttendance($verified)
    {
      $pageHeader = 'Attending Doctors';
      //echo $verified;
      //echo $event;

      $event = DB::table('events')
                    ->where('event_status', 1)
                    ->where('is_delete', 0)
                    ->whereDate('event_end_date', '>=', date('Y-m-d'))
                    ->orderBy('event_id', 'ASC')
                    ->first();

        //echo '<pre>'; print_r($event); exit();
        $eventId = $event->event_id;
        $attendingDoc = array();
        
        $eventCustomers = DB::table('customers')
                                ->select('customers.id','customers.full_name', 'customers.email', 'customers.phone_no', 'categories.category_name')
                                ->join('categories','customers.category_id', '=', 'categories.id')
                                ->where('is_delete', 0)
                                ->where('is_verified', $verified)
                                ->where('event_id', $event->event_id)
                                ->get();
        
          foreach ($eventCustomers as $key=>$ec) 
          {
            
              $attendingDoc[] = [
                'custId' => $ec->id,
                'name'=> $ec->full_name,
                'phone' => $ec->phone_no,
                'email' => $ec->email,
                'category' => $ec->category_name,
               
              ];
          }

          //echo '<pre>'; print_r($attendingDoc);
          return view('admin.dashboard_atten_viewAllDoc', compact('pageHeader','attendingDoc', 'verified', 'eventId'));
       
        
    }
    public function logo(Request $request)
    {

        return view('logo-form');
    }

    public function upload(Request $request)
    {

        $filename = 'logo' . "." . $request->file('image')->getClientOriginalExtension();

        echo $filename ;

        echo $request->file('image')->storeAs('public/uploads',$filename);
    }

    public function edit($id, Request $request)
    {

        $data = DB::table('mobilehomeservice')->find($id);

        if(is_null($data)){

            return null ;

        }

        else{

           $data->title = $request['title'];

           $data->image = $request['image'];

           $data->description = $request['description'];

           $date->save();

           return $data;

        }

    }

    public function edit2($id, Request $request)
    {

        $data = DB::table('aesthetic_clinic_services')->find($id);

        if(is_null($data)){

        return null ;

        }

        else{

           $data->title = $request['title'];

           $data->image = $request['image'];

           $data->description = $request['description'];

           $date->save();

           return $data;

        }

    }

    public function edit3($id, Request $request)
    {

        $data = DB::table('mobilehomeservice')->find($id);

        if(is_null($data)){

            return null ;

        }

        else{

           $data->title = $request['title'];

           $data->image = $request['image'];

           $data->description = $request['description'];

           $date->save();

           return $data;

        }

    }

    public function edit4($id, Request $request)
    {

        $data = DB::table('mobilehomeservice')->find($id);

        if(is_null($data)){

            return null ;

        }

        else{

           $data->title = $request['title'];

           $data->image = $request['image'];

           $data->description = $request['description'];

           $date->save();

           return $data;

        }

    }

    public function edit5($id, Request $request)
    {

        $data = DB::table('mobilehomeservice')->find($id);

        if(is_null($data)){

            return null ;

        }

        else{

           $data->title = $request['title'];

           $data->image = $request['image'];

           $data->description = $request['description'];

           $date->save();

           return $data;

        }

    }

}

