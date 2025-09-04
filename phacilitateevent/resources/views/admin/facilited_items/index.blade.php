@include('includes.admin.header')

@include('includes.admin.sidebar')
<main id="main" class="main">

    <span style="float:right;">
        @if (session('title') === 'Buy Agent' || session('title') === 'Employee')
            <a href="{{ route('landparchase.create') }}" class="btn btn-info ml-auto">Add New</a>
        @endif
        </div>
    </span>
    <div class="pagetitle">
        <span style="float:right;">
            <a href="{{ route('facilited_items.create') }}" class="btn btn-primary float-right-side"><i class="fa fa-plus" aria-hidden="true" data-bs-toggle="tooltip" title="Add New"></i></a>
          </span>
        <h1>Facilitated Management</h1>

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
                            <table class="table datatable table-hover" id="list-table-page">
                                <thead>
                                    <tr>
                                        <th>Event Name</th>
                                        <th>Facilited Item</th>
                                        <!-- 
                                        <th>Store</th> -->
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($facilitedItems as $item)
                                        <tr>
                                            <td>{{ $item->event->event_name ?? 'No Event' }}</td>
                                            <td>{{ $item->facilited_items }}</td>
                                            <!-- <td>{{-- $item->category->category_name --}}</td>
                                            <td>{{-- $item->role->title --}}</td> -->
                                            <td>
                                                <div class="d-inline-block">
                                                    <a href="{{ route('facilited_items.edit', $item->facilited_id) }}" class="text-secondary">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                </div>
                                                <div class="d-inline-block">
                                                    <form id="delete-form-{{ $item->facilited_id }}" action="{{ route('facilited_items.delete', $item->facilited_id) }}" method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" style="background:none;border:none;padding:0;margin:0;" onclick="confirmDelete(event, {{ $item->facilited_id }})">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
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
