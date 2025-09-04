<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use App\Models\Property;
use App\Models\Plot;
use App\Models\SubCompany;
use App\Models\Customer;
use App\Models\User;
use App\Models\Event;
use App\Models\CustomerPropertyMap;
use App\Models\Applicant;
use App\Models\PrebookingDetail;
use App\Models\CommissionAgentMap;
use App\Models\CommissionCategory;
use App\Models\BookingTransactionDetail;
use App\Models\Booking;
use App\Models\InstallmentTransactionDetail;
use App\Models\SellerAgentCommisionDetail;
use App\Models\LandPurchase;
use App\Mail\LockingMail;
use App\Mail\CompleteMail;
use App\Mail\CustomerRegistrationConfirmation;
use App\Mail\EmiCompletionMail;
use App\Models\Category;
use Ramsey\Uuid\Uuid;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Hash;


class CustomerController extends Controller
{
    /*
        public function index(Request $request)
        {
            //$data = session()->all();
            //echo '<pre>'; print_r($data);

            $pageHeader = "Customer Management";
            $data = session()->all();

            //echo '<pre>'; print_r($data);
            $customerId = session('customer_id');

            if (isset($customerId) && $customerId >= 0) {

                if ($customerId != '') {
                    $fetchCust = DB::table('customers')
                        ->where('id', $customerId)
                        ->first();
                    $newDob = date("d/m/Y", strtotime($fetchCust->dob));
                    $full_name = $fetchCust->full_name;
                    $phone_no = $fetchCust->phone_no;
                    $email = $fetchCust->email;
                    $document_type = $fetchCust->document_type;
                    $document_id = $fetchCust->document_id;
                    $address = $fetchCust->address;
                    $gurdian_type = $fetchCust->gurdian_type;
                    $gurdian_name = $fetchCust->gurdian_name;
                    $occupation = $fetchCust->occupation;
                    $by_faith = $fetchCust->by_faith;
                    $nationality = $fetchCust->nationality;
                } else {
                    $full_name = '';
                    $phone_no = '';
                    $email = '';
                    $document_type = '';
                    $document_id = '';
                    $address = '';
                    $gurdian_type = '';
                    $gurdian_name = '';
                    $occupation = '';
                    $by_faith = '';
                    $nationality = '';
                    $newDob = '';
                }

                return view('admin.customer.add_customer2', compact('pageHeader', 'full_name', 'phone_no', 'email', 'document_type', 'document_id', 'address', 'gurdian_type', 'gurdian_name', 'occupation', 'by_faith', 'nationality', 'newDob'));
            } else {

                if ($customerId != '') {
                    $fetchCust = DB::table('customers')
                        ->where('id', $customerId)
                        ->first();
                    $newDob = date("d/m/Y", strtotime($fetchCust->dob));
                    $full_name = $fetchCust->full_name;
                    $phone_no = $fetchCust->phone_no;
                    $email = $fetchCust->email;
                    $document_type = $fetchCust->document_type;
                    $document_id = $fetchCust->document_id;
                    $address = $fetchCust->address;
                    $gurdian_type = $fetchCust->gurdian_type;
                    $gurdian_name = $fetchCust->gurdian_name;
                    $occupation = $fetchCust->occupation;
                    $by_faith = $fetchCust->by_faith;
                    $nationality = $fetchCust->nationality;
                } else {
                    $full_name = '';
                    $phone_no = '';
                    $email = '';
                    $document_type = '';
                    $document_id = '';
                    $address = '';
                    $gurdian_type = '';
                    $gurdian_name = '';
                    $occupation = '';
                    $by_faith = '';
                    $nationality = '';
                    $newDob = '';
                }

                return view('admin.customer.add_customer', compact('pageHeader', 'full_name', 'phone_no', 'email', 'document_type', 'document_id', 'address', 'gurdian_type', 'gurdian_name', 'occupation', 'by_faith', 'nationality', 'newDob'));
            }

        }

        public function add(Request $request)
        {
            //$customerId = $request->cust_id;
            $customerId = $request->filled('customer_id') ? $request->customer_id : null;

            // Only update the session value if the request value is not null
            if ($customerId !== null) {
                session()->put('customer_id', $customerId);
            }

            if ($customerId != '') {
                
                //$data = session()->all();
                //echo '<pre>';
                //print_r($data);
                
                $lastApplicantId = session('last_applicant_id');
                $result = DB::table('applicants')->where('id', $lastApplicantId)->delete();


                $customer = Customer::find($customerId);

                $applicant = new Applicant();
                $applicant->prebooking_id = null; // Update this with the correct prebooking_id
                $applicant->applicant_name = $customer->full_name;
                $applicant->gurdian_type = $customer->gurdian_type;
                $applicant->gurdian_name = $customer->gurdian_name;
                $applicant->occupation = $customer->occupation;
                $applicant->by_faith = $customer->by_faith;
                $applicant->nationality = $customer->nationality;
                $applicant->nominee_name = ''; // Set nominee_name to empty
                $applicant->relationship_with_applicant = ''; // Set relationship_with_applicant to empty
                $applicant->applicant_number = 1; // Set the applicant_number to 1
                $applicant->dob = $customer->dob;

                // Save the new applicant
                $applicant->save();
                $lastInsertedId = $applicant->id;
                session()->put('last_applicant_id', $lastInsertedId);
            } else {
                
                //$data = session()->all();
                //echo '<pre>';
                //print_r($data);
                //echo '//////';
                //echo $customerId;
                

                //session()->flash('message', 'Customer already exists.');
                //return redirect('/connect/user/customer-list');

                $url_test = '/connect/sale-a-property/prebooking-form/step2/' . session('customer_id');
                return redirect($url_test);
            }

            //return redirect('/connect/sale-a-property/prebooking-form/step2/' . $lastId);

            return redirect('/connect/sale-a-property/prebooking-form/step2/' . $customerId);
            //}
        }

        

        public function addOldCustomer($customer_id)
        {
            session()->put('customer_id', $customer_id);
            $customer = Customer::find($customer_id);

            // Create a new applicant and assign the relevant fields from the customer
            $applicant = new Applicant();
            $applicant->prebooking_id = null; // Update this with the correct prebooking_id
            $applicant->applicant_name = $customer->full_name;
            $applicant->gurdian_type = $customer->gurdian_type;
            $applicant->gurdian_name = $customer->gurdian_name;
            $applicant->occupation = $customer->occupation;
            $applicant->by_faith = $customer->by_faith;
            $applicant->nationality = $customer->nationality;
            $applicant->nominee_name = ''; // Set nominee_name to empty
            $applicant->relationship_with_applicant = ''; // Set relationship_with_applicant to empty
            $applicant->applicant_number = 1; // Set the applicant_number to 1
            $applicant->dob = $customer->dob;

            // Save the new applicant
            $applicant->save();
            $lastInsertedId = $applicant->id;
            session()->put('last_applicant_id', $lastInsertedId);
            // Return a success response or redirect as per your requirements
            return redirect('/connect/sale-a-property/prebooking-form/step2/' . $customer_id);
        }


        public function add2(Request $request)
        {

            $customerId = session('customer_id');
            $company_id = $request->sessCompanyId;

            $backCheck2 = '2';
            session()->put('back_check2', $backCheck2);

            if ($company_id > 0) {
                $prebookingId = session('last_prebooking_id');
                $lastApplicantId = session('last_applicant_id');

                $updateArray = [

                    'customer_id' => session('customer_id'),
                    'property_id' => $request->property2,
                    'company_id' => $request->sub_company,
                    'plot_id' => $request->plot,
                    'agent_id' => auth()->user()->id
                ];

                // Update values to Prebooking Table logic

                $result = DB::table('prebooking_details')
                    ->where('id', $prebookingId)
                    ->update($updateArray);


                session()->flash('message', 'Details updated successfully.');
                return redirect('/connect/sale-a-property/prebooking-form/step3/' . $lastApplicantId . '/' . $customerId);
            } else {
                //$data  = session()->all();
                //echo '<pre>'; print_r($data); exit();

                $prebookingDetail = new PrebookingDetail();
                $prebookingDetail->customer_id = session('customer_id');
                $prebookingDetail->property_id = $request->property;
                $prebookingDetail->company_id = $request->sub_company;
                $prebookingDetail->plot_id = $request->plot;
                $prebookingDetail->agent_id = auth()->user()->id;

                // Assigning values to other fields as per your application logic

                $prebookingDetail->save();

                // Get the ID of the last inserted record
                $lastInsertedId = $prebookingDetail->id;
               

                // Store the last inserted ID in the session
                session()->put('last_prebooking_id', $lastInsertedId);
                $lastApplicantId = session('last_applicant_id');

                session()->flash('message', 'Details added successfully.');
                return redirect('/connect/sale-a-property/prebooking-form/step3/' . $lastApplicantId . '/' . $customerId);

            }
        }

        public function add3(Request $request)
        {
            $customerId = session('customer_id');
            $applicantsData = $request->all();
            $prebookingId = session('last_prebooking_id');

            $check = isset($request->backStep3) ? $request->backStep3 : '';


            if ($check != '') {
                DB::table('applicants')->where('prebooking_id', $prebookingId)->delete();

                $applicants = [];
                foreach ($applicantsData['applicant_name'] as $key => $applicantName) {
                    $applicant = [
                        'prebooking_id' => $prebookingId,
                        'applicant_name' => $applicantName,
                        //'applicant_number' => $applicantsData['number_selection'][$key],
                        'gurdian_type' => $applicantsData['gurdian_type'][$key],
                        'gurdian_name' => $applicantsData['gurdian_name'][$key],
                        'occupation' => $applicantsData['occupation'][$key],
                        'by_faith' => $applicantsData['by_faith'][$key],
                        'nationality' => $applicantsData['nationality'][$key],
                        'nominee_name' => $applicantsData['nominee_name'][$key],
                        'relationship_with_applicant' => $applicantsData['relationship_with_applicant'][$key],
                        'dob' => $applicantsData['dob'][$key],
                    ];

                    // If the applicant_id exists, update the applicant; otherwise, add a new applicant
                    if (isset($applicantsData['applicant_id'][$key])) {
                        Applicant::where('id', $applicantsData['applicant_id'][$key])->update($applicant);
                    } else {
                        $applicants[] = $applicant;
                    }
                }

                // Insert the remaining applicants into the database
                if (!empty($applicants)) {
                    Applicant::insert($applicants);
                }

                $backCheck = '1';
                session()->put('back_check', $backCheck);


                $lastApplicantId = session('last_applicant_id');
                session()->flash('message', 'Applicants added successfully.');
                return redirect('/connect/sale-a-property/prebooking-form/step4/' . $lastApplicantId . '/' . $customerId);
            } else {
                $applicants = [];
                foreach ($applicantsData['applicant_name'] as $key => $applicantName) {
                    $applicant = [
                        'prebooking_id' => $prebookingId,
                        'applicant_name' => $applicantName,
                        //'applicant_number' => $applicantsData['number_selection'][$key],
                        'gurdian_type' => $applicantsData['gurdian_type'][$key],
                        'gurdian_name' => $applicantsData['gurdian_name'][$key],
                        'occupation' => $applicantsData['occupation'][$key],
                        'by_faith' => $applicantsData['by_faith'][$key],
                        'nationality' => $applicantsData['nationality'][$key],
                        'nominee_name' => $applicantsData['nominee_name'][$key],
                        'relationship_with_applicant' => $applicantsData['relationship_with_applicant'][$key],
                        'dob' => $applicantsData['dob'][$key],
                    ];

                    // If the applicant_id exists, update the applicant; otherwise, add a new applicant
                    if (isset($applicantsData['applicant_id'][$key])) {
                        Applicant::where('id', $applicantsData['applicant_id'][$key])->update($applicant);
                    } else {
                        $applicants[] = $applicant;
                    }
                }

                // Insert the remaining applicants into the database
                if (!empty($applicants)) {
                    Applicant::insert($applicants);
                }

                $backCheck = '1';
                session()->put('back_check', $backCheck);


                $lastApplicantId = session('last_applicant_id');
                session()->flash('message', 'Applicants added successfully.');
                return redirect('/connect/sale-a-property/prebooking-form/step4/' . $lastApplicantId . '/' . $customerId);
            }
        }

        public function add4(Request $request)
        {
            //$data = session()->all();
            //echo '<pre>'; print_r($data); exit();
            $plotInputKH = $request->plot_area_kh;
            $plotInputCH = $request->plot_area_ch;
            $plotInputSFT = $request->plot_area_sft;
            $plotAreaKH = $request->total_plot_area_in_kh;
            $plotWidth = $request->plot_width;
            $plotLength = $request->plot_length;
            $plotType = $request->plot_type;
            $ratePerKH = $request->plot_rate;
            $totalValue = $request->total_plot_value;
            $discountAmount = $request->discount_amount;
            $netValue = $request->net_plot_value;
            $lockingAmount = $request->locking_amount;
            $transactionID = $request->transaction_id;
            $paymentType = $request->payment_type;
            $chequeDate = $request->cheque_date;
            $branchName = $request->bank_branch_name;
            $status = 'Pending';
            $agentCommission = $request->agent_commission;


            $lastPrebookingID = session('last_prebooking_id');

            // Find the plot record in the database
            $plot = PrebookingDetail::where('id', $lastPrebookingID)->first();

            if ($plot) {
                $plot->plot_input_kh = $plotInputKH;
                $plot->plot_input_ch = $plotInputCH;
                $plot->plot_input_sft = $plotInputSFT;
                $plot->plot_area_kh = $plotAreaKH;
                $plot->plot_width = $plotWidth;
                $plot->plot_length = $plotLength;
                $plot->plot_type = $plotType;
                $plot->rate_per_kh = $ratePerKH;
                $plot->total_value = $totalValue;
                $plot->discount_amount = $discountAmount;
                $plot->net_value = $netValue;
                $plot->locking_amount = $lockingAmount;
                $plot->transaction_id = $transactionID;
                $plot->payment_type = $paymentType;
                $plot->cheque_date = $chequeDate;
                $plot->bank_branch_name = $branchName;
                $plot->status = $status;
                $plot->agent_commission = $agentCommission;

                $plot->save();
                $customer = Customer::find(session('customer_id'));
                $email = $customer->email;
                Mail::to($email)->send(new LockingMail($lockingAmount));
            } else {
                // Handle the case where no record is found
                return "No record found for Prebooking ID: $lastPrebookingID";
            }

            //----- Reset Session ---- 
            $request->session()->forget('customer_id');
            $request->session()->forget('last_applicant_id');
            $request->session()->forget('last_prebooking_id');
            $request->session()->forget('back_check');
            $request->session()->forget('back_check2');

            session()->flash('message', 'Application successful');
            return redirect('/connect/sale-a-property/prebooking-list');

        }

        public function step2(Request $request)
        {
            $data = session()->all();
            //echo '<pre>'; print_r($data);
            $subCompanies = SubCompany::all();



            $pageHeader = "Customer Management";

            $customerId = session('customer_id');

            $sessPreBookId = session('last_prebooking_id');
            $backCheck2 = session('back_check2');
            if ($backCheck2 != '') {

                $subCompany = DB::table('prebooking_details')
                    ->select('company_id')
                    ->where('id', $sessPreBookId)
                    ->first();

                
                ///=====checking
                

                $fetchPlot = DB::table('prebooking_details')
                    ->select('plot_id')
                    ->where('company_id', $subCompany->company_id)
                    ->distinct()
                    ->get();
                $allBookingPlots = array();
                if ($fetchPlot->isEmpty()) {
                    $allPlots[] = '';
                } else {
                    foreach ($fetchPlot as $plots) {
                        $allPlots[] = $plots->plot_id;
                    }
                }

                $allNaturalPlots = array();
                $fetchAllPlot = DB::table('plots')
                    ->select('plot_id')
                    ->get();
                if ($fetchAllPlot->isEmpty()) {
                    $allNaturalPlots[] = '';
                } else {
                    foreach ($fetchAllPlot as $nplots) {
                        $allNaturalPlots[] = $nplots->plot_id;
                    }
                }

                //echo '<pre>'; print_r($allPlots); echo '<pre>'; print_r($allNaturalPlots); exit();

                $output = array_merge(array_diff($allPlots, $allNaturalPlots), array_diff($allNaturalPlots, $allPlots));
                //echo '<pre>'; print_r($output); exit();

                $test = DB::table('plots')
                    ->select('property_id')
                    ->whereIn('plot_id', $output)
                    ->distinct()
                    ->get();
                //echo '<pre>'; print_r($test); exit();

                $allPropId = array();
                if ($test->isEmpty()) {
                    $allPropId = '';
                } else {
                    foreach ($test as $allP) {
                        $allPropId[] = $allP->property_id;
                    }
                }

                //print_r($allPropId); exit();
                
                
                ///===End Checking
                

                $allProperty = DB::table('properties')
                    ->where('company_id', $subCompany->company_id)
                    ->get();


                if ($sessPreBookId != '') {
                    $fetchPreBook = DB::table('prebooking_details')
                        ->where('id', $sessPreBookId)
                        ->first();
                    $property_id = $fetchPreBook->property_id;
                    $company_id = $fetchPreBook->company_id;
                } else {
                    $property_id = 0;
                    $company_id = 0;
                }
                // Fetch all plots
                $plots = Plot::all();

                // Fetch plot_ids with status 'Approved' or 'Pending' from prebooking_details
                $bookedPlotIds = PrebookingDetail::whereIn('status', ['Approved', 'Pending'])
                    ->pluck('plot_id')
                    ->all();

                // Filter the available plots based on the retrieved plot_ids
                $availablePlots = $plots->reject(function ($plot) use ($bookedPlotIds) {
                    return in_array($plot->plot_id, $bookedPlotIds);
                });

                return view('admin.customer.add_customer_step2_back', compact('pageHeader', 'customerId', 'subCompanies', 'availablePlots', 'property_id', 'company_id', 'allProperty'));
            } else {
                $allProperty = Property::all();

                if ($sessPreBookId != '') {
                    $fetchPreBook = DB::table('prebooking_details')
                        ->where('id', $sessPreBookId)
                        ->first();
                    $property_id = $fetchPreBook->property_id;
                    $company_id = $fetchPreBook->company_id;
                } else {
                    $property_id = 0;
                    $company_id = 0;
                }

                // Fetch all plots
                $plots = Plot::all();

                // Fetch plot_ids with status 'Approved' or 'Pending' from prebooking_details
                $bookedPlotIds = PrebookingDetail::whereIn('status', ['Approved', 'Pending'])
                    ->pluck('plot_id')
                    ->all();

                // Filter the available plots based on the retrieved plot_ids
                $availablePlots = $plots->reject(function ($plot) use ($bookedPlotIds) {
                    return in_array($plot->plot_id, $bookedPlotIds);
                });

                return view('admin.customer.add_customer_step2', compact('pageHeader', 'customerId', 'subCompanies', 'availablePlots', 'property_id', 'company_id', 'allProperty'));
            }
        }

        public function step3(Request $request)
        {
            $returnStep = session('back_check');
            if ($returnStep == 1) {
                $prebookingId = session('last_prebooking_id');
                //$data  = session()->all();
                //echo '<pre>'; print_r($data); exit();

                $fetchApplicant = DB::table('applicants')
                    ->where('prebooking_id', $prebookingId)
                    ->get();
                $countApplicant = count($fetchApplicant);

                $lastApplicantId = session('last_applicant_id');
                $applicant = null;
                $customerId = request()->segment(6);

                if (!is_null($lastApplicantId)) {
                    $applicant = Applicant::find($lastApplicantId);
                }

                return view('admin.customer.add_customer_step3_back', compact('applicant', 'lastApplicantId', 'customerId', 'countApplicant', 'fetchApplicant'));
            } else {

                $prebookingId = session('last_prebooking_id');
                //$data  = session()->all();
                //echo '<pre>'; print_r($data); exit();

                $fetchApplicant = DB::table('applicants')
                    ->where('prebooking_id', $prebookingId)
                    ->get();
                $countApplicant = count($fetchApplicant);

                $lastApplicantId = session('last_applicant_id');
                $applicant = null;
                $customerId = request()->segment(6);

                if (!is_null($lastApplicantId)) {
                    $applicant = Applicant::find($lastApplicantId);
                }

                return view('admin.customer.add_customer_step3', compact('applicant', 'lastApplicantId', 'customerId', 'countApplicant', 'fetchApplicant'));
            }


        }

        public function step4()
        {
            //$data  = session()->all();
            //echo '<pre>'; print_r($data); exit();
            $customerId = request()->segment(6);
            $lastPrebookingId = session('last_prebooking_id');
            $lastApplicantId = session('last_applicant_id');
            $applicant = null;
            $categoryPercentage = null;

            if (!is_null($lastApplicantId)) {
                $applicant = Applicant::find($lastApplicantId);

                // Fetching agent_id using last_prebooking_id
                $prebookingDetails = PrebookingDetail::where('id', $lastPrebookingId)->first();
                if ($prebookingDetails) {
                    $agentId = $prebookingDetails->agent_id;

                    // Fetching commission_category_id based on the user_id (agent_id)
                    $commissionAgentMap = CommissionAgentMap::where('user_id', $agentId)->first();
                    if ($commissionAgentMap) {
                        $commissionCategoryId = $commissionAgentMap->commission_category_id;

                        // Fetching category_percentage from commission_categories table
                        $commissionCategory = CommissionCategory::where('id', $commissionCategoryId)->first();
                        if ($commissionCategory) {
                            $categoryPercentage = $commissionCategory->category_percentage;
                        }
                    }
                }
            }

            return view('admin.customer.add_customer_step4', compact('applicant', 'lastApplicantId', 'categoryPercentage', 'customerId'));
        }

        public function getPropertyDetails(Request $request)
        {
            $subCompany = SubCompany::find($request->sub_company_id);

            $fetchPlot = DB::table('prebooking_details')
                ->select('plot_id')
                ->where('company_id', $subCompany->id)
                ->distinct()
                ->get();
            $allBookingPlots = array();
            if ($fetchPlot->isEmpty()) {
                $allPlots[] = '';
            } else {
                foreach ($fetchPlot as $plots) {
                    $allPlots[] = $plots->plot_id;
                }
            }

            $allNaturalPlots = array();
            $fetchAllPlot = DB::table('plots')
                ->select('plot_id')
                ->get();
            if ($fetchAllPlot->isEmpty()) {
                $allNaturalPlots[] = '';
            } else {
                foreach ($fetchAllPlot as $nplots) {
                    $allNaturalPlots[] = $nplots->plot_id;
                }
            }


            //echo '<pre>'; print_r($allPlots);
            //echo '<pre>'; print_r($allNaturalPlots);

            $output = array_merge(array_diff($allPlots, $allNaturalPlots), array_diff($allNaturalPlots, $allPlots));

            //print_r($output);
            $test = DB::table('plots')
                ->select('property_id')
                ->whereIn('plot_id', $output)
                ->distinct()
                ->get();
            //$test = Property::whereIn('id', $output)->get();
            //echo '<pre>'; print_r($test);

            $allPropId = array();
            if ($test->isEmpty()) {
                $allPropId = '';
            } else {
                foreach ($test as $allP) {
                    $allPropId[] = $allP->property_id;
                }
            }

            //print_r($allPropId);

            $properties = DB::table('properties')
                ->where('company_id', $subCompany->id)
                ->whereIn('id', $allPropId)
                ->get();
            
            return response()->json($properties);

        }

        public function getPropertyDetailsByCompany(Request $request)
        {
            $subCompany = $request->sub_company_id;

            $properties = DB::table('properties')
                ->where('company_id', $subCompany)
                ->get();
            //echo '<pre>'; print_r($properties);

            $disp_prop = '';
            $disp_prop .= '<option value="">Select Property</option>';
            foreach ($properties as $prop) {
                $disp_prop .= '<option value="' . $prop->id . '">' . $prop->property_name . '</option>';
            }

            return $disp_prop;


        }


        public function getPropertyAndPlotsDetails2(Request $request)
        {
            $preBookId = session('last_prebooking_id');

            $fetchPlotId = DB::table('prebooking_details')
                ->where('id', $preBookId)
                ->first();
            $preBookPlotId = isset($fetchPlotId->plot_id) ? $fetchPlotId->plot_id : '';

            $property = Property::find($request->property_id);

            // Fetch plot_ids with status 'Approved' or 'Pending' from prebooking_details

            $bookedPlotIds = PrebookingDetail::whereIn('status', ['Approved', 'Pending'])
                ->pluck('plot_id')
                ->all();

            // Retrieve only available plots for the given property
            $plots = Plot::where('property_id', $property->id)
                ->whereNotIn('plot_id', $bookedPlotIds)
                ->get();

            if ($preBookPlotId != '') {
                $disp_plot = '';
                foreach ($plots as $p) {
                    if ($p->plot_id == $preBookPlotId) {
                        $choose = 'selected';
                    } else {
                        $choose = '';
                    }

                    $disp_plot .= '<option value="' . $p->plot_id . '"' . $choose . '>' . $p->plot_no . '</option>';
                }
            } else {
                $disp_plot = '';
                foreach ($plots as $p) {
                    $disp_plot .= '<option value="' . $p->plot_id . '">' . $p->plot_no . '</option>';
                }
            }


            $disp = '';
            $disp .= '<p>Block Number: ' . $property->block_no . '</p>';
            $disp .= '<p>Property Name: ' . $property->property_name . '</p>';
            $disp .= '<img src="' . url('/public/storage/uploads/property/' . $property->blueprint_image) . '" alt="Blueprint Image" style="width: 300px; height: 200px;">';

            //return $disp;
            return response()->json(['disp' => $disp, 'disp_plot' => $disp_plot]);

        }

        public function getPropertyAndPlotsDetails(Request $request)
        {
            $property = Property::find($request->property_id);

            // Fetch plot_ids with status 'Approved' or 'Pending' from prebooking_details
            $bookedPlotIds = PrebookingDetail::whereIn('status', ['Approved', 'Pending'])
                ->pluck('plot_id')
                ->all();

            // Retrieve only available plots for the given property
            $plots = Plot::where('property_id', $property->id)
                ->whereNotIn('plot_id', $bookedPlotIds)
                ->get();

            return response()->json(['property' => $property, 'plots' => $plots]);
        }

        public function list(Request $request)
        {
            $searchOr = '';
            $searchOr2 = '';
            $user_id = $request->session()->get('user_id');
            $statusOptions = ['Pending', 'Approved', 'Rejected'];

            //$searchStatus = $request->search_status;
            $searchStatus = isset($_GET['search_status']) ? $_GET['search_status'] : '';

            if ($searchStatus != '') {
                $searchOr = " where  users.status = 1 AND prebooking_details.`status` ='" . $searchStatus . "' ORDER BY prebooking_details.id DESC";
                $searchOr2 = " AND prebooking_details.`status` ='" . $searchStatus . "' ORDER BY prebooking_details.id DESC";
            } else {
                $searchOr = ' ORDER BY prebooking_details.id DESC';
                $searchOr2 = ' ORDER BY prebooking_details.id DESC';
            }

            if ($request->session()->get('role_id') == '8d04c145-586e-11ee-b0ba-505bc2e0fcfe' || $request->session()->get('role_id') == '92d4e506-586b-11ee-b0ba-505bc2e0fcfe' || $request->session()->get('role_id') == 'a0a6ba27-586e-11ee-b0ba-505bc2e0fcfe') {


                $data = \DB::select("SELECT prebooking_details.`id`,prebooking_details.`status`,prebooking_details.`created_at`,customers.`full_name`, customers.`phone_no`, properties.`property_name`, properties.`blueprint_image`, sub_companies.`name`, users.`name` as agent_name FROM `prebooking_details` 
                    INNER JOIN `customers` ON prebooking_details.customer_id = customers.id 
                    INNER JOIN `properties` ON prebooking_details.property_id = properties.id 
                    INNER JOIN `sub_companies` ON prebooking_details.company_id = sub_companies.id 
                    INNER JOIN users ON prebooking_details.agent_id = users.id" . $searchOr);
            } else {

                $data = \DB::select("SELECT prebooking_details.`id`,prebooking_details.`status`,prebooking_details.`created_at`,customers.`full_name`, customers.`phone_no`, properties.`property_name`, properties.`blueprint_image`, sub_companies.`name`, users.`name` as agent_name FROM `prebooking_details` 
                    INNER JOIN `customers` ON prebooking_details.customer_id = customers.id 
                    INNER JOIN `properties` ON prebooking_details.property_id = properties.id 
                    INNER JOIN `sub_companies` ON prebooking_details.company_id = sub_companies.id 
                    INNER JOIN users ON prebooking_details.agent_id = users.id 
                    WHERE users.status = 1 AND prebooking_details.`agent_id` =" . $user_id . $searchOr2);
            }


            //echo '<pre>'; print_r($data);  exit();
            $yes_commision = \DB::table('commission_agent_maps')
                ->where('user_id', auth()->user()->id)
                ->exists();

            $yes_commision = $yes_commision ? 1 : 0;

            $pageHeader = "Prebooking Management List";
            return view('admin.customer.list_customer', compact('data', 'pageHeader', 'statusOptions', 'yes_commision'));
        }

        public function bookingList(Request $request)
        {
            $user_id = $request->session()->get('user_id');

            if ($request->session()->get('role_id') == '8d04c145-586e-11ee-b0ba-505bc2e0fcfe' || $request->session()->get('role_id') == '92d4e506-586b-11ee-b0ba-505bc2e0fcfe' || $request->session()->get('role_id') == 'a0a6ba27-586e-11ee-b0ba-505bc2e0fcfe') {
                $data = DB::table('bookings')
                    ->select(
                        'bookings.*',
                        'customers.full_name',
                        'customers.phone_no',
                        'properties.property_name',
                        'properties.blueprint_image',
                        'sub_companies.name as company_name',
                        'plots.plot_no',
                        'booking_transaction_details.total_amount',
                        'booking_transaction_details.prebooking_discount',
                        'booking_transaction_details.prebooking_agent_discount_percentage',
                        'booking_transaction_details.agent_original_commission',
                        'booking_transaction_details.special_discount',
                        'booking_transaction_details.special_discount_percentage',

                        'booking_transaction_details.booking_amount',
                        'booking_transaction_details.booking_agent_commission',
                        'booking_transaction_details.payment_type',
                        'booking_transaction_details.booking_transaction_id',
                        'booking_transaction_details.installment_duration',
                        'booking_transaction_details.net_booking_amount',
                        'booking_transaction_details.booking_status',
                        'booking_transaction_details.isfullpaid'
                    )
                    ->leftJoin('plots', 'bookings.plot_id', '=', 'plots.plot_id')
                    ->leftJoin('customers', 'bookings.customer_id', '=', 'customers.id')
                    ->leftJoin('properties', 'bookings.property_id', '=', 'properties.id')
                    ->leftJoin('sub_companies', 'bookings.company_id', '=', 'sub_companies.id')
                    ->leftJoin('booking_transaction_details', 'bookings.id', '=', 'booking_transaction_details.booking_id')
                    ->orderBy('bookings.id', 'DESC')
                    ->get();
            } else {
                $data = DB::table('bookings')
                    ->select(
                        'bookings.*',
                        'customers.full_name',
                        'customers.phone_no',
                        'properties.property_name',
                        'properties.blueprint_image',
                        'sub_companies.name as company_name',
                        'plots.plot_no',
                        'booking_transaction_details.total_amount',
                        'booking_transaction_details.prebooking_discount',
                        'booking_transaction_details.prebooking_agent_discount_percentage',
                        'booking_transaction_details.agent_original_commission',
                        'booking_transaction_details.special_discount',
                        'booking_transaction_details.special_discount_percentage',

                        'booking_transaction_details.booking_amount',
                        'booking_transaction_details.booking_agent_commission',
                        'booking_transaction_details.payment_type',
                        'booking_transaction_details.booking_transaction_id',
                        'booking_transaction_details.installment_duration',
                        'booking_transaction_details.net_booking_amount',
                        'booking_transaction_details.booking_status',
                        'booking_transaction_details.isfullpaid'
                    )
                    ->leftJoin('plots', 'bookings.plot_id', '=', 'plots.plot_id')
                    ->leftJoin('customers', 'bookings.customer_id', '=', 'customers.id')
                    ->leftJoin('properties', 'bookings.property_id', '=', 'properties.id')
                    ->leftJoin('sub_companies', 'bookings.company_id', '=', 'sub_companies.id')
                    ->leftJoin('booking_transaction_details', 'bookings.id', '=', 'booking_transaction_details.booking_id')
                    ->where('bookings.agent_id', $user_id)
                    ->orderBy('bookings.id', 'DESC')
                    ->get();
            }
            $pageHeader = "Booking Management List";
            return view('admin.customer.booking_list', compact('data', 'pageHeader'));
        }

        public function viewDetails($id)
        {
            $prebookingId = $id;

            $getAllIds = db::table('prebooking_details')->where('id', $prebookingId)->first();
            $property_id = $getAllIds->property_id;
            $company_id = $getAllIds->company_id;
            $customer_id = $getAllIds->customer_id;
            $agent_id = $getAllIds->agent_id;
            $plot_id = $getAllIds->plot_id;

            $otherPlotDetails = [
                'plot_kh' => $getAllIds->plot_area_kh,
                'plot_input_kh' => $getAllIds->plot_input_kh,
                'plot_ch' => $getAllIds->plot_input_ch,
                'plot_sqft' => $getAllIds->plot_input_sft,
                'plot_width' => $getAllIds->plot_width,
                'plot_length' => $getAllIds->plot_length,
                'plot_type' => $getAllIds->plot_type,
                'agent_commission' => $getAllIds->agent_commission,
                'rate_per_kh' => $getAllIds->rate_per_kh,
                'plot_total_value' => $getAllIds->total_value,
                'discount_amount' => $getAllIds->discount_amount,
                'net_value' => $getAllIds->net_value,
                'locking_amount' => $getAllIds->locking_amount,
                'transaction_id' => $getAllIds->transaction_id,
                'payment_type' => $getAllIds->payment_type,


            ];

            //echo '<pre>'; print_r($otherPlotDetails); 
            //echo $otherPlotDetails['plot_width'];
            //exit();

            $fetchCommissionCategory = DB::table('commission_agent_maps')
                ->where('user_id', $agent_id)
                ->first();
            $commissioncategoryId = isset($fetchCommissionCategory->commission_category_id) ? $fetchCommissionCategory->commission_category_id : '';

            if ($commissioncategoryId != '') {
                $fetchCatPercentage = DB::table('commission_categories')
                    ->where('id', $fetchCommissionCategory->commission_category_id)
                    ->first();
            } else {
                $fetchCatPercentage = '';
            }

            $propertyDetails = DB::table('properties')->where('id', $property_id)->first();
            $companyDetails = DB::table('sub_companies')->where('id', $company_id)->first();

            $customerDetails = DB::table('customers')->where('id', $customer_id)->first();

            $customerRestDetails = DB::table('applicants')->where('prebooking_id', $prebookingId)->get();

            $agentDetails = DB::table('users')->where('id', $agent_id)->first();
            $plotDetails = DB::table('plots')->where('plot_id', $plot_id)->first();

            $pageHeader = "Prebooking View";
            return view('admin.customer.view_prebooking', compact('pageHeader', 'propertyDetails', 'companyDetails', 'customerDetails', 'customerRestDetails', 'agentDetails', 'plotDetails', 'otherPlotDetails', 'fetchCatPercentage'));
        }

        public function bookingviewDetails($id)
        {
            $bookingId = $id;

            $getAllIds = db::table('bookings')->where('id', $bookingId)->first();
            $property_id = $getAllIds->property_id;
            $company_id = $getAllIds->company_id;
            $customer_id = $getAllIds->customer_id;
            $agent_id = $getAllIds->agent_id;
            $plot_id = $getAllIds->plot_id;
            $prebook_id = $getAllIds->prebooking_id;

            $otherPlotDetails = [
                'plot_kh' => $getAllIds->plot_area_kh,
                'plot_input_kh' => $getAllIds->plot_input_kh,
                'plot_ch' => $getAllIds->plot_input_ch,
                'plot_sqft' => $getAllIds->plot_input_sft,
                'plot_width' => $getAllIds->plot_width,
                'plot_length' => $getAllIds->plot_length,
                'plot_type' => $getAllIds->plot_type,
                'agent_commission' => $getAllIds->agent_commission,
                'rate_per_kh' => $getAllIds->rate_per_kh,
                'plot_total_value' => $getAllIds->total_value,
                'discount_amount' => $getAllIds->discount_amount,
                'net_value' => $getAllIds->net_value,
                'locking_amount' => $getAllIds->locking_amount,
                'transaction_id' => $getAllIds->transaction_id,
                'payment_type' => $getAllIds->payment_type,
                'deed_no' => $getAllIds->deed_no,
                'dalil' => $getAllIds->dalil,
                'deed_status' => $getAllIds->deed_status,
                'mutation_status' => $getAllIds->mutation_status,
                'mutation_no' => $getAllIds->mutation_no,
                'mutation_handover' => $getAllIds->mutation_handover,
                'conversion_status' => $getAllIds->conversion_status,
                'certificate_handover' => $getAllIds->certificate_handover,
            ];

            //echo '<pre>'; print_r($otherPlotDetails); 
            //echo $otherPlotDetails['plot_width'];
            //exit();

            $fetchCommissionCategory = DB::table('commission_agent_maps')
                ->where('user_id', $agent_id)
                ->first();

            $commissioncategoryId = isset($fetchCommissionCategory->commission_category_id) ? $fetchCommissionCategory->commission_category_id : '';

            if ($commissioncategoryId != '') {
                $fetchCatPercentage = DB::table('commission_categories')
                    ->where('id', $fetchCommissionCategory->commission_category_id)
                    ->first();
            } else {
                $fetchCatPercentage = '';
            }

            $propertyDetails = DB::table('properties')->where('id', $property_id)->first();
            $companyDetails = DB::table('sub_companies')->where('id', $company_id)->first();

            $customerDetails = DB::table('customers')->where('id', $customer_id)->first();

            $customerRestDetails = DB::table('applicants')->where('prebooking_id', $prebook_id)->get();

            $agentDetails = DB::table('users')->where('id', $agent_id)->first();
            $plotDetails = DB::table('plots')->where('plot_id', $plot_id)->first();
            $additionalData = BookingTransactionDetail::where('booking_id', $bookingId)->first();
            //echo '<pre>'; print_r($customerRestDetails); exit();
            $pageHeader = "Booking View";
            $commissionDetails = SellerAgentCommisionDetail::where('booking_id', $bookingId)->get();
            $installmentTransactions = InstallmentTransactionDetail::where('booking_id', $bookingId)->get();
            $bookingTransactionDetails = BookingTransactionDetail::where('booking_id', $bookingId)->get();
            return view('admin.customer.view_booking', compact('pageHeader', 'propertyDetails', 'companyDetails', 'customerDetails', 'customerRestDetails', 'agentDetails', 'plotDetails', 'otherPlotDetails', 'fetchCatPercentage', 'additionalData', 'installmentTransactions', 'bookingId', 'bookingTransactionDetails', 'commissionDetails'));
        }

        public function prebookingProcess(Request $request)
        {
            $status = $request->stat;
            if ($status == 'Approved') {
                $newStatus = 'On_Going';
            } else {
                $newStatus = $request->stat;
            }

            $pBookingId = $request->pBookingId;


            $result = DB::table('prebooking_details')
                ->where('id', $pBookingId)
                ->first();

            $plot_area_kh = isset($result->plot_area_kh) ? $result->plot_area_kh : '';
            $plot_input_kh = isset($result->plot_input_kh) ? $result->plot_input_kh : '';
            $plot_input_ch = isset($result->plot_input_ch) ? $result->plot_input_ch : '';
            $plot_input_sft = isset($result->plot_input_sft) ? $result->plot_input_sft : '';

            $plot_width = isset($result->plot_width) ? $result->plot_width : '';

            $plot_length = isset($result->plot_length) ? $result->plot_length : '';

            $plot_type = isset($result->plot_type) ? $result->plot_type : '';

            $rate_per_kh = isset($result->rate_per_kh) ? $result->rate_per_kh : '';

            $total_value = isset($result->total_value) ? $result->total_value : '';

            $discount_amount = isset($result->discount_amount) ? $result->discount_amount : '';

            $net_value = isset($result->net_value) ? $result->net_value : '';

            $locking_amount = isset($result->locking_amount) ? $result->locking_amount : '';

            $transaction_id = isset($result->transaction_id) ? $result->transaction_id : '';

            $agent_commission = isset($result->agent_commission) ? $result->agent_commission : '';

            $payment_type = isset($result->payment_type) ? $result->payment_type : '';

            $insertArray = [
                'prebooking_id' => $pBookingId,
                'customer_id' => $result->customer_id,
                'property_id' => $result->property_id,
                'company_id' => $result->company_id,
                'plot_id' => $result->plot_id,
                'agent_id' => $result->agent_id,
                'plot_area_kh' => $plot_area_kh,
                'plot_input_kh' => $plot_input_kh,
                'plot_input_ch' => $plot_input_ch,
                'plot_input_sft' => $plot_input_sft,

                'plot_width' => $plot_width,
                'plot_length' => $plot_length,
                'plot_type' => $plot_type,
                'rate_per_kh' => $rate_per_kh,
                'total_value' => $total_value,
                'discount_amount' => $discount_amount,
                'net_value' => $net_value,
                'locking_amount' => $locking_amount,
                'transaction_id' => $transaction_id,
                'payment_type' => $payment_type,
                'status' => $newStatus,
                'agent_commission' => $agent_commission,
                'created_at' => $result->created_at
            ];

            $check = DB::table('bookings')
                ->where('prebooking_id', $pBookingId)
                ->first();
            if ($check != '') {
                $updatePbookingArray = [
                    'status' => $status
                ];
                //echo '<pre>'; print_r($updatePbookingArray); exit();
                //DB::enableQueryLog();
                $affected1 = DB::table('bookings')
                    ->where('prebooking_id', $pBookingId)
                    ->update($updatePbookingArray);
                //dd(DB::getQueryLog());

            } else {

                DB::table('bookings')->insertGetId($insertArray);
            }

            $updateArray = [
                'status' => $status
            ];
            $affected = DB::table('prebooking_details')
                ->where('id', $pBookingId)
                ->update($updateArray);

            //echo '<pre>'; print_r($insertArray);
            return 1;
        }

        public function bookingProcess(Request $request)
        {
            $status = $request->stat;
            $bookingId = $request->bookingId;

            if ($status == '') {
                return 1; // Handle as needed when status is empty
            } elseif ($status == 'On_Review' || $status == 'On_Going') {
                return 0; // Handle as needed when status is 'Onreview' or 'Ongoing'
            } elseif ($status == 'Rejected') {
                // Update booking status
                $updateArray = [
                    'status' => $status
                ];
                $affected = DB::table('bookings')
                    ->where('id', $bookingId)
                    ->update($updateArray);

                return 1;
            } elseif ($status == 'Booking_Initiate') {
                // Fetch data from booking_transaction_details
                $bookingTransaction = BookingTransactionDetail::where('booking_id', $bookingId)->first();

                // Check if isfullpaid is 0 and installment_duration is greater than 1
                if ($bookingTransaction && $bookingTransaction->isfullpaid == 0 && $bookingTransaction->installment_duration > 1) {
                    // Calculate installment amount
                    $installmentAmount = $bookingTransaction->net_booking_amount / $bookingTransaction->installment_duration;

                    // Insert data into installment_transaction_details for each installment
                    $startDate = now(); // Current date as the start date

                    for ($i = 1; $i <= $bookingTransaction->installment_duration; $i++) {
                        $dueDate = $startDate->copy()->addMonths($i);

                        $installmentTransaction = new InstallmentTransactionDetail([
                            'booking_trans_id' => $bookingTransaction->id,
                            'booking_id' => $bookingId,
                            'installment_amount' => $installmentAmount,
                            'status' => 'unpaid',
                            'agent_status' => 'unpaid',
                            'payment_date' => $dueDate,
                        ]);

                        $installmentTransaction->save();
                    }

                }

                // Calculate and insert data into selleragent_commision_details
                if ($bookingTransaction && $bookingTransaction->isfullpaid == 0) {
                    // Calculate commission amount for the first entry
                    $commissionAmount = $bookingTransaction->booking_amount * ($bookingTransaction->booking_agent_commission / 100);

                    // Insert data for the first entry
                    $sellerAgentCommission = new SellerAgentCommisionDetail([
                        'booking_trans_id' => $bookingTransaction->id,
                        'booking_id' => $bookingId,
                        'commission_amount' => $commissionAmount,
                        'agent_status' => 'unpaid',
                        'payment_agent_date' => now(),
                    ]);

                    $sellerAgentCommission->save();

                    // Calculate and insert data for subsequent entries based on special_discount_percentage
                    $discountedCommission = $bookingTransaction->booking_agent_commission - $bookingTransaction->special_discount_percentage;

                    for ($i = 1; $i <= $bookingTransaction->installment_duration; $i++) {
                        $dueDate = $startDate->copy()->addMonths($i);
                        $commissionAmountTotal = $bookingTransaction->net_booking_amount * ($discountedCommission / 100);
                        $commissionAmount = $commissionAmountTotal / $bookingTransaction->installment_duration;

                        $sellerAgentCommission = new SellerAgentCommisionDetail([
                            'booking_trans_id' => $bookingTransaction->id,
                            'booking_id' => $bookingId,
                            'commission_amount' => $commissionAmount,
                            'agent_status' => 'unpaid',
                            'payment_agent_date' => $dueDate,
                        ]);

                        $sellerAgentCommission->save();
                    }
                } elseif ($bookingTransaction && $bookingTransaction->isfullpaid == 1) {
                    // Insert data for isfullpaid == 1 (only the first entry)
                    $commissionAmount = $bookingTransaction->booking_amount * ($bookingTransaction->booking_agent_commission / 100);

                    $sellerAgentCommission = new SellerAgentCommisionDetail([
                        'booking_trans_id' => $bookingTransaction->id,
                        'booking_id' => $bookingId,
                        'commission_amount' => $commissionAmount,
                        'agent_status' => 'unpaid',
                        // Add other fields as needed
                    ]);

                    $sellerAgentCommission->save();
                }


                // Update booking status
                $updateArray = [
                    'status' => $status
                ];
                $affected = DB::table('bookings')
                    ->where('id', $bookingId)
                    ->update($updateArray);

                return 1;
            } else {

                return 0; // Handle as needed for other statuses
            }
        }

        public function bookingProcess2(Request $request)
        {
            $status = $request->stat;
            $bookingId = $request->bookingId;

            if ($status == '') {
                return 1; // Handle as needed when status is empty
            } elseif ($status == 'On_Review') {

                // Check if booking details are present and booking amount is not null
                $bookingDetailsExist = BookingTransactionDetail::where('booking_id', $bookingId)
                    ->whereNotNull('booking_amount')
                    ->exists();

                if (!$bookingDetailsExist) {
                    return 'Booking details are not present or booking amount is null';
                }

                // Update booking status
                $updateArray = [
                    'status' => $status
                ];
                $affected = DB::table('bookings')
                    ->where('id', $bookingId)
                    ->update($updateArray);

                return 1;
            } else {
                return 0; // Handle as needed for other statuses
            }
        }

        public function didUpdate(Request $request)
        {
            $deed_no = $request->deed;
            $bookin_id = $request->bid;

            // Check if a Dalil file is provided
            if ($request->hasFile('dalil')) {
                // Upload Dalil file
                $filename = time() . "." . $request->file('dalil')->getClientOriginalExtension();
                $path = public_path() . '/storage/uploads/customer';

                if (!File::exists($path)) {
                    File::makeDirectory($path, 0777, true, true);
                }
                $request->file('dalil')->move($path, $filename);
            }

            // Retrieve the current booking from the database
            $booking = Booking::find($bookin_id);
            if (!$booking) {
                // Handle case where no record is found
                dd('Record not found for id: ' . $bookin_id);
            }

            // Determine the status based on other fields
            $status = $booking->status;
            if (
                $request->has('deed_handover_status') && $request->deed_handover_status === 'Complete' &&
                $request->has('mutation_status') && $request->mutation_status === 'Complete' &&
                $request->has('mutation_document_handover_status') && $request->mutation_document_handover_status === 'Complete' &&
                $request->has('conversion_status') && $request->conversion_status === 'Complete' &&
                $request->has('conversion_certificate_handover_status') && $request->conversion_certificate_handover_status === 'Complete'
            ) {
                $status = 'Completed';

                // Find customer_id and property_id from the booking table
                $customer_id = $booking->customer_id;
                $property_id = $booking->property_id;

                // Update land_purchases table if property_id is available
                if ($property_id) {
                    $property = Property::find($property_id);
                    if ($property) {
                        $landPurchaseID = $property->land_purchase_id;

                        // Update the land_purchases table
                        $landPurchase = LandPurchase::find($landPurchaseID);

                        if ($landPurchase) {
                            $plotAreaDecimal = $booking->plot_area_kh * 1.65;
                            $landPurchase->rest_after_sell_area -= $plotAreaDecimal;
                            $landPurchase->save();
                        }
                    }
                }

                // Find customer email and send an email
                $customer = Customer::find($customer_id);
                if ($customer) {
                    $email = $customer->email;
                    Mail::to($email)->send(new CompleteMail($booking->locking_amount));
                }
            }

            // Update the booking attributes
            if (isset($filename)) {
                $booking->dalil = $filename;
            }
            $booking->deed_no = $deed_no;
            $booking->status = $status;
            $booking->deed_status = $request->deed_handover_status;
            $booking->mutation_status = $request->mutation_status;
            $booking->mutation_no = $request->mutation_no;
            $booking->mutation_handover = $request->mutation_document_handover_status;
            $booking->conversion_status = $request->conversion_status;
            $booking->certificate_handover = $request->conversion_certificate_handover_status;
            $booking->updated_at = now();

            // Save the changes
            $booking->save();

            session()->flash('message', 'Dalil and Deed updated successfully.');
            return redirect('/connect/sale-a-property/booking-list');
        }
    */

