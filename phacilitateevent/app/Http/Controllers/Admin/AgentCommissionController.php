<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\CategoryAgentMap;
use App\Models\Category;
use App\Models\UserDetail;
use App\Models\User;
use Illuminate\Support\Facades\File;

class AgentCommissionController extends Controller
{
    public function index()
    {
       //echo 'AAAAAAAAAAAA';
       //$page = DB::table('users')->get();
        $page = User::where('id','!=', 1)->get();
       $pageHeader = "Commission Agent MANAGEMENT";
        return view('admin.commission.add_commission', compact('page', 'pageHeader'));
    }

    public function add(Request $request)
    {
        $this->validate($request,
            [
                'user_list' => 'required',
                'category_name'=> 'required|unique:categories,category_name', 
                
            ],
            [
                'user_list.required'   => 'Please select users',
                'category_name.required'=> 'Category name is required',
                
            ]);

        $users_select = ltrim($request->user_list);
        $boomUserList = explode(',', $users_select);

        $boomList = array();

        foreach($boomUserList as $boom => $boomValue)
        {
            $boomList[] = ltrim($boomValue);
        }
        
        //DB::enableQueryLog();    
        $fetch = User::select('id')
                    ->whereIn('name', $boomList)
                    ->get();
            
        //DD(DB::getQueryLog());    
        
        
        //echo '<pre>'; print_r($boomUserList); print_r($boomList);  print_r($fetch); exit(); 

        //echo '<pre>'; print_r($fetch); exit();

       
        foreach($fetch as $fList){

            $newList[] = $fList->id;
        }

        //print_r($newList); exit();

        if(!empty($newList)) //----------- Checking User 
        {
            foreach($newList as $key => $value)
            {
                $chk = DB::table('category_agent_maps')
                        ->where('user_id', $value)
                        ->get();
                if($chk->isEmpty())
                {
                    $search = 0;
                }
                else
                {
                    $search = 1;
                }
            }   
        }

        if($search == 0)
        {
        
            $comm = new Category();

            $comm->category_name = $request->category_name;
            $comm->status = $request->status;
            $comm->created_at = date("Y-m-d H:i:s");

            $comm->save();
            $lastId = $comm->id;


            foreach($newList as $key => $value)
            {
                $map = new CategoryAgentMap();

                $map->commission_category_id = $lastId;
                $map->user_id = $value;
                $map->created_at = date("Y-m-d H:i:s");

                $map->save();
            }

            session()->flash('message', 'Agent Commission added successfully.');
            return redirect('connect/agent-category/list');
        }
        else{

            session()->flash('message', 'Agent Commission already assigned.');
            return redirect('connect/agent-category/list');   
        }
    }

    public function list(Request $request)
    {
        //$currenturl = url()->full();
        $urlPart = request()->segment(2);

        //$allSession = session()->all(); 

        //echo '<pre>'; print_r($allSession); exit();

        
        /*
        $data = DB::table('commission_category')
                    ->select('commission_category.id', 'commission_category.category_name','commission_category.status', 'commision_agent_mapping.id as cid')
                    ->join('commision_agent_mapping', 'commission_category.id', '=', 'commision_agent_mapping.commission_category_id', 'left')
                    //->where('commission_category.status', '!=', 0)
                    ->groupBy('commission_category.category_name')
                    ->get();
        */
        
        $data = Category::select('categories.id', 'categories.category_name','categories.status', 'category_agent_maps.id as cid')
                    
                    ->join('category_agent_maps', 'categories.id', '=', 'category_agent_maps.commission_category_id', 'left')
                    ->groupBy('categories.category_name')
                    ->get();
        //echo '<pre>'; print_r($data); exit();

        $pageHeader = "Commission Agent MANAGEMENT List";
        return view('admin.commission.list_commission', compact('data', 'pageHeader', 'urlPart'));
    }

    public function delete($id)
    {
        if($id!=''){

            $deleteArray = [
                'status' => 0
            ];

            $data = Category::where('id', $id)
                        ->update($deleteArray);
            session()->flash('message', 'Commission agent successfully Deleted.');
            return redirect('connect/agent-category/list');
        }
    }

    public function edit($id)
    {
        $pageHeader = "Commission Agent Edit MANAGEMENT";
        $editUser = array();

        $fetchUserById = CategoryAgentMap::select('user_id')
                                ->where('commission_category_id', $id)
                                ->get();
        
        foreach($fetchUserById as $allIds)
        {
            $editUser[] = $allIds->user_id;
        }

        $compactOldUser = implode(',', $editUser);

        //echo '<pre>'; print_r($editUser); exit();
        
        if($id)
        {
            $fetchUser = User::whereIn('id', $editUser)
                                ->get();

            $fetchCategory = Category::where('id', $id)
                                ->first();
            
            //echo '<pre>'; print_r($fetchUser);  exit();

            return view('admin.commission.edit_commission', compact('fetchUser', 'fetchCategory', 'pageHeader', 'compactOldUser'));
        }
    }

