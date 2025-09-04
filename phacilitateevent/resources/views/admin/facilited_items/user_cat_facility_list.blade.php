@include('includes.admin.header')

@include('includes.admin.sidebar')
<main id="main" class="main">

    
    <div class="pagetitle">
        <span style="float:right;">
            <a href="{{ route('user.facilited_items.create') }}" class="btn btn-primary float-right-side"><i class="fa fa-plus" aria-hidden="true" data-bs-toggle="tooltip" title="Add New"></i></a>
          </span>
        <h1>{{$pageHeader}}</h1>

        <nav>

            <ol class="breadcrumb">

                <li class="breadcrumb-item"><a href="#">Admin</a></li>

                <li class="breadcrumb-item">Add</li>

                <li class="breadcrumb-item active">List</li>

            </ol>

        </nav>



    </div><!-- End Page Title -->


    <section class="section">

        <div class="row">
            <div class="col-lg-12">
                <div>
                    @if (session()->has('message'))
                        <div class="alert alert-success">
                            {{ session('message') }}
                        </div>
                    @endif
                </div>


                <div class="card">
                    <div class="card-body">

                        <div class="table-responsive">
                            <form action="{{ route('event.facilited_items.save') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div id="facilited-items-container">
                                    <div class="form-row facilited-item mb-2">
                                        @if(!(session()->has('event_id') && session('event_id') != 0)) 
                                        <div class="col">
                                            <label for="event" style="font-weight:bold;">Event:</label>
                                            <select name="event" class="form-control" id="event">
                                              <option value="">Select One</option>
                                              @foreach($events as $event)
                                                <option value="{{$event->event_id}}">{{$event->event_name}}</option>
                                              @endforeach
                                            </select>
                                        </div>
                                        @else
                                        <input type="hidden" name="event" id="event" value="{{session('event_id')}}">
                                        @endif
                                        <div class="col">
                                            <label for="facility" style="font-weight:bold;">Facilited Items:</label>
                                            <select name="facility" class="form-control" id="facility" onchange="fetchUser();">
                                              <option value="">Select One</option>
                                              @foreach($facility as $faci)
                                                <option value="{{$faci->facilited_id}}">{{$faci->facilited_items}}</option>
                                              @endforeach
                                            </select>
                                            
                                        </div>
                                        <div class="col">
                                            
                                        </div>
                                        
                                    </div>
                                </div>                      
                            </form>

                            <div id="all" class="container"></div>
                        </div>
                    </div>

                </div>



            </div>

        </div>

    </section>



</main><!-- End #main -->
<script>
    function confirmDelete(event, itemId) {
        event.preventDefault();
        if (confirm('Are you sure you want to delete?')) {
            document.getElementById('delete-form-' + itemId).submit();
        }
    }

    document.getElementById('event').addEventListener('change', function () {
        const facilitySelect = document.getElementById('facility');
        facilitySelect.selectedIndex = 0; // Resets to "Select One"
        $("#all").html('');
    });



    function fetchUser()
    {
        //var category_id = cat_id;
        var facility_id = $("#facility").val();
        var event_id = $("#event").val();
        //alert(facility_id);

        
        $.ajax({
            url:  "{{ route('user.facilited_items.list')}}",
            type: "POST",
            data: { event_id:event_id, facility_id:facility_id },
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(response){
                //alert("response");
                if(response == 0)
                {
                    $("#all").html('Sorry No Record Found');
                }
                else
                {
                    $("#all").html(response);
                }

            },
            error: function(xhr, ajaxOptions, thrownError){
                var errorMsg = 'Ajax request for Listing failed!';
                alert(errorMsg);
            }
        });
    }

    function delMap(id)
    {
        var mapId = id;
        console.log(mapId);

        $.ajax({
            url: "{{ route('user.facilited_items.delete') }}",
            type: "POST",
            data: {mapId:mapId},
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(response){
                //alert(response);
                if(response == 1)
                {
                    alert("Remove facility item successfully");
                    fetchUser();    
                }
                
            },
            error: function(xhr, ajaxOptions, thrownError){
                var errorMsg = 'Ajax Request failed';
                alert(errorMsg);
            }
        });

    }
</script>
@include('includes.admin.footer')
