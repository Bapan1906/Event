@include('includes.admin.header')

@include('includes.admin.sidebar')

@include('includes.admin.header')

@include('includes.admin.sidebar')

<main id="main" class="main">



    <div class="pagetitle">

      <h1>Facilited-item Add</h1>

      <nav>

        <ol class="breadcrumb">

          <li class="breadcrumb-item"><a href="#">Admin</a></li>

          <li class="breadcrumb-item active">Facilited-item Management</li>

        </ol>

      </nav>

      <div class="col-md-12"> <div class="flash-message"> @if ($errors->any()) <ul class="alert alert-danger">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li> @endforeach </ul> @endif </div> 
      </div> 
      @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <form action="{{ route('facilited_items.update', $facilitedItem->facilited_id) }}" method="POST">
      @csrf
      @method('PUT')

      @if(!(session()->has('event_id') && session('event_id') != 0)) 
      <div class="form-group">
        <label for="event_id">Event:</label>
        <select name="event_id" class="form-control" required>
            <option value="">Select One</option>
            @foreach($events as $event)
           
                <option value="{{$event->event_id}}" @if($event->event_id == $facilitedItem->event_id) selected @endif>{{$event->event_name}}</option>
            @endforeach
        </select>
      </div>
      @else
      <input type="hidden" name="event_id" value="{{session('event_id')}}">
      @endif

      <div class="form-group">
          <label for="facilited_items">Facilited Item:</label>
          <input type="text" class="form-control" name="facilited_items" value="{{ $facilitedItem->facilited_items }}" required>
      </div>

      <!-- <div class="form-group">
          <label for="category_id">Category:</label>
          <select name="category_id" class="form-control" required>
              @foreach($categories as $category)
                  <option value="{{-- $category->id --}}" {{-- $category->id == $facilitedItem->category_id ? 'selected' : '' --}}>{{-- $category->category_name --}}</option>
              @endforeach
          </select>
      </div> -->

      <!-- <div class="form-group">
          <label for="role_id">Role:</label>
          <select name="role_id" class="form-control" required>
              @foreach($roles as $role)
                  <option value="{{-- $role->id --}}" {{-- $role->id == $facilitedItem->role_id ? 'selected' : '' --}}>{{-- $role->title --}}</option>
              @endforeach
          </select>
      </div> -->

      <button type="submit" class="btn btn-primary">Update</button>
  </form>
      
    </div><!-- End Page Title -->







<section class="section dashboard">

  <div class="row">



    <!-- Left side columns -->

    <div class="col-lg-8">

      <div class="row">



      </div>

    </div><!-- End Left side columns -->



    <!-- Right side columns -->

    <div class="col-lg-4">



    </div> 



    </div><!-- End Right side columns -->



  </div>

</section>
</main><!-- End #main -->

<!-- ======= Footer ======= -->

</main><!-- End #main -->





<!-- ======= Footer ======= -->

@include('includes.admin.footer')



   

