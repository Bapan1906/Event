@include('includes.admin.header')
@include('includes.admin.sidebar')

<main id="main" class="main">
    <div class="pagetitle">
        <h1>Add Template</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Admin</a></li>
                <li class="breadcrumb-item active">Add Template</li>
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
            <form action="{{ route('template.store') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div>
                    <div class="form-row facilited-item mb-2">
                        @if(session('event_id') > 0)
                            @php 
                                $selectedEvent = $events->firstWhere('event_id', session('event_id'));
                            @endphp
                            <div class="col">
                                <label><strong>Event:</strong></label>
                                <select class="form-control w-25" disabled>
                                    <option value="{{$selectedEvent->event_id}}">{{$selectedEvent->event_name}}</option>
                                </select>
                            </div>
                        @else
                            <div class="col">
                                <label><strong>Select an Event:</strong></label>
                                <select class="form-control" name="event_id" required>
                                    <option disabled selected> Select Event </option>
                                    @foreach($events as $event)
                                        <option value="{{$event->event_id}}">{{$event->event_name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif
                        
                        <div class="col">
                            <label for="template_name"><strong>Template Name:</strong></label>
                            <input type="text" class="form-control" name="template_name">
                        </div>

                        <div class="col">
                            <lavel for="template_image"><strong>Image:</strong></label>
                            <input type="file" name="template_image" class="form-control"> 
                        </div>

                        <div class="col">
                            <label for="source_code"><strong>Source Code:</strong></label>
                            <textarea name="source_code" id="source_code" class="form-control" rows="20">{{ old('source_code') }}</textarea>
                        </div>
                    </div>
                </div>
                <div style="display: flex; margin-top: 14px;  justify-content: space-between;">
                    <a class="btn btn-outline-secondary" href="{{route('template.list')}}">Cancel</a>
                    <button type="submit" class="btn btn-primary"> Submit</button>

                </div>
            </form>
        </div>
        
    </div>
</main>

<!-- ======= Footer ======= -->
@include('includes.admin.footer')

<script src="https://cdn.ckeditor.com/4.21.0/standard/ckeditor.js"></script>
<script>
    CKEDITOR.replace('source_code');
</script>