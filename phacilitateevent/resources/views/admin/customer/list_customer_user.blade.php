@include('includes.admin.header')
@include('includes.admin.sidebar')


<main id="main" class="main">
  <span style="float:right;">
    @if(request()->session()->get('role_id')=='8d04c145-586e-11ee-b0ba-505bc2e0fcfe' ||
        request()->session()->get('role_id')=='92d4e506-586b-11ee-b0ba-505bc2e0fcfe' || 
        request()->session()->get('role_id')=='8d04d6df-586e-11ee-b0ba-505bc2e0fcfe')

        <a href="{{ route('sale-a-property.add-customer') }}" class="btn btn-primary float-right-side"><i class="fa fa-plus" aria-hidden="true" data-bs-toggle="tooltip" title="Add New"></i></a>
    @else
        
    @endif
  </span>
    <div class="pagetitle"> 
          <h1>Customer List Management</h1>
       
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="#">Admin</a></li>
          <li class="breadcrumb-item"><a href="javascript:void(0);">Customer</a></li>
          <li class="breadcrumb-item active"><a href="{{ url('connect/customer/list')}}">List 11</a></li>
        </ol>
      </nav>

      
    </div>

        <div>
        @if (session()->has('message'))
            <div class="alert alert-success">
                {{ session('message') }}
            </div>
        @endif
        </div>

    <section class="section">
      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              
              <div class="">
                <!-- Table with stripped rows -->
                <table class="table datatable table-hover" id="list-table-page">
                  <thead>
                    <tr>
                      <th scope="col">Customer ID</th>
                      <th scope="col">Customer name</th>
                      <th scope="col">Category name</th>
                      <th scope="col">Email</th>
                      <th scope="col">Phone</th>
                      <th scope="col">Status</th>
                      <th scope="col">Action </th>
                    </tr>
                  </thead>
                  <tbody>
                  @foreach ($data as $cust)
                    <tr>
                      <td>
                        
                        <!-- <a href="#myModal"  onclick="userList(<?php //echo $cat->id ?>);" data-toggle="modal" data-target="#myModal" title="Add Property">{{-- $cat->category_name --}}</a> -->
                        EV{{ $cust->id }}

                      </td>
                      <td>
                        
                        <!-- <a href="#myModal"  onclick="userList(<?php //echo $cat->id ?>);" data-toggle="modal" data-target="#myModal" title="Add Property">{{-- $cat->category_name --}}</a> -->
                        {{ $cust->full_name }}

                      </td>
                      <td>{{ $cust->category_name }}</td>
                      <td>{{ $cust->email }}</td>
                      <!-- <td>
                        @if($cust->document_url!='')
                          <a href="{{ url('public/storage/uploads/customer/'.$cust->document_url) }}" target="_blank">
                            <img src="{{ URL::asset('storage/uploads/customer/'.$cust->document_url )}}" width="120" height="100">
                          </a>
                        @else
                          No Image Found
                        @endif
                      </td> -->
                      <td>{{ $cust->phone_no }}</td>
                      <td>
                          @if($cust->status == 1)
                              
                              <button type="button" class="btn btn-success" onclick="status(<?php echo $cust->id ?>);">Active</button>
                          @else
                              
                              <button type="button" class="btn btn-danger" onclick="status(<?php echo $cust->id ?>);">Inactive</button> 
                          @endif

                          </td>
                      <td>
                          <!-- <a onclick="return confirm('Are you sure, you want to Delete this ?')" href="javascript:void(0);">Delete</a>| -->

                          <!-- <a href="{{ route('property.edit', $cust->id)}}"><i class="bi bi-pen"></i></a> -->
                          <a href="{{ route('customer.edit',  $cust->id) }}"><i class="bi bi-pen"></i></a>

                      </td>

                    </tr>
                    @endforeach
                  </tbody>
                </table>
                <!-- End Table with stripped rows -->
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>

    
    <div class="modal fade" id="myModal" role="dialog">  
    <div class="modal-dialog">  
      
      <!-- Modal content-->  
      <div class="modal-content">  
        <div class="modal-header">  
          <div class="col-lg-12">
            
            <div class="col-lg-8">
                <h4 class="modal-title" style="margin-left:160px;"><strong>User List</strong></h4>  
            </div>

            <div class="col-lg-4">
              <button type="button" class="close" data-dismiss="modal">×</button>
            </div>
          </div>
        </div>  
        <div class="modal-body">  

          <div id="userTbl"></div>
           
        </div>  
        <div class="modal-footer">  
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>  
        </div>  
      </div>  
        
    </div>  
  </div>

  
  </main><!-- End #main -->


<!-- ======= Footer ======= -->



<script>

  function userList(id)
  {
    //alert(id);
    var mappingId = id;

    $.ajax({
      url: "{{ route('agent.commission.userListById')}}",
      type: "GET",
      data: {mappingId:mappingId},
      success: function(data)
      {
        //alert(data);
        $('#userTbl').html(data);
      },
      error: function(xhr, ajaxOptions, thrownError) {
        var errorMsg = 'Ajax request for User List failed!';
        alert(errorMsg);
      }

    });
  }

  function status(custId)
  {
    var custId = custId;
    
    $.ajax({
      url: "{{ route('customer.changeStatus')}}",
      type: "GET",
      data: {custId:custId},
      success: function(data)
      {
        if(data == 1)
        {
          window.location.reload();
          //alert(data);
          //$('#list-table-page').DataTable().ajax.reload();
        }
        
       
      },
      error: function(xhr, ajaxOptions, thrownError) {
        var errorMsg = 'Ajax request for customer update failed!';
        alert(errorMsg);
      }

    });
  }
</script>

@include('includes.admin.footer')
 




