@include('includes.admin.header')
@include('includes.admin.sidebar')

<!-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css"> -->
<main id="main" class="main">
  <span style="float:right;">
    
        <a href="{{ route('customer.add-customer') }}" class="btn btn-primary float-right-side">
          <i class="fa fa-plus" aria-hidden="true" data-bs-toggle="tooltip" aria-label="Add New" data-bs-original-title="Add New"></i>
        </a>
    
  </span>
    <div class="pagetitle"> 
          <h1>Customer List Management</h1>
       
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="#">Admin</a></li>
          <li class="breadcrumb-item"><a href="javascript:void(0);">Customer</a></li>
          <li class="breadcrumb-item active"><a href="{{ url('connect/customer/list')}}">List</a></li>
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
                <table class="table datatable hover" id="list-table-page">
                  <thead>
                    <tr>
                      <th scope="col">Customer name</th>
                      <th scope="col">Registration No</th>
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
                        {{ $cust->full_name }}

                      </td>
                      <td>{{ $cust->reg_id }}</td>
                      <td>{{ $cust->email }}</td>
                      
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

                         
                          <a href="{{ route('customer.edit',  $cust->id) }}"><i class="bi bi-pen"></i></a> | 

                          <form id="deleteForm{{ $cust->id }}" action="{{ route('customer.delete-customer', $cust->id) }}" method="POST" style="display: none;">  
                          @csrf
                        </form>
                          <a href="#"
                              onclick="event.preventDefault(); 
                                      var confirmDelete = confirm('Are you sure you want to delete this Customer?');
                                      if (confirmDelete) {
                                          var form = document.getElementById('deleteForm{{ $cust->id }}');
                                          if (form) {
                                              form.submit();
                                          } else {
                                              console.error('Form element not found for order ID: {{ $cust->id }}');
                                          }
                                      }">
                              <i class="bi bi-trash"></i>
                          </a>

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

  // function userList(id)
  // {
  //   //alert(id);
  //   var mappingId = id;

  //   $.ajax({
      // url: "",   //agent.commission.userListById
  //     type: "GET",
  //     data: {mappingId:mappingId},
  //     success: function(data)
  //     {
  //       //alert(data);
  //       $('#userTbl').html(data);
  //     },
  //     error: function(xhr, ajaxOptions, thrownError) {
  //       var errorMsg = 'Ajax request for User List failed!';
  //       alert(errorMsg);
  //     }

  //   });
  // }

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
 




