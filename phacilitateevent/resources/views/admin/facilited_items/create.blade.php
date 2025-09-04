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

        <section class="bg-white p-4">

        
        <form action="{{ route('facilited_items.store') }}" method="POST">
            @csrf
            <div id="facilited-items-container">
                <div class="form-row facilited-item mb-2">
                    @if(!(session()->has('event_id') && session('event_id') != 0)) 
                    <div class="col mb-3">
                        <label for="event_id">Event:</label>
                        <select name="event_id" class="form-control" required>
                            <option value="">Select One</option>
                            @foreach($events as $event)
                                <option value="{{ $event->event_id }}">{{ $event->event_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    @else
                    <input type="hidden" name="event_id" value="{{session('event_id')}}">
                    @endif


                    <div class="col">
                        <label for="facilited_items[]">Facilited Item:</label>
                        <input type="text" class="form-control" name="facilited_items[]" required>
                    </div>

                    <!-- <div class="col">
                        <label for="category_id">Category:</label>
                        <select name="category_id[]" class="form-control" required>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                            @endforeach
                        </select>
                    </div> -->
                    <!-- <div class="col">
                        <label for="role_id">Stall:</label>
                        <select name="role_id[]" class="form-control" required>
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}">{{ $role->title }}</option>
                            @endforeach
                        </select>
                    </div> -->
                    <div class="justify-content-center mt-4">
                        <button type="button" class="btn btn-danger remove-item responsive-btn">Remove</button>
                         <button type="button" id="add-item" class="btn btn-primary responsive-btn">Add Another Item</button>
            
            <button type="submit" class="btn btn-success responsive-btn">Submit</button>
                    </div>
                </div>
            </div>
           
        </form>
      </section>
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


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#add-item').click(function() {
            $('#facilited-items-container').append(`
                <div class="form-row facilited-item mb-2">
                    <div class="col">
                        <label for="facilited_items[]">Facilited Item:</label>
                        <input type="text" class="form-control" name="facilited_items[]" required>
                    </div>
                    
                    <div class="col-auto">
                        <button type="button" class="btn btn-danger mt-4 remove-item">Remove</button>
                    </div>
                </div>
            `);
        });

        $(document).on('click', '.remove-item', function() {
            $(this).closest('.facilited-item').remove();
        });
    });
</script>

</main><!-- End #main -->





<!-- ======= Footer ======= -->

@include('includes.admin.footer')



   

