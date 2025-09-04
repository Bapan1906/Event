@include('includes.admin.header')
@include('includes.admin.sidebar')

<main id="main" class="main">
    <div class="pagetitle">
        <h1>{{ $pageHeader }}</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Admin</a></li>
                <li class="breadcrumb-item active">Event Management</li>
            </ol>
        </nav>
        <div class="col-md-12">
            <div class="flash-message">
                @if ($errors->any())
                    <ul class="alert alert-danger">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
        @if(session('message'))
            <div class="alert alert-success">{{ session('message') }}</div>
        @endif
        <form action="{{ route('event.update', ['event_id' => $eventOne->event_id]) }}" method="POST" enctype="multipart/form-data" onsubmit="return submitEventForm();">
            @csrf
            <input type="hidden" name="event_id" value="{{ $eventOne->event_id }}" readonly>
            <div id="facilited-items-container">
                <div class="form-row facilited-item mb-2">
                    <div class="col">
                        <label for="event_name">Event Name:</label>
                        <input type="text" class="form-control" name="event_name" value="{{ $eventOne->event_name }}" readonly>
                    </div>
                    <div class="col">
                        <label for="event_code">Event Code:</label>
                        <input type="text" class="form-control" name="event_code" value="{{ $eventOne->event_code }}" readonly>
                    </div>
                    <div class="col">
                        <label for="event_details">Details:</label>
                        <textarea name="event_details" class="form-control">{{ $eventOne->event_details }}</textarea>
                    </div>
                    <div class="col">
                        <label for="event_address">Address:</label>
                        <textarea name="event_address" class="form-control">{{ $eventOne->event_address }}</textarea>
                    </div>
                    <div class="col">
                        <label for="event_start_date">Start Date:</label>
                        <input type="date" name="event_start_date" id="event_start_date" class="form-control" value="{{ $eventOne->event_start_date }}">
                    </div>
                    <div class="col">
                        <label for="event_end_date">End Date:</label>
                        <input type="date" name="event_end_date" id="event_end_date" class="form-control" value="{{ $eventOne->event_end_date }}">
                    </div>
                    <div class="col">
                        <label for="event_image">Image:</label>
                        <input type="file" name="event_image" class="form-control">
                        @if($eventOne->event_image)
                            <span><img src="{{ url('/public/storage/uploads/events/' . $eventOne->event_image) }}" width="50" height="50"></span>
                        @else
                            No Image Uploaded
                        @endif
                        <label for="remove_image">Remove Image:</label>
                        <input type="checkbox" name="remove_image" value="1">
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-success">Submit</button>
        </form>
    </div>
</main>

@include('includes.admin.footer')

<script>
function submitEventForm() {
    var start = $("#event_start_date").val();
    var end = $("#event_end_date").val();
    
    if (start == '') {
        alert("Please select Start date");
        return false;
    } else if (end == '') {
        alert("Please select End date");
        return false;
    } else if (start >= end) {
        alert("Start date cannot be larger than or equal to End date");
        return false;
    }
    return true;
}
</script>