    // Existing code.

    // public function customerlist(Request $request)
    // {
    //     $pageHeader = "Customer Management List";
    //     $sessionRoleId = session('role_id');
    //     $sessionUserId = session('user_id');
    //     $sessionEventId = session('event_id');
    //     dd($sessionEventId);

    //     if ($sessionRoleId == '8d04c145-586e-11ee-b0ba-505bc2e0fcfe' ||
    //         $sessionRoleId == '92d4e506-586b-11ee-b0ba-505bc2e0fcfe' ||
    //         $sessionRoleId == 'a0a6ba27-586e-11ee-b0ba-505bc2e0fcfe')
    //        {
    //         $data = Customer::select('customers.*', 'users.name as agent_name', 'categories.category_name')
    //             ->join('users', 'customers.agent_id', '=', 'users.id', 'inner')
    //             ->join('categories', 'customers.category_id', '=', 'categories.id', 'inner')
    //             ->get();

    //         return view('admin.customer.list_customer_user', compact('data', 'pageHeader'));
    //     } 

    //     elseif(){

    //     }

    //     else {
            
    //         $data = DB::table('customers')->where('is_delete', 0)->get();

    //             //echo '<pre>'; print_r($data); exit();

    //         return view('admin.customer.list_customer_user_agent', compact('data', 'pageHeader'));
    //     }
    // }


