@include('includes.admin.header')
@include('includes.admin.sidebar')

<!-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css"> -->
<main id="main" class="main">
 
    <div class="pagetitle"> 
          <h1>Booking List </h1>
       
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="#">Admin</a></li>
          <li class="breadcrumb-item"><a href="javascript:void(0);">Booking</a></li>
          <li class="breadcrumb-item active">List</li>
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
              <!-- <h5 class="card-title">Sale-a-Property/Prebooking list</h5> -->
              <div class="">
              <!-- Table with stripped rows -->
              <table class="table datatable table-hover" id="list-table-page">
                <thead>
                  <tr>
                    <th scope="col">Booking ID</th>
                    <th scope="col">Property</th>
                    <th scope="col">Total Plot value</th>
                    <th scope="col">Property Image</th>
                    <th scope="col">Booking Amount</th>
                    <th scope="col">Locking Amount</th>
                    
                    <th scope="col">Created At</th>
                    <th scope="col">Completed At</th>
                    <th scope="col">Status</th>
                    <th scope="col">Action </th>
                  </tr>
                </thead>
                <tbody>
                @foreach ($data as $details2)
                  <tr>
                    <td>
                      {{ $details2->prebooking_id }}
                    </td>
                    <td>
                      
                      <!-- <a href="#myModal"  onclick="userList(<?php //echo $cat->id ?>);" data-toggle="modal" data-target="#myModal" title="Add Property">{{-- $cat->category_name --}}</a> -->
                      {{ $details2->property_name }}
                    </td>
                    <td>{{ $details2->total_value }}</td>
                    <td>
                     
                        <a href="{{url('/public/storage/uploads/property/'.$details2->blueprint_image)}}" target="_blank">
                          View Image </a>
                      
                    </td>
                    <td>{{ $details2->booking_amount ?? 'N/A' }}</td>
                    <td>{{ $details2->locking_amount }}</td>
                    
                     <td>{{ \Carbon\Carbon::parse($details2->created_at)->format('jS M, Y') }}</td>

                     <td>@if($details2->updated_at !=''){{ \Carbon\Carbon::parse($details2->updated_at)->format('jS M, Y') }}@else Not Completed @endif</td>

                    <td>

                      @if(request()->session()->get('role_id')=='8d04c145-586e-11ee-b0ba-505bc2e0fcfe' || request()->session()->get('role_id')=='92d4e506-586b-11ee-b0ba-505bc2e0fcfe' || request()->session()->get('role_id')=='a0a6ba27-586e-11ee-b0ba-505bc2e0fcfe')

                        <select name="bStatus" class="form-select form-select-sm mb-1 text-truncate" style="width:100px;" onchange="modifyBookingStat(this, '<?php echo $details2->id; ?>');" @if($details2->status == 'Booking_Initiate' || $details2->status == 'Rejected' || $details2->status == 'Completed'||$details2->status == 'On_Going') disabled @endif>
                          <option value="">Select One</option>
                          
                              @if($details2->status == 'On_Review')

                                <option value="On_Review-{{$details2->id}}" @if($details2->status == 'On_Review') selected @endif>On-Review</option>

                                <option value="Rejected-{{$details2->id}}" @if($details2->status == 'Rejected') selected @endif>Rejected</option>

                                <option value="Booking_Initiate-{{$details2->id}}" @if($details2->status == 'Booking_Initiate') selected @endif>Booking-Approve</option>
                                
                              @else

                                <option value="On_Going-{{$details2->id}}" @if($details2->status == 'On_Going') selected @endif>On-Going</option>

                                <option value="On_Review-{{$details2->id}}" @if($details2->status == 'On_Review') selected @endif>On-Review</option>

                                <option value="Rejected-{{$details2->id}}" @if($details2->status == 'Rejected') selected @endif>Rejected</option>

                                <option value="Booking_Initiate-{{$details2->id}}" @if($details2->status == 'Booking_Initiate') selected @endif>Booking-Approve</option>

                                <option value="Completed-{{$details2->id}}" @if($details2->status == 'Completed') selected @endif>Completed</option>

                              @endif
                        </select>
                      @elseif(request()->session()->get('role_id') == '8d04d6df-586e-11ee-b0ba-505bc2e0fcfe')

                          @if($details2->status == 'On_Going')

                            <select name="bStatus2" class="form-select form-select-sm mb-1 text-truncate" style="width:124px;" onchange="modifyBookingStat2(this, '<?php echo $details2->id; ?>');">

                              
                              <option value="On_Going" @if($details2->status == 'On_Going') selected @endif>On-Going</option>

                              <option value="On_Review" @if($details2->status == 'On_Review') selected @endif>On-Review</option>
                            </select>

                          @else

                              <select name="bStatus3" class="form-select form-select-sm mb-1 text-truncate" style="width:124px;" disabled>

                                <option value="On_Review" @if($details2->status == 'On_Review') selected @endif>On-Review</option>

                                <option value="Booking_Initiate" @if($details2->status == 'Booking_Initiate') selected @endif>Booking-Approve</option>

                                <option value="Completed" @if($details2->status == 'Completed') selected @endif>Completed</option>

                                <option value="Rejected" @if($details2->status == 'Rejected') selected @endif>Rejected</option>
                              </select>
                          @endif

                      @endif
                    </td>
                    <td>
                      @if(request()->session()->get('role_id')=='8d04c145-586e-11ee-b0ba-505bc2e0fcfe' || request()->session()->get('role_id')=='92d4e506-586b-11ee-b0ba-505bc2e0fcfe'|| request()->session()->get('role_id')=='a0a6ba27-586e-11ee-b0ba-505bc2e0fcfe')

                          @if($details2->status == 'On_Review'|| $details2->status == 'Booking_Initiate' || $details2->status == 'Completed')
                            <a href="{{ route('sale-a-property.booking-edit', $details2->id) }}"><i class="bi bi-pen"></i></a> | 
                          @else

                          @endif

                      @elseif(request()->session()->get('role_id')=='8d04d6df-586e-11ee-b0ba-505bc2e0fcfe')

                          @if($details2->status == 'On_Going')
                            <a href="{{ route('sale-a-property.booking-edit', $details2->id) }}"><i class="bi bi-pen"></i></a> | 

                          @endif

                      @else
                      
                          &nbsp;

                      @endif

                        <a href="{{ route('sale-a-property.booking-view', $details2->id) }}">  <i class="fa fa-eye" aria-hidden="true"></i> </a>
                    </td>

                  </tr>
                  @endforeach
                 

                </tbody>
              </table>
              <!-- End Table with stripped rows --> 
              </div>
              <!-- Modal Start -->
                <div class="modal" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModal" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="myModal" style="margin-left:0px; font-weight: bold;">Update
                                    Booking</h5>
                                <!-- <button type="button" class="close" data-dismiss="modal"
                                    aria-label="Close"> 
                                    <span aria-hidden="true">&times;</span>-->
                                </button>
                            </div>
                            {{-- <div class="modal-body">
                                <form name="did_up" id="did_up" enctype="multipart/form-data" action="{{ route('sale-a-property.didUpdate') }}" method="post">
                                    @csrf
                                    
                                    <input type="hidden" name="bid" id="bid" value="">

                                    <div class="form-group">
                                        <label for="upload Dalil_amount">Upload Dalil: (PDF Only)</label>
                                        <input type="file" name="dalil" id="dalil" class="form-control" value="" required accept="application/pdf">
                                    </div>

                                    <div class="form-group">
                                        <label for="deed_no">Deed No: </label>
                                        <input type="text" name="deed" id="deed" class="form-control" value="" required>
                                    </div>

                                    <button type="submit" style="border-bottom: 10px" class="btn btn-primary" >Update</button>
                                </form>

                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal" onclick="btnClose();">Close</button>
                            </div>
                        </div> --}}
                    </div>
                </div>    
              <!-- End Modal -->

              

            </div>
          </div>

        </div>
      </div>
    </section>

      
  
  </main><!-- End #main -->


