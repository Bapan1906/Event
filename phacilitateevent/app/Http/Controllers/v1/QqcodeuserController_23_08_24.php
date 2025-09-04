<?php

namespace App\Http\Controllers\v1;
use App\Http\Controllers\Controller;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use DB;
//use App\Terms;

class QqcodeuserController extends Controller
{
    
    public function index(Request $request)
    {   
       
			$datamerge=array();
             $relationtype=array();
			 $message = '';
             #Email validation 
             
                    $validator= Validator::make($request->all(), [                        
                        
                        'storeId' => 'required',  
                        'guestphone' =>'required'

                    ]);
                    if ($validator->fails()) {
                        
                        $errors = $validator->errors();
                        foreach ($errors->all() as $message) {
							$message = "can't be blank....";
                           // return response()->json(['status'=>0,'message'=>$message,'guestInfo'=>null]);
						   return response()->view('html_response', compact('message','datamerge'), 200)->header('Content-Type', 'text/html');

                        }
                    }
					$storeId=$request->get('storeId');
                    $guestphone=$request->get('guestphone');
					$user_role = DB::table('roles')->select('id','title','is_admin')->where('id',$storeId)->first();
                                                         
						if(!is_null($user_role)){       
                                

                                #fetch guestphone for the particular user
                                $customers = DB::table('customers')->select('id','event_id','category_id','full_name','phone_no','email','status')->where('qr_id',$guestphone)->first();
                                //echo '<pre>'; print_r($customers); exit();  
								$category_id = $customers->category_id;
								
								$categories = DB::table('categories')->select('category_name')->where('id',$category_id)->first();	
								$category_name = $categories->category_name;
                                //print_r($customers);
                               // exit();
                                if(!is_null($customers)){
                                    if($customers->status==1){
										$customer_id = $customers->id;
										$event_id    = $customers->event_id;
										$datamerge=array(
														
														"fullName"=> $customers->full_name,
														"email"=> $customers->email,
														"phoneNo"=> $customers->phone_no,
														"category_name"=> $category_name
														
													);
													$fullName = $customers->full_name;
													$email    = $customers->email;
													$category_name = $category_name;
									 $activeCustomers = DB::table('customer_verify')->where('customer_id', $customer_id)->where('role_id', $storeId)->where('event_id', $event_id)->get(); // Fetch Customers with 'active' status

									if(count($activeCustomers)==0){

											$data=DB::table('customer_verify')->insert([
																				'customer_id' => $customer_id,
																				'role_id' => $storeId,
																				'created_at' => date('Y-m-d H:i:s')
																				
																			]);
											if(!is_null($data)) {
												$message = "QR code verified Sucessfully.";
												 //return response()->json(['status'=>1,'message'=>'Insertion Successfull']);
												  return response()->view('html_response', compact('message','fullName','email','category_name'), 200)->header('Content-Type', 'text/html');
											}
											else
											{
												$message = "QR code verified but something went wrong please contact administrator.";
												 return response()->view('html_response', compact('message','datamerge'), 200)->header('Content-Type', 'text/html');
											}
									}else{
										    //return response()->json(['status'=>1,'message'=>'Already Inserted']);
											$message = "Customer already verified by this store.";
											 return response()->view('html_response', compact('message','datamerge'), 200)->header('Content-Type', 'text/html');
									} 
									
                      
									//return response()->json(['status'=>1,'message'=>'success','guestInfo'=>null]);
									$message = 'Sucessfully Done!';
                                        // return response()->json(['status'=>0,'message'=>'Guest record has been deleted, if you have any questions, please contact your administrator!','guestInfo'=>null]);
										  return response()->view('html_response', compact('message','datamerge'), 200)->header('Content-Type', 'text/html');
									 }else{
										 $message = 'Guest record has been deleted, if you have any questions, please contact your administrator!';
                                        // return response()->json(['status'=>0,'message'=>'Guest record has been deleted, if you have any questions, please contact your administrator!','guestInfo'=>null]);
										  return response()->view('html_response', compact('message','datamerge'), 200)->header('Content-Type', 'text/html');
                                    }
                                }else{
									 $message = 'QR code not verified. Please check the guest details.';
                                   // return response()->json(['status'=>0,'message'=>'Please check the guest details','guestInfo'=>null]);
									  return response()->view('html_response', compact('message','datamerge'), 200)->header('Content-Type', 'text/html');
                                }
						}
						else{
								 $message = 'Administrator Login not verified. Please check the guest details.';
									// return response()->json(['status'=>0,'message'=>'Please check the guest details','guestInfo'=>null]);
								  return response()->view('html_response', compact('message','datamerge'), 200)->header('Content-Type', 'text/html');
                                }
                      
                   
    }
        

    }

    
    

