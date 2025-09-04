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
        <div class="bg-white p-4">
            <form action="{{ route('event.store') }}" method="POST" enctype="multipart/form-data" id="eForm" onsubmit="return submitEventForm();">
                @csrf
                <div id="facilited-items-container">
                    <div class="form-row facilited-item mb-2">
                        <div class="col">
                            <label for="event_name">Event Name:</label>
                            <input type="text" class="form-control" name="event_name">
                        </div>
                        <div class="col">
                            <label for="event_code">Event Code:</label>
                            <input type="text" class="form-control" name="event_code" maxlength="5">
                        </div>
                        <div class="col">
                            <label for="event_details">Details:</label>
                            <textarea name="event_details" class="form-control"></textarea>
                        </div>
                        <div class="col">
                            <label for="event_address">Address:</label>
                            <textarea name="event_address" class="form-control"></textarea>
                        </div>
                        <div class="col">
                            <label for="event_start_date">Start Date:</label>
                            <input type="date" name="event_start_date" id="event_start_date" class="form-control">
                        </div>
                        <div class="col">
                            <label for="event_end_date">End Date:</label>
                            <input type="date" name="event_end_date" id="event_end_date" class="form-control">
                        </div>
                        <div class="col">
                            <label for="event_image">Image:</label>
                            <input type="file" name="event_image" class="form-control">
                        </div>
                    </div>
                </div>
                <div style="display: flex; margin-top: 14px;">
                    <button type="submit" class="btn btn-success" id="success">Submit</button>
                </div>
            </form>
        </div>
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