<!-- ======= Footer ======= -->



<script>
  
  function btnClose()
  {
     $('#myModal').modal('toggle');
     window.location.reload();
  }
  
  function modifyBookingStat(selectElement, id)
  {
    var stat = selectElement.value;
    var bookingId = id;
    //alert(stat);
    var parts = stat.split("-");
    var newStat = parts[0];
    
    if(newStat == 'Completed')
    {
      $("#bid").val(parts[1]);
      $('#myModal').modal('show');
    }
    else
    {
        $.ajax({
            url: "{{ route('sale-a-property.booking-process')}}",
            type: "GET",
            data: { stat: newStat, bookingId: bookingId },
            success: function(response) {
              //alert(response);
              if (response == 1) {
                    window.location.reload();
              }
              else
              {
                alert("You are not authorised for On Review / On Going");
              }
              
            },
            error: function(xhr, ajaxOptions, thrownError) {
                var errorMsg = 'Ajax request for prebooking failed!';
                alert(errorMsg);
            }
        });
    }
  }

  function modifyBookingStat2(selectElement, id)
  {
    var stat = selectElement.value;
    var bookingId = id;
    //alert(stat);
    if(confirm("You can't change anything after this action") == true)
    {
        $.ajax({
          url: "{{ route('sale-a-property.booking-process-2')}}",
          type: "GET",
          data: { stat: stat, bookingId: bookingId },
          success: function(response) {
            //alert(response);
            if (response == 1) {
                window.location.reload();
            }
            else
            {
              alert("Booking details are not present or booking amount is null");
            }
          
          },
          error: function(xhr, ajaxOptions, thrownError) {
            var errorMsg = 'Ajax request for prebooking failed!';
            alert(errorMsg);
          }
        });

    }
    else
    {
        window.location.reload();
    }
    
  }
  

  function status22(custId)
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
 