    public function customerlist(Request $request)
    {
        $pageHeader = "Customer Management List";
        $sessionRoleId = session('role_id');
        $sessionUserId = session('user_id');
        $sessionEventId= null;
        if (session()->has('event_id')) {
            $sessionEventId = session('event_id');
            
          }
      

       if ($sessionEventId) {
            $data = Customer::select('customers.*', 'categories.category_name')
                ->join('categories', 'customers.category_id', '=', 'categories.id', 'inner')
                ->where('customers.is_delete', 0)
                ->where('customers.event_id', $sessionEventId)
                ->get();

            return view('admin.customer.list_customer_user_agent', compact('data', 'pageHeader'));
        } else {
                $data = DB::table('customers')->where('is_delete', 0)->get();
                 //echo '<pre>'; print_r($data); exit();

                return view('admin.customer.list_customer_user_agent', compact('data', 'pageHeader'));
        }
    }

    public function addCustomer(Request $request)
    {

      
        // Set the page header
        $pageHeader = "Add Customer";

        // Fetch active categories
        $categories = Category::where('status', 1)->get();

        // Fetch active states
        $states = DB::table('states')->where('status', 1)->get();

        
        // Get event_id from session
        // $sessionEventId = session('event_id');

        // // Validate session event_id
        // if (!$sessionEventId) {
        //     return redirect()->route('customer.list.user')->with('error', 'No event assigned to this user.');
        // }

        $events = Event::where('event_status', 1)
                    ->where('is_delete', 0)
                    ->get();

        // dd($events);

        $data = session()->all();

        return view('admin.customer.add_new_customer', compact('pageHeader', 'categories', 'states', 'events')); // Pass the categories to the view
    }


