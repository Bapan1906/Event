@include('includes.admin.header')

@include('includes.admin.sidebar')

@include('includes.admin.header')

@include('includes.admin.sidebar')

<main id="main" class="main">



    <div class="pagetitle">

      <h1>{{$pageHeader}}</h1>

      <nav>

        <ol class="breadcrumb">

          <li class="breadcrumb-item"><a href="#">Admin</a></li>

          <li class="breadcrumb-item active">Event Management</li>

        </ol>

      </nav>

      <div class="col-md-12"> <div class="flash-message"> @if ($errors->any()) <ul class="alert alert-danger">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li> @endforeach </ul> @endif </div> 
      </div> 
      @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        
        

        <form action="{{ route('event.facilited_items.save') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div id="facilited-items-container">
                <div class="form-row facilited-item mb-2">
                    <div class="col">
                        <label for="event">Event:</label>
                        <select name="event" class="form-control" id="event">
                          <option value="">Select One</option>
                          @foreach($events as $event)
                            <option value="{{$event->event_id}}">{{$event->event_name}}</option>
                          @endforeach
                        </select>
                    </div>
                    <div class="col">
                        <label for="category">Category:</label>
                        <select name="category" class="form-control" id="category">
                          <option value="">Select One</option>
                          @foreach($categories as $category)
                            <option value="{{$category->id}}">{{$category->category_name}}</option>
                          @endforeach
                        </select>
                        
                    </div>
                    <div class="col">
                        @foreach($facilitedItems as $faci)
                        <input type="checkbox" name="facility[]" value="{{$faci->facilited_id}}">&nbsp;{{ucfirst($faci->facilited_items)}} &nbsp;
                        @endforeach
                    </div>
                    
                </div>
            </div>
            
            <button type="submit" class="btn btn-success">Submit</button>
        </form>
      
    </div><!-- End Page Title -->








</main><!-- End #main -->

<!-- ======= Footer ======= -->




</main><!-- End #main -->





<!-- ======= Footer ======= -->

@include('includes.admin.footer')