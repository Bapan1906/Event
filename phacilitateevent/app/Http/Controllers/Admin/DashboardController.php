<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Beautician;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

// use App\Models\Booking;
use Carbon\Carbon;

use App\Models\Event;
use App\Models\Template;
use App\Models\Certificate;
use App\Models\Customer;
use App\Models\FacilitedItem;
use App\Models\Category;





class DashboardController extends Controller
{

    // public function index()
    // {
    //   $data = DB::table('site_settings')->first();
    //   $pageHeader = "Dashboard";

    //   $customers = Customer::where('status', 1)->get();
    //   $totalCustomers = count($customers);

    //   $categories = Category::where('status', 1)->get();
    //   $totalCategories = count($categories);
    //   $promt = '';

    //   //DB::enableQueryLog();
      
    //   $events = DB::table('events')
    //                   ->where('is_delete', 0)
    //                   ->where('event_status', 1)
    //                   ->whereDate('event_end_date', '>=', date('Y-m-d'))
    //                   ->orderBy('event_id', 'ASC')
    //                   //->skip(0)    
    //                   //->take(1)  
    //                   ->first();
    //                   //->get();
    //   //DD(DB::getQueryLog());
        

    //   //echo '<pre>'; print_r($events); exit();
    //   /*
    //     $entry_time = DB::table('app_login_log')
    //                       ->where('event_id', $events->event_id)
    //                       ->where('customer_id', 4)
    //                       //->where('customer_entry_point', 1)
    //                       ->where('role_id', 1)
    //                       ->orderBy('id', 'ASC')
    //                       ->get();
                          
    //     //echo '<pre>'; print_r($entry_time);
    //     $entry = array();
    //     if($entry_time->isNotEmpty())
    //     {
    //       foreach($entry_time as $et1)
    //       {
    //         $entry[] = [

    //           //'entry_time' => $et1->scan_time
    //           $et1->scan_time
    //         ];
    //       }
          
    //     }

    //     $exit_time = DB::table('app_login_log')
    //                       ->where('event_id', $events->event_id)
    //                       ->where('customer_id', 4)
    //                       //->where('customer_entry_point', 2)
    //                       ->where('role_id', 2)
    //                       ->orderBy('id', 'DESC')
    //                       ->get();

    //     //echo '<pre>'; print_r($exit_time); exit();

    //     $exit = array();
    //     if($exit_time->isNotEmpty())
    //     {
    //       foreach($exit_time as $ex1)
    //       {
    //         $exit[] = [

    //           //'exit_time' => $ex1->scan_time
    //           $ex1->scan_time
    //         ];
    //       }
    //     }

    //       //echo '<pre>'; print_r($entry); print_r($exit); 
      
    //     echo '<pre>';
    //     $res = array();

    //     foreach($entry as $ent1)
    //     {
    //       foreach($ent1 as $en)
    //       {
    //         //print_r($en);
    //         $tt[] = $en;
    //       }
    //     }
    //     print_r($tt); 

    //     foreach($exit as $ext1)
    //     {
    //       foreach($ext1 as $ex)
    //       {
    //         //print_r($en);
    //         $tt2[] = $ex;
    //       }
    //     }

    //       print_r($tt2); 

    //       for($i=0; $i < count($tt); $i++)
    //       {
    //         $res[$i] = strtotime($tt2[$i]) - strtotime($tt[$i]);
    //       }
    //       print_r($res);

    //       $kk = strtotime($tt2[0]) - strtotime($tt[0]);
    //       echo $kk;
    //       echo '<br>';
    //       // Calculate the hours 
    //       $hours = floor($kk / 3600); 
        
    //       // Calculate the remaining seconds 
    //       // into minutes 
    //       $minutes = floor(($kk % 3600) / 60); 

    //       echo $hours; echo $minutes;
          
    //       exit();
    //     */

    //     if(!empty($events))
    //     {
    //         $lastEvent = $events->event_name;
    //         $eventId = $events->event_id;

    //         //category Wise Doc Count
    //         $newArray = array();

    //         foreach($categories as $cat)
    //         {
    //             $docList = DB::table('customers')
    //                 ->where('category_id', $cat->id)    
    //                 ->where('event_id', $events->event_id)
    //                 ->get();

    //             $newArray[] = [
    //                 'category' => $cat->category_name,
    //                 'docCount' =>count($docList)
    //             ];
    //         }

