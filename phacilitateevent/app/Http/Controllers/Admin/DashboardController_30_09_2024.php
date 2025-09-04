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
       return view('admin.dashboard_admin', compact('pageHeader','totalCustomers', 'totalCategories', 'lastEvent', 'totEventDocCount', 'inactiveEventCustomers', 'attendingDoc', 'totInactiveEventDocCount','data', 'newArray', 'eventId'));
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

    public function viewSpent($customer, $event)
    {
      $pageHeader = 'Doctor Spent Time';

      $customerProp = DB::table('customers')->where('id', $customer)->first();

      $custName = $customerProp->full_name;
      $allLogUser = DB::table('app_login_log')
                        ->where('customer_id', $customer)
                        ->where('event_id', $event)
                        ->groupBy('login_id')
                        ->get();

        $uerParam = array();
        foreach($allLogUser as $users)
        {
          $userParam[] = [
            'loginId' => $users->login_id,
            'role_id' => $users->role_id,
           
          ];
        }

        //echo '<pre>'; print_r($userParam);

        $res2 = array();   
       
        $scan_out_time = '';
        foreach($userParam as $usr)
        {
            $welcome = DB::table('app_login_log')
                            ->where('event_id', $event)
                            ->where('customer_id', $customer)
                            ->where('login_id', $usr['loginId'])
                            ->get();
            foreach ($welcome as $wel) 
            {

                $res2[$usr['loginId']][] = [
                  $wel->customer_entry_point => $wel->scan_time,
                  //'login_id' => $wel->login_id
                ];

            }
        }

        //echo '<pre>'; print_r($res2);
        
        foreach($res2 as $key=>$rr)
        {
          foreach ($rr as $kk=>$value) 
          {
            //print_r($value);
            foreach($value as $k=>$val)
            {
              //print_r($k);
              //print_r($val);
                
                if($k == 'in'){
                  //echo '++++';
                  $scan_in_time = $val;
                  $diff_time[$key][] = $scan_in_time;
                  
                }
                elseif($k == 'out')
                //if($k == 'out')
                {
                  //echo '@@@@';
                  $scan_out_time = $val;
                  $diff_time[$key][] = strtotime($scan_out_time) - strtotime($scan_in_time);
                }
            }

          }
        }

        //echo '<pre>'; print_r($diff_time);

        $sumTime = array();
        //$totalTime = 0;
        foreach ($diff_time as $mainKey=>$diff) 
        {
          $totalTime = 0;
          
          foreach($diff as $calculate)
          {
            if(strtotime($calculate) !== false)
            {
              $totalTime = $calculate;
            }
            else
            {
              $totalTime = $totalTime+$calculate;
            }
            
            $sumTime[$mainKey] = $totalTime; 
          }
        }

        //print_r($sumTime); exit();

        $finalOutPut = array();
        foreach ($sumTime as $sumKey => $time) 
        {
            
            $final = DB::table('user_to_facility_maps')
                          ->select('facilitated_items.facilited_items')
                          ->join('facilitated_items', 'user_to_facility_maps.facility_id', '=', 'facilitated_items.facilited_id')
                          ->where('user_to_facility_maps.user_id', $sumKey)
                          ->get();

            foreach($final as $fine)
            {
                //echo '<pre>'; print_r($fine);
              //echo $fine->facilited_items;

              
                $finalOutPut[] = [
                  'facilitated_items' => $fine->facilited_items,
                  'actualTime' => $time
                ];
              
            }
            
        }


          //echo '<pre>'; print_r($finalOutPut); exit();


        return view('admin.dashboard_spent_time_viewAll', compact('pageHeader','finalOutPut', 'custName'));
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