    public function update(Request $request)
    {
        $this->validate($request, [
            'category_name' => 'required',
           
        ], [
            'category_name.required' => 'Category name is required',
           
        ]);
    
        $users_select = ltrim($request->user_list);
        $catId = $request->category_id;
    
        $userExplode = explode(', ', ltrim($request->user_list));
    
        $check = User::whereIn('name', $userExplode)->get();
    
        $chkUser = $check->pluck('id')->toArray();
    
        $checkResult = CategoryAgentMap::whereIn('user_id', $chkUser)->get();
    
        if (!$checkResult->isEmpty()) {
            session()->flash('message', 'Agent user already present in another category');
            return redirect('connect/agent-category/edit/' . $catId);
        }
    
        $tst = $request->oldUser;
    
        if (!empty($users_select)) {
            $oldExplode = explode(',', $tst);
            $boomList2 = array_map('trim', $oldExplode);
    
            $boomUserList = explode(',', $users_select);
            $boomList = array_map('trim', $boomUserList);
    
            $fetch = User::select('id')->whereIn('name', $boomList)->get();
            $newList = $fetch->pluck('id')->toArray();
    
            $userMergeArray = array_merge($newList, $boomList2);
    
            $fetchCommission = CategoryAgentMap::where('id', $catId)->first();
            $update_array = [
                'category_name' => $request->category_name,
                'status' => $request->status,
            ];
    
            $result = Category::where('id', $catId)->update($update_array);
    
            $data = CategoryAgentMap::where('commission_category_id', $catId)->delete();
    
            foreach ($userMergeArray as $value) {
                if (!empty($value)) {
                    $map = new CategoryAgentMap();
                    $map->commission_category_id = $catId;
                    $map->user_id = $value;
                    $map->created_at = now(); // Use the current timestamp
    
                    $map->save();
                }
            }
        } else {
            session()->flash('message', 'Agent Name can not be Blank');
            return redirect('connect/agent-category/edit/' . $catId);
        }
    
        session()->flash('message', 'Agent Commission updated successfully');
        return redirect('connect/agent-category/list');
    }
    

    public function changeStatus(Request $request)
    {
        // dd("hi");
        $catId = $request->catId;
        $checkStatus = Category::where('id', $catId)
                            ->first();
        if($checkStatus->status == 1)
        {
            $updateArray = [
                'status' => 0
            ];
        }
        else{

            $updateArray = [
                'status' => 1
            ];   
        }

        $result = Category::where('id', $catId)
                        ->update($updateArray);
        return 1;
                        
        //session()->flash('message', 'Agent Commission update successfully');
        //return redirect('connect/agent-category/list');
    }

    public function userListById(Request $request)
    {
        $showTbl = '';
        $mappingId = $request->mappingId;

        $userArray = array();
        $selectUserId = CategoryAgentMap::select('user_id')
                        ->where('commission_category_id', $mappingId)
                        ->get();
        foreach($selectUserId as $ids){
            $userArray[] = $ids->user_id;

        }
        //echo '<pre>'; print_r($userArray);
        
        $fetchUser = User::select('name', 'email', 'phone_number')
                            ->whereIn('id', $userArray)
                            ->get();
        $showTbl = '<table class="table" id="list-user">
          <thead>
            <tr>
              <th scope="col">Name</th>
              <th scope="col">Email</th>
              <th scope="col">Phone</th>
              
            </tr>
          </thead>
          <tbody>';

          foreach($fetchUser as $fields){

            $showTbl.='<tr><td>'.$fields->name.'</td><td>'.$fields->email.'</td><td>'.$fields->phone_number.'</td></tr>';

          }

        $showTbl .='</tbody>
      </table>';

        return $showTbl;
    }

    public function searchUser(Request $request)
    {
        $searchTerm = $request->input('query');
        //$catId = $request->input('catId');

        if($searchTerm!='')
        {
            $result = DB::table('users')
                        ->select('id', 'name')
                        ->where('status', 1)
                        ->where('name', 'like', '%'.$searchTerm.'%')
                        ->where('id', '!=', 1)
                        ->where('role_id', '=', '8d04d6df-586e-11ee-b0ba-505bc2e0fcfe')
                        ->get();
        }
        else
        {
            $result = DB::table('users')
                        ->where('status', 1)
                        ->select('id', 'name')
                        ->where('role_id', '=', '8d04d6df-586e-11ee-b0ba-505bc2e0fcfe')
                        ->get();   
        }

        $uList = array();
        foreach($result as $users)
        {
            $uList[] = $users->name;
        }
        

        echo json_encode($uList); 
        //echo '<pre>'; print_r($searchTerm);
    }

    public function removeUserCategory(Request $request)
    {
        $catId = $request->catId;
        $userId = $request->userId;

        $remove = CategoryAgentMap::where('user_id', $userId)
                        ->where('commission_category_id', $catId)
                        ->delete();

        return 1;
    }

    
}