    //         //echo '<pre>'; print_r($newArray); exit();
            
    //         $newArray2 = array();
            
    //         $kuku = DB::table('app_login_log')
    //                       ->select('login_id', DB::raw('COUNT(DISTINCT customer_id) as unique_customers'))
    //                       ->where('event_id', $events->event_id)
    //                       ->groupBy('login_id')
    //                       ->get();

    //             foreach($kuku as $ku)
    //             {

    //               //echo '<pre>'; print_r($ku);                 
    //                 $wao =DB::table('user_to_facility_maps')
    //                       ->select('facilitated_items.facilited_items', 'user_to_facility_maps.user_id')
    //                       ->join('facilitated_items', 'user_to_facility_maps.facility_id', '=', 'facilitated_items.facilited_id')
    //                       ->where('user_id', $ku->login_id)
    //                       ->get();
                      
    //                  //echo '<pre>'; print_r($wao);
    //                  foreach($wao as $ww)
    //                  {
    //                     $newArray2[] = [
    //                       'facility' => $ww->facilited_items,
    //                       'docCount' => $ku->unique_customers
    //                     ];
    //                   }     
    //             }
                

    //         //echo '<pre>'; print_r($newArray2); exit();


    //         $eventCustomers = DB::table('customers')
    //                                 ->select('customers.id','customers.full_name', 'customers.email', 'customers.phone_no', 'categories.category_name')
    //                                 ->join('categories','customers.category_id', '=', 'categories.id')
    //                                 ->where('is_delete', 0)
    //                                 ->where('is_verified', 1)
    //                                 ->where('event_id', $events->event_id)
    //                                 ->offset(0)
    //                                 ->take(10)
    //                                 ->get();
    //         //echo '<pre>'; print_r($eventCustomers); exit();
    //         if($eventCustomers->isNotEmpty())
    //         {
    //           $attendingDoc = array();
    //           $entry = array();
    //           $exit = array();
    //           $res = array();
    //           foreach ($eventCustomers as $key=>$ec) 
    //           {

    //             $entry_time = DB::table('app_login_log')
    //                             ->where('event_id', $events->event_id)
    //                             ->where('customer_id', $ec->id)
    //                             //->where('role_id', 1)
    //                             ->where('customer_entry_point', 'in')
    //                             ->orderBy('id', 'ASC')
    //                             //->get();
    //                             ->first();
                
    //             $exit_time = DB::table('app_login_log')
    //                             ->where('event_id', $events->event_id)
    //                             ->where('customer_id', $ec->id)
    //                             //->where('role_id', 2)
    //                             ->where('customer_entry_point', 'out')
    //                             ->orderBy('id', 'DESC')
    //                             //->get();
    //                             ->first();

    //             if(isset($entry_time->scan_time)){
    //               $entry_time_final = $entry_time->scan_time;
    //             }else{
    //               $entry_time_final = '';
    //             }

    //             if(isset($exit_time->scan_time)){
    //               $exit_time_final = $exit_time->scan_time;
    //             }else{
    //               $exit_time_final = '';
    //             }

    //             if($entry_time_final!='' && $exit_time_final!='')
    //             { 
    //               $res = strtotime($exit_time_final) - strtotime($entry_time_final);
    //             }
    //             elseif($entry_time_final!='' && $exit_time_final=='')
    //             {
    //               $res  = $entry_time->scan_time;
    //             }
              
    //             $attendingDoc[] = [
    //               'custId' => $ec->id,
    //               'name'=> $ec->full_name,
    //               'phone' => $ec->phone_no,
    //               'email' => $ec->email,
    //               'category' => $ec->category_name,
    //               'timeSpend' => $res
    //             ];
    //           }
    //           //echo '<pre>'; print_r($entry_time);
    //           //echo '<pre>'; print_r($exit_time);

    //           //print_r($res);
    //           //echo '<pre>'; print_r($attendingDoc); exit();
    //         }
    //         else
    //         {

    //           $attendingDoc = array();
    //         }

    //         $totEventDocCount = count($eventCustomers); 

    //         $inactiveEventCustomers = DB::table('customers')
    //                               ->where('is_delete', 0)
    //                               ->where('is_verified', 0)
    //                               ->where('event_id', $events->event_id)
    //                               ->offset(0)
    //                               ->take(10)
    //                               ->get();

    //         $totInactiveEventDocCount = count($inactiveEventCustomers);

