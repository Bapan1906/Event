@include('includes.admin.header')
@include('includes.admin.sidebar')

<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css">
<main id="main" class="main">
  <span style="float:right;">
    @if(request()->session()->get('role_id')=='8d04d6df-586e-11ee-b0ba-505bc2e0fcfe' ||
    request()->session()->get('role_id')=='8d04c145-586e-11ee-b0ba-505bc2e0fcfe' ||
    request()->session()->get('role_id')=='92d4e506-586b-11ee-b0ba-505bc2e0fcfe')
      <a href="{{ route('sale-a-property.prebooking-form') }}" class="btn btn-info float-right-side">Add Buyer Step</a>
    @else
      ''
    @endif
  </span>
    <div class="pagetitle"> 
          <h1>Booking List </h1>
       
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="#">Admin</a></li>
          <li class="breadcrumb-item"><a href="javascript:void(0);">Prebooking</a></li>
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
             
              <!-- Table with stripped rows -->
              <table class="table datatable" id="list-table-page">
                <thead>
                  <tr>
                    <th scope="col">Property</th>
                    <th scope="col">Total Plot value</th>
                    <th scope="col">View Image</th>
                    <th scope="col">Net Plot Value</th>
                    <th scope="col">Booking Amount</th>
                    
                    <th scope="col">Booking Date</th>
                    <th scope="col">Status</th>
                    <th scope="col">Action </th>
                  </tr>
                </thead>
                <tbody>
                @foreach ($data as $details2)
                  <tr>
                    <td>
                      
                      <!-- <a href="#myModal"  onclick="userList(<?php //echo $cat->id ?>);" data-toggle="modal" data-target="#myModal" title="Add Property">{{-- $cat->category_name --}}</a> -->
                      {{ $details2->property_name }}
                    </td>
                    <td>{{ $details2->total_value }}</td>
                    <td>
                     
                        <a href="{{url('/public/storage/uploads/property/'.$details2->blueprint_image)}}" target="_blank">
                          <img src="{{ URL::asset('storage/uploads/property/'.$details2->blueprint_image )}}" width="120" height="100">
                        </a>
                      
                    </td>
                    <td>{{ $details2->net_value }}</td>
                    <td>{{ $details2->locking_amount }}</td>
                    
                     <td>{{ \Carbon\Carbon::parse($details2->created_at)->format('jS M, Y') }}</td>
                    <td>

                      @if(request()->session()->get('role_id')=='8d04c145-586e-11ee-b0ba-505bc2e0fcfe' || request()->session()->get('role_id')=='92d4e506-586b-11ee-b0ba-505bc2e0fcfe')

                        <select name="bStatus" class="form-select form-select-lg mb-3" style="width:100px;" onchange="modifyBookingStat(this, '<?php echo $details2->id; ?>');" @if($details2->status == 'Approved' || $details2->status == 'Rejected') disabled @endif>
                          <option value="">Select One</option>
                          

                              @if($details2->status == 'Onreview')

                                <option value="Onreview" @if($details2->status == 'Onreview') selected @endif>On Review</option>

                                <option value="Rejected" @if($details2->status == 'Rejected') selected @endif>Rejected</option>

                                <option value="Approved" @if($details2->status == 'Approved') selected @endif>Approved</option>
                              @else

                                <option value="Ongoing" @if($details2->status == 'Ongoing') selected @endif>On Going</option>

                                <option value="Onreview" @if($details2->status == 'Onreview') selected @endif>On Review</option>

                                <option value="Rejected" @if($details2->status == 'Rejected') selected @endif>Rejected</option>

                                <option value="Approved" @if($details2->status == 'Approved') selected @endif>Approved</option>

                                <option value="Completed" @if($details2->status == 'Completed') selected @endif>Completed</option>

                              @endif
                        </select>
                      @else
                          @if($details2->status == 'Ongoing')
                            <span style ="color:#808080; font-weight: bold;">{{ $details2->status}}</span>
                          @elseif($details2->status == 'Onreview')
                            <span style="color:#012970; font-weight: bold;" >{{ $details2->status}}</span>
                          @elseif($details2->status == 'Approved')
                            <span style="color:#EEAB0D; font-weight: bold;">{{ $details2->status}}</span>
                          @elseif($details2->status == 'Completed')
                            <span style="color:#00FF00; font-weight: bold;">{{ $details2->status}}</span>
                          @else
                            <span style="color:#FF0000; font-weight: bold;">{{ $details2->status}}</span>
                          @endif
                      @endif
                    </td>
                    <td>
                      @if(request()->session()->get('role_id')=='8d04c145-586e-11ee-b0ba-505bc2e0fcfe' || request()->session()->get('role_id')=='92d4e506-586b-11ee-b0ba-505bc2e0fcfe')

                          @if($details2->status == 'Onreview'||$details2->status == 'Approved')
                            <a href="{{ route('sale-a-property.booking-edit', $details2->id) }}"><i class="bi bi-pen"></i></a> | 
                          @else

                          @endif

                      @elseif(request()->session()->get('role_id')=='8d04d6df-586e-11ee-b0ba-505bc2e0fcfe')

                          @if($details2->status == 'Ongoing'||$details2->status == 'Approved')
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
          </div>

        </div>
      </div>
    </section>

  
  </main><!-- End #main -->


<!-- ======= Footer ======= -->



<script>
  
  function modifyBookingStat(selectElement, id)
  {
    var stat = selectElement.value;
    var bookingId = id;
    //alert(stat);

    $.ajax({
        url: "{{ route('sale-a-property.booking-process')}}",
        type: "GET",
        data: { stat: stat, bookingId: bookingId },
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
 




