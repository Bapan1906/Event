@include('includes.admin.header')
@include('includes.admin.sidebar')

<!-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css"> -->
<main id="main" class="main">
  <span style="float:right;">
    @if((request()->session()->get('role_id')=='8d04d6df-586e-11ee-b0ba-505bc2e0fcfe' ||
        request()->session()->get('role_id')=='8d04c145-586e-11ee-b0ba-505bc2e0fcfe') && $yes_commision == 1)
        <a href="{{ route('sale-a-property.prebooking-form') }}" class="btn btn-info float-right-side">Add Buyer Step</a>
    @else
        
    @endif
</span>
    <div class="pagetitle"> 
          <h1>Prebooking Customer List </h1>
       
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
             
              <form method="GET" action="{{ route('sale-a-property.prebooking-list') }}" class="d-flex flex-wrap align-items-end">
                  <div class="row align-items-center">
                  <div class="col-sm-10">
                      <label for="status" class="form-label">Status</label>
                      <select class="form-select form-select-sm mb-1 text-truncate" id="search_status" name="search_status">
                          <option value="">All</option>
                          @foreach ($statusOptions as $option)
                          <option value="{{ $option }}" {{ request('status') === $option ? 'selected' : '' }}>
                                  {{ $option }}
                              </option>
                          @endforeach
                      </select>
                  </div>
                  <div class="col-sm-2">
                    <button type="submit" class="btn btn-primary mt-4">Filter</button>
                  </div>
                  </div>
                  
              </form>
              <!-- Table with stripped rows -->
              <div class="">
              <table class="table datatable table-hover" id="list-table-page">
                <thead>
                  <tr>
                    <th scope="col">Booking ID</th>
                    <th scope="col">Property</th>
                    <th scope="col">Company</th>
                    <th scope="col">Agent</th>
                    <th scope="col">Customer Name</th>
                    <th scope="col">Customer Phone</th>
                    <th scope="col">Property Image</th>
                    <th scope="col">Booking Date</th>
                    <th scope="col">Status</th>
                    <th scope="col">Action </th>
                  </tr>
                </thead>
                <tbody>
                @foreach ($data as $details)
                  <tr>
                    <td>{{ $details->id }}</td>
                    <td>
                      
                      <!-- <a href="#myModal"  onclick="userList(<?php //echo $cat->id ?>);" data-toggle="modal" data-target="#myModal" title="Add Property">{{-- $cat->category_name --}}</a> -->
                      {{ $details->property_name }}
                    </td>
                    <td>{{ $details->name }}</td>
                    <td>{{ $details->agent_name }}</td>
                    <td>{{ $details->full_name }}</td>
                    <td>{{ $details->phone_no }}</td>
                    <td>
                     
                        <a href="{{url('/public/storage/uploads/property/'.$details->blueprint_image)}}" target="_blank">
                        View Image</a>
                      
                    </td>
                    <td>{{ \Carbon\Carbon::parse($details->created_at)->format('jS M, Y') }}</td>
                    <td>
                      <select class="form-select form-select-sm mb-1 text-truncate" style="width:100px;" name="pstatus" onchange="modifyStat(this, '<?php echo $details->id; ?>');" @if(request()->session()->get('role_id') == '8d04d6df-586e-11ee-b0ba-505bc2e0fcfe') disabled @endif @if($details->status == 'Approved'||$details->status == 'Rejected') disabled @endif>

                        @foreach ($statusOptions as $option)
                            <option value="{{ $option }}" @if($details->status == $option) selected @endif 
                    }
                    }
>
                                            {{ $option }}
                                        </option>
                        @endforeach
                          
                      </select>
                  </td>
                  
                    <td>
                      @if($details->status == 'Pending')
                        <a href="{{ route('sale-a-property.prebooking-edit', $details->id) }}"><i class="bi bi-pen"></i></a> |
                      @endif
                        <a href="{{ route('sale-a-property.prebooking-view', $details->id) }}">  <i class="fa fa-eye" aria-hidden="true"></i> </a>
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

<!-- jQuery from a CDN -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>


<script>
  

  function modifyStat(selectElement, id) {
    var stat = selectElement.value;
    var pBookingId = id;
    //alert(stat);

    $.ajax({
        url: "{{ route('sale-a-property.prebooking-process')}}",
        type: "GET",
        data: { stat: stat, pBookingId: pBookingId },
        success: function(response) {
            if (response == 1) {
                window.location.reload();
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
 