    //         //echo '<pre>'; print_r($attendingDoc); exit();
    //         return view('admin.dashboard_admin', compact('pageHeader','totalCustomers', 'totalCategories', 'lastEvent', 'totEventDocCount', 'inactiveEventCustomers', 'attendingDoc', 'totInactiveEventDocCount','data', 'newArray', 'eventId', 'newArray2'));
    //     }
    //     else
    //     {
    //       $prompt = "Sorry No Event Found"; 

    //       return view('admin.dashboard_admin', compact('pageHeader','totalCustomers', 'totalCategories','data', 'prompt'));
    //     }
    // }

    public function index()
    {
      // Get session event ID
      $sessionEventId = session('event_id');


      $data = DB::table('site_settings')->first();
      $pageHeader = "Dashboard";

      // Total Customers
      if ($sessionEventId > 0) {
         // Count only customers of the selected event
          $totalCustomers = Customer::where('status', 1)
                                    ->where('event_id', $sessionEventId)
                                    ->count();
      } else {
          $totalCustomers = Customer::where('status', 1)->count();
      }

      // Total Categories based on customer relation
      if ($sessionEventId > 0) {
        // Load only categories that have customers in the selected event
          $categories = Category::where('status', 1)
              ->whereIn('id', function ($query) use ($sessionEventId) {
                  $query->select('category_id')
                        ->from('customers')
                        ->where('event_id', $sessionEventId)
                        ->where('is_delete', 0)
                        ->where('status', 1);
              })->get();
      } else {
        // Load all active categories
        $categories = Category::where('status', 1)->get();
      }

      $totalCategories = count($categories);

      // Event fetch logic
      if ($sessionEventId > 0) {
        // Use the selected event
          $events = DB::table('events')
              ->where('event_id', $sessionEventId)
              ->where('is_delete', 0)
              ->where('event_status', 1)
              ->first();
      } else {
         // Load the earliest upcoming active event
          $events = DB::table('events')
              ->where('is_delete', 0)
              ->where('event_status', 1)
              ->whereDate('event_end_date', '>=', date('Y-m-d'))
              ->orderBy('event_id', 'ASC')
              ->first();
      }

       // If event exists, show data
      if (!empty($events)) {
          $lastEvent = $events->event_name;
          $eventId = $events->event_id;

          // Category-wise customer count
          $events = Event::where('event_status', 1)->where('is_delete', 0)->get(); //Load events for dropdown 

          $newArray = [];
          foreach ($categories as $cat) {
              $query = DB::table('customers')
                  ->where('category_id', $cat->id)
                  ->where('is_delete', 0)
                  ->where('status', 1);

              if ($sessionEventId > 0) {
                  $query->where('event_id', $sessionEventId);
              }

              $docList = $query->get();

              $newArray[] = [
                  'category' => $cat->category_name,
                  'docCount' => count($docList)
              ];
          }

          // Facility-wise customer count
          $newArray2 = [];
          $kuku = DB::table('app_login_log')
              ->select('login_id', DB::raw('COUNT(DISTINCT customer_id) as unique_customers'));

          if ($sessionEventId > 0) {
              $kuku->where('event_id', $sessionEventId);
          }

          $kuku = $kuku->groupBy('login_id')->get();

          foreach ($kuku as $ku) {
              $wao = DB::table('user_to_facility_maps')
                  ->select('facilitated_items.facilited_items', 'user_to_facility_maps.user_id')
                  ->join('facilitated_items', 'user_to_facility_maps.facility_id', '=', 'facilitated_items.facilited_id')
                  ->where('user_id', $ku->login_id)
                  ->get();

              foreach ($wao as $ww) {
                  $newArray2[] = [
                      'facility' => $ww->facilited_items,
                      'docCount' => $ku->unique_customers
                  ];
              }
          }

          // Verified customers for dashboard preview
          $eventCustomers = DB::table('customers')
              ->select('customers.id','customers.full_name', 'customers.email', 'customers.phone_no', 'categories.category_name')
              ->join('categories','customers.category_id', '=', 'categories.id')
              ->where('is_delete', 0)
              ->where('is_verified', 1)
              ->where('event_id', $eventId)
              ->offset(0)
              ->take(10)
              ->get();

          // Calculate Time Spent
          $attendingDoc = [];
          foreach ($eventCustomers as $ec) {
              $entry_time = DB::table('app_login_log')
                  ->where('event_id', $eventId)
                  ->where('customer_id', $ec->id)
                  ->where('customer_entry_point', 'in')
                  ->orderBy('id', 'ASC')
                  ->first();

              $exit_time = DB::table('app_login_log')
                  ->where('event_id', $eventId)
                  ->where('customer_id', $ec->id)
                  ->where('customer_entry_point', 'out')
                  ->orderBy('id', 'DESC')
                  ->first();

              $entry_time_final = $entry_time->scan_time ?? '';
              $exit_time_final = $exit_time->scan_time ?? '';
              $res = '';

              if ($entry_time_final && $exit_time_final) {
                  $res = strtotime($exit_time_final) - strtotime($entry_time_final);
              } elseif ($entry_time_final && !$exit_time_final) {
                  $res = $entry_time_final;
              }

              $attendingDoc[] = [
                  'custId' => $ec->id,
                  'name' => $ec->full_name,
                  'phone' => $ec->phone_no,
                  'email' => $ec->email,
                  'category' => $ec->category_name,
                  'timeSpend' => $res
              ];
          }

          $totEventDocCount = count($eventCustomers);

          $inactiveEventCustomers = DB::table('customers')
              ->where('is_delete', 0)
              ->where('is_verified', 0)
              ->where('event_id', $eventId)
              ->offset(0)
              ->take(10)
              ->get();

          $totInactiveEventDocCount = count($inactiveEventCustomers);

          return view('admin.dashboard_admin', compact(
              'pageHeader',
              'totalCustomers',
              'totalCategories',
              'lastEvent',
              'totEventDocCount',
              'inactiveEventCustomers',
              'attendingDoc',
              'totInactiveEventDocCount',
              'data',
              'newArray',
              'eventId',
              'newArray2',
              'events'
          ));
      } else {
          $prompt = "Sorry No Event Found";
          return view('admin.dashboard_admin', compact(
              'pageHeader',
              'totalCustomers',
              'totalCategories',
              'data',
              'prompt'
          ));
      }
    }

