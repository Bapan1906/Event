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
        
        

        <form action="{{ route('user.facilited_items.save') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div id="facilited-items-container">
                <div class="form-row facilited-item mb-2">
                    @if(!(session()->has('event_id') && session('event_id') != 0)) 
                    <div class="col">
                        <label for="event">Event:</label>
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
                        <label for="category">Facility:</label>
                        <select name="facility" class="form-control" id="facility">
                          <option value="">Select One</option>
                          @foreach($facilitedItems as $faci)
                            <option value="{{$faci->facilited_id}}">{{$faci->facilited_items}}</option>
                          @endforeach
                        </select>
                        
                    </div>
                    <div class="col">
                        @foreach($users as $user)
                        <input type="checkbox" name="all_user[]" value="{{$user->id}}">&nbsp;{{ucfirst($user->name)}} &nbsp;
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