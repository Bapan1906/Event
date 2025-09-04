@include('includes.admin.header')
@include('includes.admin.sidebar')

<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css">
<main id="main" class="main">
  <span style="float:right;">
    <a href="{{ route('agent.commission.index') }}" class="btn btn-primary float-right-side"><i class="fa fa-plus" aria-hidden="true" data-bs-toggle="tooltip" aria-label="Add New" data-bs-original-title="Add New"></i></a>
  </span>

    <div class="pagetitle">
      <h1>Agent Commission List Management</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="#">Admin</a></li>
          <li class="breadcrumb-item active"><a href="{{ url('sitesettings')}}">Site Settings</a></li>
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
              <!-- <h5 class="card-title">Commission Management</h5> -->
             
              <!-- Table with stripped rows -->
              <table class="table datatable" id="list-table-page">
                <thead>
                  <tr>
                    <th scope="col">Category</th>
                    <th scope="col">Status</th>
                    <th scope="col">Action </th>
                  </tr>
                </thead>
                <tbody>
                @foreach ($data as $cat)
                  <tr>
                    <td>
                      
                      <a href="#myModal"  onclick="userList(<?php echo $cat->id ?>);" data-toggle="modal" data-target="#myModal" title="Add Property">{{ $cat->category_name }}</a>

                    </td>
                    <td>
                        @if($cat->status == 1)
                            <!-- <a href="{{ route('agent.commission.changeStatus', $cat->id) }}">Active</a> -->
                            <button type="button" class="btn btn-success" onclick="status(<?php echo $cat->id ?>);">Active</button>
                        @else
                            <!-- <a href="{{ route('agent.commission.changeStatus', $cat->id) }}">InActive</a> -->
                            <button type="button" class="btn btn-danger" onclick="status(<?php echo $cat->id ?>);">Inactive</button> 
                        @endif

                        </td>
                    <td>
                        <!-- <a onclick="return confirm('Are you sure, you want to Delete this ?')" href="{{-- route('agent.commission.delete', $cat->id) --}}">Delete</a>| -->
                        <a href="{{ route('agent.commission.edit', $cat->id)}}"><i class="bi bi-pen"></i></a>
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

  function status(catId)
  {
    var cid = catId;
    //alert(cid);
    $.ajax({
      url: "{{ route('agent.commission.changeStatus')}}",
      type: "GET",
      data: {catId:catId},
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
        var errorMsg = 'Ajax request for User List failed!';
        alert(errorMsg);
      }

    });
  }
</script>

@include('includes.admin.footer')
 