    // Fetch Category Wise customer
    public function fetchCategoryWiseCustomers(Request $request){
      $eventId = $request->event_id;

      //  list of active categories that are actually used by customers
      $categories = Category::where('status', 1)  // Only active categories
          ->whereIn('id', function ($query) use ($eventId) {

              $query->select('category_id') // Select only 'category_id' values
                    ->from('customers')
                    ->where('event_id', $eventId)  // Belongs to selected event
                    ->where('is_delete', 0) 
                    ->where('status', 1);
          })->get();
      
      
      $newArray = [];
      
      // Loop through all categories
      foreach ($categories as $cat) {
          $docCount = DB::table('customers')  // Count customers in each category
              ->where('category_id', $cat->id)
              ->where('event_id', $eventId)
              ->where('is_delete', 0)
              ->where('status', 1)
              ->count();

          // Store the result
          $newArray[] = [
              'category' => $cat->category_name,
              'docCount' => $docCount
          ];
      }

      return response()->json($newArray);

    }
    
    // Fetch Facility Wise Customer Count
    public function fetchFacilityWiseCustomers(Request $request)
    {
      $eventId = $request->event_id;

      $result = [];

      $facilityCounts = DB::table('app_login_log')
          ->select('login_id', DB::raw('COUNT(DISTINCT customer_id) as unique_customers'))
          ->where('event_id', $eventId)
          ->groupBy('login_id')
          ->get();

      foreach ($facilityCounts as $entry) {
          $facilities = DB::table('user_to_facility_maps')
              ->select('facilitated_items.facilited_items')
              ->join('facilitated_items', 'user_to_facility_maps.facility_id', '=', 'facilitated_items.facilited_id')
              ->where('user_to_facility_maps.user_id', $entry->login_id)
              ->get();

          foreach ($facilities as $facility) {
              $result[] = [
                  'facility' => $facility->facilited_items,
                  'docCount' => $entry->unique_customers
              ];
          }
      }

      return response()->json($result);
    }






