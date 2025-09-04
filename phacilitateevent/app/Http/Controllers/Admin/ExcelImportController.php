<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use DateTime;
use App\Models\SubCompany;
use App\Models\User;
use App\Models\UserDetail;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Models\Customer;
use App\Models\CommissionAgentMap;
use App\Models\CommissionCategory;
use App\Models\LandPurchase;
use App\Models\LandWarisDetail;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Plot;
use App\Models\PrebookingDetail;
use App\Models\BookingTransactionDetail;
use App\Models\Booking;
use App\Models\InstallmentTransactionDetail;
use App\Models\SellerAgentCommisionDetail;
use App\Models\Applicant;
use App\Models\Invoice;
use Ramsey\Uuid\Uuid;


class ExcelImportController extends Controller
{
    public function index()
    {
        $pageHeader = "Excel";
        return view('admin.excel.import', compact('pageHeader'));
    }

    public function step3(Request $request)
    {
        try 
        {
            $request->validate([
                'excel_file' => 'required|mimes:xls,xlsx|max:2048',
            ]);

            $file = $request->file('excel_file');
            $reader = new Xlsx();
            $spreadsheet = $reader->load($file);
            $worksheet = $spreadsheet->getActiveSheet();

            $data = $worksheet->toArray();

            array_shift($data); // Remove header row
            $importedEntries = 0;
            $skippedEntries = 0;
            $skippedEmails = [];
            $importedData = [];
            $logs = [];

            foreach ($data as $row) 
            {
                //$regID = uniqid(); // Assuming all entries have 1 as user_id

                if (Customer::where('email', $row[7])->exists()) {
                    $skippedEntries++;
                    $skippedEmails[] = $row[7];
                    $logs[] = "Skipped entry: Customer with email {$row[7]} already exists.";
                    continue;
                }
                if (Customer::where('phone_no', $row[6])->exists()) {
                    $skippedEntries++;
                    $skippedEmails[] = $row[6];
                    $logs[] = "Skipped entry: Customer with phone number {$row[6]} already exists.";
                    continue;
                }

                // Find category ID from the category name
                $category = DB::table('categories')->where('category_name', $row[9])->first();
                if (!$category) {
                    $skippedEntries++;
                    $logs[] = "Skipped entry: Category {$row[9]} not found.";
                    continue;
                }

                $states = DB::table('states')
                                ->where('status', 1)
                                ->where('state_name', $row[4])
                                ->first();
                if(!$states){
                    $skippedEntries++;
                    $logs[] = "Skipped entry: State {$row[4]} not found.";
                    continue;   
                }

                $events = DB::table('events')
                                ->where('event_name', $row[1])
                                ->where('event_status', 1)
                                ->first();
                if(!$events)
                {
                    $skippedEntries++;
                    $logs[] = "Skipped entry: Event {$row[1]} not found.";
                    continue;      
                }

                if (session()->has('event_id')) {
                    $eventId = session('event_id');

                    if($events->event_id != $eventId){
                        
                        $skippedEntries++;
                        $logs[] = "Skipped entry: Not allowed to add Customer to this Event '{$row[1]}' .";
                        continue;
                    }
                }

                
                // Generate a unique 10-digit ID for qr_id using UUID
                $uuid = Uuid::uuid4()->toString();
                //$qr_id = substr(preg_replace('/\D/', '', $uuid), 0, 10);
                $qr_id = substr($uuid, 0, 10);


                // dd('hiii');
                if($row[13] == 'bank transfer')
                {
                    $row[13] = str_replace(' ', '_', $row[13]);
                }
                else{
                    $row[13] = $row[13];
                }

                $catName = $category->category_name;
                $catName0 = substr($catName, 0, 1);

                $cust = Customer::create([
                    //'reg_id' => $regID,
                    'event_id' => $events->event_id,
                    'full_name' => $row[2],
                    'institute' => $row[3],
                    'state' => $states->id,
                    'member' => $row[5],
                    'phone_no' => $row[6],
                    'email' => $row[7],
                    'address' => $row[8],
                    'category_id' => $category->id,
                    'accompany' => $row[10],
                    'accompany_name' => $row[11],
                    'amount' => $row[12],
                    'pay_mode' => $row[13],
                    'ref_no' => $row[14],
                    'qr_id' => $qr_id,
                    'status' => 1,
                ]);

                
                /*
                echo $row[2];

                echo $row[3];
                echo $row[4];
                echo $row[5];
                echo $row[6];
                echo $row[7];
                echo $row[8];

                exit();
                */

                // Generate and hash password: first 4 letters of name + last 4 digits of phone
                $namePart = substr(preg_replace('/\s+/', '', $row[2]), 0, 4);
                $phonePart = substr($row[6], -4);
                $generatedPassword = $namePart . $phonePart;
                $hashedPassword = Hash::make($generatedPassword);
                
                
                
                
                $lastId = $cust->id;
                
                
                $reg_id = $events->event_code.$catName0.$lastId;
                
                $cust2 = Customer::findOrFail($lastId);
                $cust2->password = $hashedPassword;
                $cust2->reg_id = $reg_id;
                $cust2->save();

                // Check if user already exists
                $user = User::where('email', $row[7])
                ->orWhere('phone_number', $row[6])
                ->first();

                if ($user) {
                    // Update existing user
                    $user->name = $row[2];
                    $user->email = $row[7];
                    $user->phone_number = $row[6];
                    $user->password = $hashedPassword;
                    $user->status = 1;
                    $user->save();
                } else {
                    // Create new user with unique employeeid
                    User::create([
                        'name' => $row[2],
                        'email' => $row[7],
                        'phone_number' => $row[6],
                        'password' => $hashedPassword,
                        'user_type' => 'customer',
                        'event_id' => $events->event_id,
                        'role_id' => 3,
                        'employeeid' => 'EMP' . now()->format('YmdHis') . rand(100, 999),
                        'status' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                $importedEntries++;
                
                $importedData[] = [
                    'full_name' => $row[2],
                    'phone_no' => $row[6],
                    'customer_email' => $row[7],
                    'address' => $row[8],
                    'category' => $row[9],
                    'qr_id' => $qr_id,
                ];


                $logs[] = "Imported entry: Customer with email {$row[3]} added successfully.";
            }

            

            $logFileName = 'customer_log_' . now()->format('YmdHis') . '.txt';
            $logFilePath = storage_path("logs/{$logFileName}");
            $logContent = "Import Summary:\nImported Customers: {$importedEntries}\nSkipped Customers: {$skippedEntries}\n\n";

            foreach ($importedData as $entry) {
                $logContent .= "Imported Customer: Name: {$entry['full_name']}, Email: {$entry['customer_email']}, Phone: {$entry['phone_no']}, Category: {$entry['category']}, QR ID: {$entry['qr_id']}\n";
            }

            foreach ($skippedEmails as $email) {
                $logContent .= "Skipped Customer: Customer with email {$email} already exists.\n";
            }

            file_put_contents($logFilePath, $logContent);

            return view('admin.excel.step3_result', compact('importedEntries', 'skippedEntries', 'skippedEmails', 'importedData', 'logs'));
        } 
        catch (ValidationException $e) 
        {
            dd($e->validator->errors());
        } catch (\Exception $e) 
        {
            $errorMessage = 'An error occurred while importing customers. Please try again.';
            Log::error("Error importing customers: {$e->getMessage()}");
            Log::error($e);
            dd($e);
            return redirect()->back()->with('error', $errorMessage);
        }
    }

}
