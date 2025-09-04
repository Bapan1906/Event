@include('includes.admin.header')
@include('includes.admin.sidebar')

<main id="main" class="main">
    <div class="pagetitle"> 
          <h1>Event Detaills </h1>
       
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="#">Admin</a></li>
          <li class="breadcrumb-item"><a href="javascript:void(0);">Event</a></li>
          <li class="breadcrumb-item active">Detaills</li>
        </ol>
      </nav>

      
    </div>

       

    <div class="card shadow-sm">
        <div class="card-body">
            @foreach($events as $event)
                <div class="mb-4 p-3 border rounded bg-light">
                    <div class="row mb-2">
                        <div class="col-md-6">
                            <strong>Event Name:</strong> {{ $event->event_name }}
                        </div>
                        <div class="col-md-6">
                            <strong>Event Code:</strong> {{ $event->event_code }}
                        </div>
                    </div>

                    <div class="mb-2">
                        <strong>Event Details:</strong>
                        <p class="mb-0">{{ $event->event_details }}</p>
                    </div>

                    <div class="mb-2">
                        <strong>Event Address:</strong>
                        <p class="mb-0">{{ $event->event_address ?? 'N/A' }}</p>
                    </div>

                    <div class="row mb-2">
                        <div class="col-md-6">
                            <strong>Start Date:</strong> {{ $event->event_start_date }}
                        </div>
                        <div class="col-md-6">
                            <strong>End Date:</strong> {{ $event->event_end_date }}
                        </div>
                    </div>

                    <div class="mb-2">
                        <strong>Event Image:</strong><br>
                        @if($event->event_image)
                            <img src="{{ asset('uploads/events/' . $event->event_image) }}" width="200" class="img-thumbnail mt-2">
                        @else
                            <p>N/A</p>
                        @endif
                    </div>
                </div>
            @endforeach

            <div class="d-flex gap-2 mt-3">
                @if(session('role_id') == 1)
                    <a href="{{ route('event.index') }}" class="btn btn-secondary">Back</a>
                @endif

                @if(session('event_id') > 0 && session('role_id') > 1)
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Cancel</a>
                    <a href="{{ route('event.edit', $event->event_id) }}" class="btn btn-success">Edit</a>
                @endif
            </div>
        </div>
    </div>


    
  
</main><!-- End #main -->


<!-- ======= Footer ======= -->

@include('includes.admin.footer')