    public function viewAll($verified, $event)
    {
      $pageHeader = 'Attending Customers';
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
      $pageHeader = 'Attending Customers';
      $Allevents = Event::all(); 

      
      $isAdmin = session('is_admin');
      $u_name = session('name');

      if (session()->has('event_id')) {
        $eventId = session('event_id');
        
      }else{
        
        $event = Event::where('event_status', 1)
                        ->where('is_delete', 0)
                        ->whereDate('event_start_date', '<=', date('Y-m-d'))
                        ->orderBy('event_id', 'ASC')
                        ->first();

        $eventId = $event->event_id;
        
      }
        // echo '<pre>'; print_r($event); exit();
        // dd($event);
        
        $attendingDoc = array();
        // foreach ($event as $key=>$ev) {
          $eventCustomers = DB::table('customers')
                                ->select('customers.id','customers.event_id','customers.full_name', 'customers.email', 'customers.phone_no', 'categories.category_name', 'events.event_name')
                                ->join('categories','customers.category_id', '=', 'categories.id')
                                ->join('events','customers.event_id', '=', 'events.event_id')
                                ->where('customers.is_delete', 0)
                                ->where('customers.is_verified', $verified)
                                ->where('customers.event_id', $eventId)
                                ->get();

       
        
          foreach ($eventCustomers as $key=>$ec) 
          {
            
              $attendingDoc[] = [
                'custId' => $ec->id,
                'event_id' => $ec->event_id,
                'name'=> $ec->full_name,
                'phone' => $ec->phone_no,
                'email' => $ec->email,
                'category' => $ec->category_name,
                'event_name' => $ec->event_name,
                
              ];
          }
        // }

        $NoOfCust = count($attendingDoc);


          // dd($attendingDoc);

          // dd('hiiiiii kkk?');
          //echo '<pre>'; print_r($attendingDoc);
          return view('admin.dashboard_atten_viewAllDoc', compact('pageHeader','attendingDoc', 'verified', 'eventId', 'NoOfCust', 'Allevents'));
       
        
    }

