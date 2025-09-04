<?php



namespace App\Http\Controllers\Admin;



use App\Http\Controllers\Controller;

use App\Models\Beautician;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;
// use App\Models\Booking;
use Carbon\Carbon;


class DashboardController extends Controller

{

    public function index()
    {
        $data = DB::table('site_settings')->first();
        $pageHeader = "Dashboard";
        // Fetch all bookings for the current authenticated user's agent_id
        if (request()->session()->get('role_id') == '8d04d6df-586e-11ee-b0ba-505bc2e0fcfe') 
        {
            // $data = DB::table('site_settings')->first();
    
            // // Fetch all bookings for the current authenticated user's agent_id
            // $bookings = DB::table('bookings')
            //     ->where('agent_id', auth()->user()->id)
            //     ->get();


            // // Group bookings by month for the current year
            // $bookingsByMonth = $bookings
            //     ->filter(function ($booking) {
            //         return Carbon::parse($booking->created_at)->year == now()->year;
            //     })
            //     ->groupBy(function ($date) {
            //         return Carbon::parse($date->created_at)->format('F');
            //     });

            // // Count the number of bookings for each month
            // $bookingsCountByMonth = [];
            // foreach (config('app.months') as $month) {
            //     $bookingsCountByMonth[] = count($bookingsByMonth[$month] ?? []);
            // }
    
            // // Count the number of bookings for each status
            // $statusesCount = $bookings->groupBy('status')->map->count();
    
           
    
            return view('admin.dashboard_seller', );
        }
        if (request()->session()->get('role_id') == 'a0a6ae76-586e-11ee-b0ba-505bc2e0fcfe') 
        {
            // $data = DB::table('site_settings')->first();
    
            // // Fetch all bookings for the current authenticated user's agent_id
            // $landpurchases = DB::table('land_purchases')
            //     ->where('agent_id', auth()->user()->id)
            //     ->get();


            // // Group bookings by month for the current year
            // $purchasesByMonth = $landpurchases
            //     ->filter(function ($landpurchase) {
            //         return Carbon::parse($landpurchase->created_at)->year == now()->year;
            //     })
            //     ->groupBy(function ($date) {
            //         return Carbon::parse($date->created_at)->format('F');
            //     });

            // // Count the number of bookings for each month
            // $purchasesCountByMonth = [];
            // foreach (config('app.months') as $month) {
            //     $purchasesCountByMonth[] = count($purchasesByMonth[$month] ?? []);
            // }
    
            // // Count the number of bookings for each status
            // $statusesCount =  $landpurchases->groupBy('status')->map->count();
    
           
    
            return view('admin.dashboard_buyer');
        } // Fetch all bookings for the current authenticated user's agent_id
        // $bookings = DB::table('bookings')->get();

        // // Group bookings by month
        // $bookingsByMonth = $bookings->groupBy(function ($date) {
        //     return Carbon::parse($date->created_at)->format('F');
        // });

        // // Count the number of bookings for each month
        // $bookingsCountByMonth = [];
        // foreach (config('app.months') as $month) {
        //     $bookingsCountByMonth[] = count($bookingsByMonth[$month] ?? []);
        // }

        // // Count the number of bookings for each status
        // $statusesCount = $bookings->groupBy('status')->map->count();
        // $prebookings = DB::table('prebooking_details')->get();

        // // Group bookings by month
        // $prebookingsByMonth = $prebookings->groupBy(function ($date) {
        //     return Carbon::parse($date->created_at)->format('F');
        // });

        // // Count the number of bookings for each month
        // $prebookingsCountByMonth = [];
        // foreach (config('app.months') as $month) {
        //     $prebookingsCountByMonth[] = count($prebookingsByMonth[$month] ?? []);
        // }

        // Count the number of bookings for each status
        // $prestatusesCount = $prebookings->groupBy('status')->map->count();
       
       return view('admin.dashboard_admin',);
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

