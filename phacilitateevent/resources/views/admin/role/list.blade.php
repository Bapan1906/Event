@include('includes.admin.header')
@include('includes.admin.sidebar')

<main id="main" class="main">

    <div class="pagetitle">
    <span style="float:right;">
      <a href="{{ route('role.add.index') }}" class="btn btn-primary float-right-side"><i class="fa fa-plus" aria-hidden="true" data-bs-toggle="tooltip" title="Add New"></i></a>
    </span>
        <h1>Role Management</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Admin</a></li>
                <li class="breadcrumb-item">Role</li>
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
                
                    @if (session()->has('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif
                </div>
                

                <div class="card">
                    <div class="card-body">
                        
                        <div class="">
                            <!-- Table with stripped rows -->
                            <table class="table datatable table-hover" id="list-table-page">
                                <thead>
                                    <tr>
                                        <th scope="col">Name</th>
                                        <th scope="col">Status</th>
                                        
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data as $role)
                                        <tr>
                                            <td>
                                                @if ($role->title != '')
                                                    {{ $role->title }}
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('role.edit', $role->id) }}" class="text-secondary"><i
                                                        class="bi bi-pen"></i></a> |
                                                <!-- <a onclick="return confirm('Are you sure, you want to Delete this ?')"
                                                    class="text-danger" href="javascript:void(0)"><i
                                                        class="bi bi-trash"></i></a> -->
                                                <a onclick="return confirm('Are you sure, you want to Delete this ?')"
                                                    class="text-danger" href="{{ route('role.delete', $role->id) }}">
                                                    <i class="bi bi-trash"></i>
                                                </a> 
                                            </td>
                                        
                                            
                                        </tr>
                                        
                                    @endforeach
                                </tbody>
                            </table>
                            <!-- End Table with stripped rows -->
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

</main><!-- End #main -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script> -->

<script>
    var deleteLinks = document.querySelectorAll('.delete');

    for (var i = 0; i < deleteLinks.length; i++) {
        deleteLinks[i].addEventListener('click', function(event) {
            event.preventDefault();

            var choice = confirm(this.getAttribute('data-confirm'));

            if (choice) {
                window.location.href = this.getAttribute('href');
            }
        });
    }
</script>
<script>
    $(document).ready(function() {
        $('.status-toggle').click(function() {
            // Get the user ID from the button's data attribute
            const userId = $(this).data('user-id');
            const currentStatus = $(this).data('status');

            // Make an AJAX request to update the user status
            $.ajax({
                method: 'POST',
                url: '{{ route('user.toggleStatus') }}', // Update with your route
                data: {
                    '_token': '{{ csrf_token() }}',
                    'user_id': userId,
                    'current_status': currentStatus
                },
                success: function(response) {
                    // Update the button text and class based on the response
                    if (response.status) {
                        $(`.status-toggle[data-user-id=${userId}]`)
                            .text('Active')
                            .removeClass('btn-danger')
                            .addClass('btn-success');
                    } else {
                        $(`.status-toggle[data-user-id=${userId}]`)
                            .text('Inactive')
                            .removeClass('btn-success')
                            .addClass('btn-danger');
                    }
                },
                error: function() {
                    alert('An error occurred while updating the status.');
                }
            });
        });
    });
</script>
<!-- ======= Footer ======= -->
@include('includes.admin.footer')