   public function addCustomerSave(Request $request)
    {
       
        $this->validate($request, [
            'only_name' => 'required',
            'phone_no' => 'required|unique:customers,phone_no',
            'email' => 'required|email|unique:customers,email',
            'address' => 'required',
            'category' => 'required',
            'institute' => 'required',
            'state' => 'required',
        ], [
            'only_name.required' => 'Please enter Name',
            'phone_no.required' => 'Please enter Phone No',
            'email.required' => 'Please enter Proper email',
        ]);

        // Get agent ID (logged-in user)
        $agent_id = session('user_id');

        if (session()->has('event_id')) {
            $sessionEventId = session('event_id');
            
        }else{
            $sessionEventId = $request->event_id;

        }
        // Check if the event is valid
        $events = DB::table('events')
            ->where('event_status', 1)
            ->where('is_delete', 0)
            ->where('event_id', $sessionEventId)
            ->first();

        if (!$events) {
            return redirect()->route('customer.list.user')->with('error', 'Invalid event.');
        }

        $catDetails = DB::table('categories')
            ->where('id', $request->category)
            ->first();

        $catName = $catDetails->category_name;
        $catName0 = substr($catName, 0, 1);

        // Create and fill a new Customer object:
        $cust = new Customer();
        $cust->event_id = $sessionEventId;
        $cust->full_name = $request->only_name;
        $cust->institute = $request->institute;
        $cust->state = $request->state;
        $cust->member = $request->member;
        $cust->phone_no = $request->phone_no;
        $cust->email = $request->email;
        $cust->address = $request->address;
        $cust->category_id = $request->category;
        $cust->accompany = $request->accompany;
        $cust->accompany_name = $request->accompany_name;
        $cust->amount = $request->amount;
        $cust->pay_mode = $request->pay_mode;
        $cust->ref_no = $request->ref_no;
        $cust->status = 1;

        // Generate UUID and QR ID
        $uuid = Uuid::uuid4()->toString();
        $qr_id = substr($uuid, 0, 10);
        $cust->qr_id = $qr_id;

        // Generate and hash password: first 4 letters of name + last 4 digits of phone
        $namePart = substr(preg_replace('/\s+/', '', $request->only_name), 0, 4);
        $phonePart = substr($request->phone_no, -4);
        $generatedPassword = $namePart . $phonePart;
        $hashedPassword = Hash::make($generatedPassword);
        $cust->password = $hashedPassword;

        $cust->created_at = now();
        $cust->save();

        $lastId = $cust->id;
        $reg_id = $events->event_code . $catName0 . $lastId;

        $cust2 = Customer::findOrFail($lastId);
        $cust2->reg_id = $reg_id;
        $cust2->save();

        // Check if user already exists
        $user = User::where('email', $request->email)
            ->orWhere('phone_number', $request->phone_no)
            ->first();

        if ($user) {
            // Update existing user
            $user->name = $request->only_name;
            $user->email = $request->email;
            $user->phone_number = $request->phone_no;
            $user->password = $hashedPassword;
            $user->status = 1;
            $user->save();
        } else {
            // Create new user with unique employeeid
            User::create([
                'name' => $request->only_name,
                'email' => $request->email,
                'phone_number' => $request->phone_no,
                'password' => $hashedPassword,
                'user_type' => 'customer',
                'role_id' => 7,
                'employeeid' => 'EMP' . now()->format('YmdHis') . rand(100, 999),
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Store customer ID in session and redirect
        session()->put('customer_id', $lastId);
        session()->flash('message', 'Customer added successfully.');
        return redirect('/connect/user/customer-list');
    }

    

    public function customeredit($id)
    {
        $customer = Customer::find($id);
        $categories = Category::where('status', 1)->get();
        $states = DB::table('states')->where('status', 1)->get();

        $events = Event::where('event_status', 1)
                    ->where('is_delete', 0)
                    ->get();

        if (!$customer) {
            return redirect()->route('customers.index')->with('error', 'Customer not found.');
        }
        //echo '<pre>'; print_r($customer); exit();

        return view('admin.customer.edit_customer', compact('customer', 'categories', 'states', 'events'));
    }

    public function customerupdate(Request $request, $id)
    {
        $customer = Customer::find($id);
    
        if (!$customer) {
            return redirect()->route('customer.list.user')->with('error', 'Customer not found.');
        }
    
        $request->validate([
            'full_name' => 'required',
            'phone_no' => 'required|numeric|digits:10',
            'email' => 'required|email',
            'address' => 'required',
            'category' => 'required',
            'institute' => 'required',
            'state' => 'required',
        ]);

        $events = DB::table('events')
                    ->where('event_status', 1)
                    ->where('is_delete', 0)
                    ->where('event_id', $request->input('event_id'))
                    ->first();

        $catDetails = DB::table('categories')
                        ->where('id', $request->input('category'))
                        ->first();


        $catName = $catDetails->category_name; 
        $catName0 = substr($catName, 0, 1);

        if($catDetails->id != $request->input('cat_id'))
        {
            $reg_id = $events->event_code.$catName0.$id;
            $cust_reg_id = $reg_id;
        }
        else{
            $cust_reg_id = $request->input('reg_id');
        }
        
        // Update customer data based on the validated input
        $customer->full_name = $request->input('full_name');
        $customer->reg_id = $cust_reg_id;
        $customer->event_id = $request->input('event_id');
        $customer->institute = $request->input('institute'); 
        $customer->state = $request->input('state'); 
        $customer->member = $request->input('member');
        $customer->phone_no = $request->input('phone_no');
        $customer->email = $request->input('email');
        $customer->address = $request->input('address');
        $customer->category_id = $request->input('category');
        $customer->accompany = $request->input('accompany');
        $customer->accompany_name = $request->input('accompany_name');
        $customer->amount = $request->input('amount');
        $customer->pay_mode = $request->input('pay_mode');
        $customer->ref_no = $request->input('ref_no');
    
        $customer->save();
    
        session()->flash('message', 'Customer updated successfully.');
        return redirect()->route('customer.list.user');
    }

    public function deleteCustomer($id)
    {
        $cust = Customer::findOrFail($id);
        $cust->is_delete = 1;
        $cust->save();

        return redirect()->route('customer.list.user')->with('message', 'Customer deleted successfully');
    }
    

    public function changeStatus(Request $request)
    {
        // dd("hi"); 

        $custId = $request->custId;
        $checkStatus = Customer::where('id', $custId)
            ->first();
        if ($checkStatus->status == 1) {
            $updateArray = [
                'status' => 0
            ];
        } else {

            $updateArray = [
                'status' => 1
            ];
        }

        $result = Customer::where('id', $custId)
            ->update($updateArray);
        return 1;

    }

    public function searchCustomer(Request $request)
    {
        $searchTerm = $request->input('query');
        $searchTerm = strtoupper($searchTerm); // Convert to uppercase for comparison


        if (substr($searchTerm, 0, 3) === 'SRL') {

            $searchTerm = substr($searchTerm, 3);
        }

        if ($searchTerm != '') {
            $result = DB::table('customers')
                ->select('id', 'full_name', 'phone_no')
                ->where('status', 1)
                ->where('full_name', 'like', '%' . $searchTerm . '%')
                ->orWhere('phone_no', 'like', '%' . $searchTerm . '%')
                ->orWhere('document_id', 'like', '%' . $searchTerm . '%')
                ->orWhere('id', 'like', '%' . $searchTerm . '%')
                ->get();
        } else {

            $result = DB::table('customers')
                ->select('id', 'full_name', 'phone_no')
                ->where('status', 1)
                ->get();
        }

        $pList = array();
        foreach ($result as $cName) {
            $customerData = [
                'name' => $cName->full_name . ' | Phone: ' . $cName->phone_no,
                'id' => $cName->id,
                'only_name' => $cName->full_name
            ];
            $pList[] = $customerData;
        }

        echo json_encode($pList);
    }

    public function searchProperty(Request $request)
    {
        $searchTerm = $request->input('query');

        $result = DB::table('properties')
            ->select('properties.id', 'properties.property_name', 'properties.block_no', 'properties.blueprint_image', 'properties.status', 'sub_companies.name')
            ->join('sub_companies', 'properties.company_id', '=', 'sub_companies.id', 'left')
            ->where('property_name', 'like', '%' . $searchTerm . '%')
            ->get();

        $pList = array();
        foreach ($result as $pName) {
            $propertyData = [
                'name' => $pName->property_name . ' | Company: ' . $pName->name,
                'id' => $pName->id,

            ];
            $pList[] = $propertyData;
        }

        echo json_encode($pList);
    }


    public function getCustomer(Request $request)
    {
        $cust_id = $request->selectedId;
        //echo $cust_id;
        $fetchProperty = Customer::where('id', $cust_id)
            ->first();

        $showAll = '<input type="hidden" name="customer_id" id="customer_id" value="' . $fetchProperty->id . '">';
        $showAll .= '<div class="col-lg-12">';

        $showAll .= '<div class="form-group" style="margin-top:10px;"><strong>Email</strong>: ' . $fetchProperty->email . '</div>';

        $showAll .= '<div class="form-group" style="margin-top:10px;"><strong>Document:</strong> ' . ucfirst($fetchProperty->document_type) . ' - ' . $fetchProperty->document_id . '</div>';

        $showAll .= '<div class="form-group" style="margin-top:10px;"><strong>Address:</strong> ' . $fetchProperty->address . '</div>';

        $showAll .= '</div>';

        /*
        echo $custDetails = $fetchProperty->id.'~'.$fetchProperty->phone_no.'~'.$fetchProperty->email.'~'.$fetchProperty->document_type.'~'.$fetchProperty->document_id.'~'.$fetchProperty->address;
        */
        echo $showAll;
    }

    public function getProperty(Request $request)
    {
        $prop_id = $request->selectedId;
        //echo $cust_id;
        $fetchProperty = Property::select('properties.id', 'properties.property_name', 'properties.block_no', 'properties.blueprint_image', 'properties.status')
            ->where('properties.id', $prop_id)
            ->first();
        //echo '<pre>'; print_r($fetchProperty); 

        $path = 'http://stageforwork.in/srl/public/storage/uploads/property/';


        $allPlots = Plot::where('property_id', $prop_id)->get();

        $showAll = '<input type="hidden" name="property_id" id="property_id" value="' . $fetchProperty->id . '">';

        $showAll .= '<div class="col-lg-12">';

        $showAll .= '<div class="form-group" style="margin-top:10px;"><strong>Block No</strong>: ' . $fetchProperty->block_no . '</div>';

        $showAll .= '<div class="form-group" style="margin-top:10px;"><strong>Property Image:</strong> <img src="' . $path . '/' . $fetchProperty->blueprint_image . '" width="120" height=100></div>';

        $showAll .= '<div class="form-group" style="margin-top:10px;"><strong>Plots:</strong> ';
        foreach ($allPlots as $plots) {

            $showAll .= '<input type="checkbox" class="form-check-input" name="plots_name[]" value="' . $plots->plot_id . '">&nbsp;' . $plots->plot_no . '&nbsp;&nbsp;';
        }
        $showAll .= '</div>';

        $showAll .= '</div>';

        echo $showAll;

    }

    public function removePlotProperty(Request $request)
    {
        $plotId = $request->plotId;
        $propertyId = $request->propertyId;

        $remove = DB::table('plots')
            ->where('plot_id', $plotId)
            ->where('property_id', $propertyId)
            ->delete();

        return 1;
    }
    public function editDetails($id)
    {
        $details = DB::table('prebooking_details')->where('id', $id)->first();
        $customerDetails = DB::table('customers')->where('id', $details->customer_id)->first();

        // Fetch subcompany_id and property_id from prebooking_details
        $companyId = $details->company_id;
        $propertyId = $details->property_id;

        // Fetch plot_id from prebooking_details
        $prebookingPlotId = $details->plot_id;

        // Fetch plot_no for the fetched plot_id
        $plotNo = Plot::where('plot_id', $prebookingPlotId)->value('plot_no');

        // Filter company names based on subcompany_id
        $companyNames = DB::table('sub_companies')
            ->where('status', 1)
            ->whereNull('deleted_at')
            ->pluck('name', 'id');

        // Filter properties based on property_id
        $properties = Property::where('company_id', $companyId)
            ->where('status', 1)
            ->get();

        // Filter plots based on property_id
        $usedPlotIds = PrebookingDetail::whereIn('status', ['Approved', 'Pending'])
            ->pluck('plot_id')
            ->toArray();

        $plots = Plot::where('property_id', $propertyId)
            ->whereNotIn('plot_id', $usedPlotIds)
            ->where('status', 1)
            ->get();

        // Fetch applicant details based on the prebooking ID
        $applicants = Applicant::where('prebooking_id', $id)->get();

        return view('admin.customer.prebooking_details_edit', [
            'details' => $details,
            'customerDetails' => $customerDetails,
            'companyNames' => $companyNames,
            'properties' => $properties,
            'plots' => $plots,
            'applicants' => $applicants,
            'plotNo' => $plotNo, // Pass the fetched plot_no to the view
        ]);
    }
    public function update_customer(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);

        // Update the customer's information from the form inputs
        $customer->full_name = $request->input('full_name');
        $customer->phone_no = $request->input('phone_no');
        $customer->email = $request->input('email');
        $customer->gurdian_type = $request->input('gurdian_type');
        $customer->document_type = $request->input('document_type');
        $customer->gurdian_name = $request->input('gurdian_name');
        $customer->occupation = $request->input('occupation');
        $customer->by_faith = $request->input('by_faith');
        $customer->nationality = $request->input('nationality');
        $customer->dob = $request->input('dob');
        $customer->address = $request->input('address');

        // Handle document URL upload
        if ($request->hasFile('new_document_url')) {
            $file = $request->file('new_document_url');
            $filename = time() . "." . $request->file('new_document_url')->getClientOriginalExtension();
            $path = public_path('storage/uploads/customer');
            $file->move($path, $filename);

            // Update the customer's document_url
            $customer->document_url = $filename;
        }


        // Save the updated customer details
        $customer->save();

        // Redirect back or wherever appropriate after update
        return redirect()->back()->with('success', 'Customer details updated successfully!');
    }
    public function plot_update(Request $request, $id)
    {
        $prebooking = PrebookingDetail::find($id);

        // Check if plot_id is null
        if ($request->input('plot_id') === null) {
            return redirect()->back()->with('success', 'Plot details updated successfully!');
        }

        $prebooking->company_id = $request->input('company_id');
        $prebooking->property_id = $request->input('property_id');
        $prebooking->plot_id = $request->input('plot_id');

        $prebooking->save();

        // Redirect with a success message
        return redirect()->back()->with('success', 'Plot details updated successfully!');
    }

    public function updateDetails(Request $request, $id)
    {
        $prebookingDetail = PrebookingDetail::find($id);

        // Update each field with the new values from the form
        $prebookingDetail->plot_area_kh = $request->input('plot_area_kh');
        $prebookingDetail->plot_input_kh = $request->input('plot_input_kh');
        $prebookingDetail->plot_input_ch = $request->input('plot_input_ch');
        $prebookingDetail->plot_input_sft = $request->input('plot_input_sft');
        $prebookingDetail->plot_width = $request->input('plot_width');
        $prebookingDetail->plot_length = $request->input('plot_length');
        $prebookingDetail->plot_type = $request->input('plot_type');
        $prebookingDetail->rate_per_kh = $request->input('rate_per_kh');
        $prebookingDetail->total_value = $request->input('total_value');
        $prebookingDetail->discount_amount = $request->input('discount_amount');
        $prebookingDetail->net_value = $request->input('net_value');
        $prebookingDetail->locking_amount = $request->input('locking_amount');
        $prebookingDetail->transaction_id = $request->input('transaction_id');
        $prebookingDetail->cheque_date = $request->input('cheque_date');
        $prebookingDetail->bank_branch_name = $request->input('bank_branch_name');
        $prebookingDetail->payment_type = $request->input('payment_type');
        $prebookingDetail->agent_commission = $request->input('agent_commission');

        // Save the updated details
        $prebookingDetail->save();

        // Redirect or return a response based on your application's logic
        return redirect()->back()->with('success', 'Prebooking details updated successfully!');
    }
    public function updateApplicants(Request $request, $id)
    {
        $prebookingId = $id;

        $existingApplicants = $request->input('applicant_id') ?? [];

        if (!empty($existingApplicants)) {
            foreach ($existingApplicants as $key => $existingApplicantId) {
                $existingApplicant = Applicant::where('prebooking_id', $prebookingId)
                    ->where('id', $existingApplicantId)
                    ->first();

                if ($existingApplicant) {
                    $existingApplicant->applicant_name = $request->input('applicant_name')[$key] ?? null;
                    $existingApplicant->gurdian_type = $request->input('gurdian_type')[$key] ?? null;
                    $existingApplicant->gurdian_name = $request->input('gurdian_name')[$key] ?? null;
                    $existingApplicant->occupation = $request->input('occupation')[$key] ?? null;
                    $existingApplicant->by_faith = $request->input('by_faith')[$key] ?? null;
                    $existingApplicant->nationality = $request->input('nationality')[$key] ?? null;
                    $existingApplicant->nominee_name = $request->input('nominee_name')[$key] ?? null;
                    $existingApplicant->relationship_with_applicant = $request->input('relationship_with_applicant')[$key] ?? null;
                    $existingApplicant->dob = $request->input('dob')[$key] ?? null;

                    // Update other fields similarly

                    $existingApplicant->save();
                }
            }
        }

        $newApplicantNames = $request->input('applicant_name') ?? [];
        $newGuardianTypes = $request->input('gurdian_type') ?? [];
        $newGuardianNames = $request->input('gurdian_name') ?? [];
        $newOccupations = $request->input('occupation') ?? [];
        $newByFaith = $request->input('by_faith') ?? [];
        $newNationalities = $request->input('nationality') ?? [];
        $newNomineeNames = $request->input('nominee_name') ?? [];
        $newRelationshipWithApplicants = $request->input('relationship_with_applicant') ?? [];
        $newDobs = $request->input('dob') ?? [];

        foreach ($newApplicantNames as $key => $newApplicantName) {
            if (!isset($request['applicant_id'][$key])) {
                $newApplicant = new Applicant();
                $newApplicant->prebooking_id = $prebookingId;
                $newApplicant->applicant_name = $newApplicantName;
                $newApplicant->gurdian_type = $newGuardianTypes[$key] ?? null;
                $newApplicant->gurdian_name = $newGuardianNames[$key] ?? null;
                $newApplicant->occupation = $newOccupations[$key] ?? null;
                $newApplicant->by_faith = $newByFaith[$key] ?? null;
                $newApplicant->nationality = $newNationalities[$key] ?? null;
                $newApplicant->nominee_name = $newNomineeNames[$key] ?? null;
                $newApplicant->relationship_with_applicant = $newRelationshipWithApplicants[$key] ?? null;
                $newApplicant->dob = $newDobs[$key] ?? null;
                // Set other fields for the new applicants similarly
                $newApplicant->save();
            }
        }

        return redirect()->back()->with('success', 'Applicants updated successfully');
    }


    public function editBookingDetails($id)
    {

        $bookingId = $id;

        $getAllIds = db::table('bookings')->where('id', $bookingId)->first();
        $property_id = $getAllIds->property_id;
        $company_id = $getAllIds->company_id;
        $customer_id = $getAllIds->customer_id;
        $agent_id = $getAllIds->agent_id;
        $plot_id = $getAllIds->plot_id;
        $prebook_id = $getAllIds->prebooking_id;

        $otherPlotDetails = [
            'plot_kh' => $getAllIds->plot_area_kh,
            'plot_input_kh' => $getAllIds->plot_input_kh,
            'plot_ch' => $getAllIds->plot_input_ch,
            'plot_sqft' => $getAllIds->plot_input_sft,
            'plot_width' => $getAllIds->plot_width,
            'plot_length' => $getAllIds->plot_length,
            'plot_type' => $getAllIds->plot_type,
            'agent_commission' => $getAllIds->agent_commission,
            'rate_per_kh' => $getAllIds->rate_per_kh,
            'plot_total_value' => $getAllIds->total_value,
            'discount_amount' => $getAllIds->discount_amount,
            'net_value' => $getAllIds->net_value,
            'locking_amount' => $getAllIds->locking_amount,
            'transaction_id' => $getAllIds->transaction_id,
            'payment_type' => $getAllIds->payment_type,
            'status' => $getAllIds->status,
            'dalil' => $getAllIds->dalil,
            'deed_no' => $getAllIds->deed_no,
            'deed_status' => $getAllIds->deed_status,
            'mutation_status' => $getAllIds->mutation_status,
            'mutation_no' => $getAllIds->mutation_no,
            'mutation_handover' => $getAllIds->mutation_handover,
            'conversion_status' => $getAllIds->conversion_status,
            'certificate_handover' => $getAllIds->certificate_handover,

        ];


        //echo '<pre>'; print_r($otherPlotDetails); 
        //echo $otherPlotDetails['plot_width'];
        //exit();

        $fetchCommissionCategory = DB::table('commission_agent_maps')
            ->where('user_id', $agent_id)
            ->first();

        $commissioncategoryId = isset($fetchCommissionCategory->commission_category_id) ? $fetchCommissionCategory->commission_category_id : '';

        if ($commissioncategoryId != '') {
            $fetchCatPercentage = DB::table('commission_categories')
                ->where('id', $fetchCommissionCategory->commission_category_id)
                ->first();
        } else {
            $fetchCatPercentage = '';
        }

        $propertyDetails = DB::table('properties')->where('id', $property_id)->first();
        $companyDetails = DB::table('sub_companies')->where('id', $company_id)->first();

        $customerDetails = DB::table('customers')->where('id', $customer_id)->first();

        $customerRestDetails = DB::table('applicants')->where('prebooking_id', $prebook_id)->get();

        $agentDetails = DB::table('users')->where('id', $agent_id)->first();
        $plotDetails = DB::table('plots')->where('plot_id', $plot_id)->first();

        $pageHeader = "Booking View";
        $commissionDetails = SellerAgentCommisionDetail::where('booking_id', $bookingId)->get();
        $installmentTransactions = InstallmentTransactionDetail::where('booking_id', $bookingId)->get();
        $bookingTransactionDetails = BookingTransactionDetail::where('booking_id', $bookingId)->get();
        $additionalData = BookingTransactionDetail::where('booking_id', $bookingId)->first();

        return view('admin.customer.view_booking2', compact('pageHeader', 'propertyDetails', 'companyDetails', 'customerDetails', 'customerRestDetails', 'agentDetails', 'plotDetails', 'otherPlotDetails', 'fetchCatPercentage', 'installmentTransactions', 'bookingId', 'bookingTransactionDetails', 'commissionDetails', 'additionalData'));

        //---------------Niladri Work ------------
        /*
        $details = DB::table('bookings')->where('id', $id)->first();
        $customerDetails = DB::table('customers')->where('id', $details->customer_id)->first();

        // Fetch subcompany_id and property_id from prebooking_details
        $companyId = $details->company_id;
        $propertyId = $details->property_id;
        $prebookingId = $details->prebooking_id;
        // Filter company names based on subcompany_id
        $companyNames = DB::table('sub_companies')
            
            ->where('status', 1)
            ->whereNull('deleted_at')
            ->pluck('name', 'id');

        // Filter properties based on property_id
        $properties = Property::where('company_id', $companyId)
            ->where('status', 1)
            ->get();

        // Filter plots based on property_id
        $plots = Plot::where('property_id', $propertyId)
            ->where('status', 1)
            ->get();

        // Fetch applicant details based on the prebooking ID
        $applicants = Applicant::where('prebooking_id', $prebookingId)->get();

        return view('admin.customer.booking_details_edit', [
            'details' => $details,
            'customerDetails' => $customerDetails,
            'companyNames' => $companyNames,
            'properties' => $properties,
            'plots' => $plots,
            'applicants' => $applicants, // Pass the fetched applicant data to the view
        ]);
        */
    }


    public function store_booking_transaction(Request $request, $bookingId)
    {
        // Validate the form data
        $request->validate([
            'amount' => 'required|numeric',
            'emi_options' => 'required',
            'payment_type' => 'required',
        ]);

        // Retrieve the booking details
        $booking = Booking::findOrFail($bookingId);

        // Set the default value for isfullpaid
        $isFullPaid = $request->input('emi_options') === 'no_emi' ? 1 : 0;

        // Calculate the percentage of the discount amount to the total value
        $prebookingAgentDiscountPercentage = ($booking->discount_amount / $booking->total_value) * 100;
        $netBookingAmount = $booking->total_value - ($booking->discount_amount + $booking->locking_amount + $request->input('amount'));

        $bookingTransaction = new BookingTransactionDetail([
            'booking_id' => $bookingId,
            'total_amount' => $booking->total_value,
            'prebooking_discount' => $booking->discount_amount,
            'prebooking_agent_discount_percentage' => $prebookingAgentDiscountPercentage,
            'agent_original_commission' => $booking->agent_commission,
            'booking_agent_commission' => $booking->agent_commission - $prebookingAgentDiscountPercentage,
            'locking_amount' => $booking->locking_amount,
            'booking_amount' => $request->input('amount'),
            'net_booking_amount' => $netBookingAmount,
            'installment_duration' => $request->input('emi_options'),
            'payment_type' => $request->input('payment_type'),
            'booking_transaction_id' => $request->input('transaction_id'),
            'cheque_date' => $request->input('cheque_date'),
            'bank_branch_name' => $request->input('bank_branch_name'),
            'isfullpaid' => $isFullPaid,
        ]);


        $bookingTransaction->save();
        return redirect('/connect/sale-a-property/booking-list');
    }

    public function updateSpecialDiscount(Request $request, $bookingId)
    {
        // Validate the form data
        $request->validate([
            'specialDiscount' => 'required|numeric',
        ]);

        $bookingTransactionDetails = BookingTransactionDetail::where('booking_id', $bookingId)->firstOrFail();
        $specialDiscountPercentage = ($request->input('specialDiscount') / $bookingTransactionDetails->net_booking_amount) * 100;
        // Update the special discount
        $bookingTransactionDetails->special_discount = $request->input('specialDiscount');
        $bookingTransactionDetails->special_discount_percentage = $specialDiscountPercentage;
        $bookingTransactionDetails->net_booking_amount = $bookingTransactionDetails->net_booking_amount - $request->input('specialDiscount');
        $bookingTransactionDetails->save();

        return redirect()->back()->with('success', 'Special discount updated successfully');
    }

    public function updateInstallment(Request $request, $id)
    {
        // Validate the form data
        $request->validate([
            'payment_type' => 'required',
        ]);

        // Update the installment details
        $installment = InstallmentTransactionDetail::findOrFail($id);
        $installment->payment_type = $request->input('payment_type');
        $installment->bank_branch_name = $request->input('bank_branch_name');
        $installment->cheque_date = $request->input('cheque_date');
        $installment->installment_transaction_id = $request->input('transaction_id');
        $installment->status = 'paid';
        $installment->remark = $request->input('remarks');
        $installment->payment_update_date = $request->input('payment_date');
        $installment->save();

        // Check if all installments are paid for the booking_id
        $bookingId = $installment->booking_id;
        $allInstallmentsPaid = InstallmentTransactionDetail::where('booking_id', $bookingId)
            ->where('status', '!=', 'paid')
            ->exists();
        //    dd($allInstallmentsPaid);

        if (!$allInstallmentsPaid) {
            $booking = Booking::where('id', $bookingId)->first();
            $customerId = $booking->customer_id;
            $customer = Customer::find($customerId);

            if ($customer) {
                $email = $customer->email;
                Mail::to($email)->send(new EmiCompletionMail($bookingId));
            }
        }

        return redirect()->back()->with('success', 'Payment details updated successfully');
    }

    public function updateCommission(Request $request, $id)
    {
        // Validate the form data
        $request->validate([
            'payment_type' => 'required',
        ]);

        // Update the installment details
        $commission = SellerAgentCommisionDetail::findOrFail($id);
        $commission->payment_type = $request->input('payment_type');
        $commission->seller_cheque_date = $request->input('cheque_date');
        $commission->seller_bank_branch_name = $request->input('bank_branch_name');
        $commission->commission_transaction_id = $request->input('transaction_id');
        $commission->agent_status = 'paid';
        $commission->remark = $request->input('remarks');
        $commission->payment_agent_update_date = $request->input('payment_date');
        $commission->save();

        return redirect()->back()->with('success', 'Payment details updated successfully');
    }

    public function updateInstallmentDuration(Request $request, $bookingId)
    {
        $request->validate([
            'installment_duration' => 'required',
            'booking_amount' => 'required|numeric',
        ]);

        // Update the corresponding booking transaction details
        $bookingTransactionDetail = BookingTransactionDetail::where('booking_id', $bookingId)->first();
        $newNetAmmount = $bookingTransactionDetail->net_booking_amount + $bookingTransactionDetail->booking_amount - $request->input('booking_amount');
        if ($bookingTransactionDetail) {
            $bookingTransactionDetail->installment_duration = $request->input('installment_duration');
            $bookingTransactionDetail->booking_amount = $request->input('booking_amount');
            $bookingTransactionDetail->payment_type = $request->input('payment_type');
            $bookingTransactionDetail->cheque_date = $request->input('cheque_date');
            $bookingTransactionDetail->bank_branch_name = $request->input('bank_branch_name');
            $bookingTransactionDetail->booking_transaction_id = $request->input('transaction_id');
            $bookingTransactionDetail->net_booking_amount = $newNetAmmount;
            $bookingTransactionDetail->isfullpaid = $request->input('installment_duration') === 'no_emi' ? 1 : 0;

            $bookingTransactionDetail->save();
        }

        return redirect()->back()->with('success', 'Installment duration and total amount updated successfully.');
    }

    public function fetchCustomer(Request $request)
    {
        $custId = $request->input('customerId');
        $fetchByid = Customer::findOrFail($custId);

        $name = str_replace(" ", "_", $fetchByid->full_name);

        return response()->json(['qr' => $fetchByid->qr_code, 'name' => $name]);
    }
}
