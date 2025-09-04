@include('includes.admin.header')

@include('includes.admin.sidebar')
<main id="main" class="main">

    <span style="float:right;">
            <a href="{{ route('landparchase.create') }}" class="btn btn-info ml-auto">Add New</a>
        
        </div>
    </span>
    <div class="pagetitle">
        <span style="float:right;">
            <a href="{{ route('facilited_items.create') }}" class="btn btn-primary float-right-side"><i class="fa fa-plus" aria-hidden="true" data-bs-toggle="tooltip" title="Add New"></i></a>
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
                            /////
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
</script>
@include('includes.admin.footer')