    public function searchListAttendance(Request $request, $verified){

      $pageHeader = 'Attending Doctors';
      $Allevents = Event::all(); 


      $eventId = $request->get('event_id');
      $attendingDoc = array();
    
      $eventCustomers = DB::table('customers')
                            ->select('customers.id','customers.event_id','customers.full_name', 'customers.email', 'customers.phone_no', 'categories.category_name', 'events.event_name')
                            ->join('categories','customers.category_id', '=', 'categories.id')
                            ->join('events','customers.event_id', '=', 'events.event_id')
                            ->where('customers.is_delete', 0)
                            ->where('customers.is_verified', $verified)
                            ->where('customers.event_id', $eventId)
                            ->get();

       
        
      foreach ($eventCustomers as $key=>$ec) 
      {
        
          $attendingDoc[] = [
            'custId' => $ec->id,
            'event_id' => $ec->event_id,
            'name'=> $ec->full_name,
            'phone' => $ec->phone_no,
            'email' => $ec->email,
            'category' => $ec->category_name,
            'event_name' => $ec->event_name,
            
          ];
      }
      

      $NoOfCust = count($attendingDoc);


      // dd($attendingDoc);
      //echo '<pre>'; print_r($attendingDoc);
      return view('admin.dashboard_atten_viewAllDoc', compact('pageHeader','attendingDoc', 'verified', 'eventId', 'NoOfCust', 'Allevents'));
       
        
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




    // public function AttendedCustomerList(){

    //   $pageHeader = 'Attended Customers';
    //   $Allevents = Event::all(); 

      
    //   $isAdmin = session('is_admin');
    //   $u_name = session('name');

    //   if (session()->has('event_id')) {
    //     $eventId = session('event_id');
        
    //   }else{
        
    //     $event = Event::where('event_status', 1)
    //                     ->where('is_delete', 0)
    //                     ->whereDate('event_start_date', '<=', date('Y-m-d'))
    //                     ->orderBy('event_id', 'ASC')
    //                     ->first();

    //     $eventId = $event->event_id;
        
    //   }

    //   $attendingDoc = array();
    //     // foreach ($event as $key=>$ev) {
    //       $eventCustomers = DB::table('customers')
    //                             ->select('customers.id','customers.event_id','customers.full_name', 'customers.email', 'customers.phone_no', 'categories.category_name', 'events.event_name')
    //                             ->join('categories','customers.category_id', '=', 'categories.id')
    //                             ->join('events','customers.event_id', '=', 'events.event_id')
    //                             ->where('customers.is_delete', 0)
    //                             ->where('customers.is_verified', $verified)
    //                             ->where('customers.event_id', $eventId)
    //                             ->get();

       
        
    //       foreach ($eventCustomers as $key=>$ec) 
    //       {
            
    //           $attendingDoc[] = [
    //             'custId' => $ec->id,
    //             'event_id' => $ec->event_id,
    //             'name'=> $ec->full_name,
    //             'phone' => $ec->phone_no,
    //             'email' => $ec->email,
    //             'category' => $ec->category_name,
    //             'event_name' => $ec->event_name,
                
    //           ];
    //       }
    //     // }

    //     $NoOfCust = count($attendingDoc);




    //   // if (session()->has('event_id')) {
    //   //   $eventId = session('event_id');

    //   //   $data = DB::table('app_login_log')
    //   //               ->select('app_login_log.*', 'events.event_name', 'customers.full_name', DB::raw('COUNT(*) as login_count'))
    //   //               ->join('events','app_login_log.event_id', '=', 'events.event_id')
    //   //               ->join('customers','app_login_log.event_id', '=', 'customers.event_id')
    //   //               ->where('app_login_log.event_id', $eventId)
    //   //               ->groupBy('customer_id')
    //   //               ->get();
        
    //   // }else{
        
        


    //   //   $data = DB::table('app_login_log')
    //   //               ->select('app_login_log.*', 'events.event_name', 'customers.full_name', DB::raw('COUNT(*) as login_count'))
    //   //               ->join('events','app_login_log.event_id', '=', 'events.event_id')
    //   //               ->join('customers','app_login_log.event_id', '=', 'customers.event_id')
    //   //               ->groupBy('event_id', 'customer_id')
    //   //               ->get();
    //   // }


    //   // dd($data);
    //   return view('admin.attended_customer', compact('pageHeader','Allevents', 'isAdmin', 'u_name', 'data'));
    // }

    

    


    public function AttendedCustomerAssignCertificate($customer, $event) {


      $pageHeader = 'Certificate Templates';
      $templates = Template::where('event_id', $event)->where('is_delete', 0)->get();

      
      return view('admin.attended_customer_select_certificate', compact('pageHeader', 'customer', 'event', 'templates'));

    }

    public function certificateSearch($customer, $tempId)
    {
     

        $customer = Customer::where('id', $customer)->first();
        $certificateDetails = Template::where('id', $tempId)->first();

        $cust_name = $customer->full_name;
        $title  = $certificateDetails->template_name;
       
       
        $route = route('certificate.assign', [$customer->id, $certificateDetails->id]);



        // Prepare the HTML source code for the certificate
        $htmlSource = $certificateDetails->source_code;
        $htmlSource = str_replace('{{name}}', $cust_name, $htmlSource);
        $htmlSource = str_replace('{{title}}', $title, $htmlSource);
        $htmlSource = str_replace('{{route}}', $route, $htmlSource);

       

        return view('admin.customer_certificate', compact('certificateDetails', 'htmlSource', 'customer'));
    }


    public function assignCertificate($customerId, $tempId)
    {

      $customer = Customer::findOrFail($customerId);
      $certificateDetails = Template::findOrFail($tempId);

      // $cust_name = $customer->full_name;
      // $title  = $certificateDetails->template_name;
      
      
      // $route = route('certificate.assign', [$customer->id, $certificateDetails->id]);



      // Prepare the HTML source code for the certificate
      // $htmlSource = $certificateDetails->source_code;
      // $htmlSource = str_replace('{{name}}', $cust_name, $htmlSource);
      // $htmlSource = str_replace('{{title}}', $title, $htmlSource);
      // $htmlSource = str_replace('{{route}}', $route, $htmlSource);
      // dd($certificateDetails);

        // Generate PDF from the certificate blade view
        $pdf = Pdf::loadView('admin.customer_certificate_pdf', compact('customer', 'certificateDetails'));
      // $pdf = Pdf::loadView('admin.customer_certificate', compact('certificateDetails', 'htmlSource', 'customer'));

        // Generate unique file name
        $fileName = 'certificate_' . $customer->id . '_' . time() . '.pdf';

        // Save PDF to storage (public/certificates)
        $pdf->save(public_path('certificates/' . $fileName));

        // Store in customer_certificates table (Example Model: CustomerCertificate)
      
        DB::table('customer_certiificate')->insert([
          'customer_id'   => $customer->id,
          'certificate_id'=> $certificateDetails->id,
          'file_name'     => $fileName,
          'created_at'    => Carbon::now(),
        ]);

       

        // Download PDF for user
        return $pdf->download($fileName);
    }



}

