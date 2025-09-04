@include('includes.admin.header')
@include('includes.admin.sidebar')

<main id="main" class="main">

  <!-- @if(session('event_id') <= 0 || session('role_id') <= 1) -->
    <span style="float:right;">
        <a href="{{ route('event.add') }}" class="btn btn-primary float-right-side">
            <i class="fa fa-plus" aria-hidden="true" data-bs-toggle="tooltip" aria-label="Add New" data-bs-original-title="Add New"></i>
        </a>
    </span>
  <!-- @endif -->

    <div class="pagetitle">
        <h1>Event List</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Admin</a></li>
                <li class="breadcrumb-item"><a href="javascript:void(0);">Add</a></li>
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
                        <span id="dispMsg" style="color:#FF0000;"></span>
                        <div class="">
                            <table class="table datatable table-hover" id="list-table-page">
                                <thead>
                                    <tr>
                                        <th scope="col">Event</th>
                                        <th scope="col">Event Code</th>
                                        <th scope="col">Details</th>
                                        <th scope="col">Image</th>
                                        <th scope="col">Start Date</th>
                                        <th scope="col">End Date</th>
                                        <!-- @if(session('event_id') <= 0 || session('role_id') <= 1) -->
                                          <th scope="col">Status</th>
                                        <!-- @endif -->
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($allEvt as $details)
                                        <tr>
                                            <td>{{ $details->event_name }}</td>
                                            <td>{{ $details->event_code }}</td>
                                            <td>{{ $details->event_details }}</td>
                                            <td>
                                                @if(is_null($details->event_image))
                                                    N/A
                                                @else
                                                    <a href="{{ url('/public/storage/uploads/events/' . $details->event_image) }}" target="_blank">View Image</a>
                                                @endif
                                            </td>
                                            <td>{{ \Carbon\Carbon::parse($details->event_start_date)->format('jS M, Y') }}</td>
                                            <td>{{ \Carbon\Carbon::parse($details->event_end_date)->format('jS M, Y') }}</td>
                                            
                                            <!-- @if(session('event_id') <= 0 || session('role_id') <= 1) -->
                                              <td>
                                                  @if($details->event_status == 1)
                                                      <button type="button" class="btn btn-success" onclick="modifyStat(<?php echo $details->event_id ?>);">Active</button>
                                                  @else
                                                      <button type="button" class="btn btn-danger" onclick="modifyStat(<?php echo $details->event_id ?>);">Inactive</button>
                                                  @endif
                                              </td>
                                            <!-- @endif -->

                                            <td>
                                                <a href="{{ route('event.edit', $details->event_id) }}"><i class="bi bi-pen"></i></a> |
                                                @if(session('event_id') <= 0 || session('role_id') <= 1)
                                                <form id="deleteForm{{ $details->event_id }}" action="{{ route('event.delete', $details->event_id) }}" method="POST" style="display: none;">
                                                    @csrf
                                                </form>
                                                <a href="#"
                                                    onclick="event.preventDefault();
                                                            var confirmDelete = confirm('Are you sure you want to delete this Event?');
                                                            if (confirmDelete) {
                                                                var form = document.getElementById('deleteForm{{ $details->event_id }}');
                                                                if (form) {
                                                                    form.submit();
                                                                } else {
                                                                    console.error('Form element not found for event ID: {{ $details->event_id }}');
                                                                }
                                                            }">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                                 |@endif
                                                <a href="{{ route('event.detaills', ['event_id' => $details->event_id]) }}"><i class="bi bi-eye"></i></a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<script>
function modifyStat(id) {
    var eventId = id;
    $.ajax({
        url: "{{ route('event-status') }}",
        type: "GET",
        data: { eventId: eventId },
        success: function(response) {
            if (response == 1) {
                window.location.reload();
            }
        },
        error: function(xhr, ajaxOptions, thrownError) {
            var errorMsg = 'Ajax request for event status update failed!';
            alert(errorMsg);
        }
    });
}
</script>

@include('includes.admin.footer')