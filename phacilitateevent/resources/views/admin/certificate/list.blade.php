@include('includes.admin.header')
@include('includes.admin.sidebar')

<main id="main" class="main">

    <div class="pagetitle">
    <span style="float:right;">
      <a href="{{ route('certificate.add') }}" class="btn btn-primary float-right-side"><i class="fa fa-plus" aria-hidden="true" data-bs-toggle="tooltip" title="Add New"></i></a>
    </span>
        <h1>Certificate Management</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Admin</a></li>
                <li class="breadcrumb-item">Certificate</li>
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
                                    <th scope="col">Title</th>
                                    <th scope="col">Signature Name</th>
                                    <th scope="col">Signature Position</th>
                                    <th scope="col">Address</th>
                                    
                                    <th scope="col">Status</th>
                                    <th scope="col">Action</th>
                                    
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $cert)
                                    <tr>

                                        <td>
                                            @if ($cert->name != '')
                                                {{ $cert->name }}
                                            @endif
                                        </td>

                                        <td>
                                            @if ($cert->title != '')
                                                {{ $cert->title }}
                                            @endif
                                        </td>

                                        <td>
                                            @if ($cert->signature_name != '')
                                                {{ $cert->signature_name }}
                                            @endif
                                        </td>

                                        <td>
                                            @if ($cert->signature_position != '')
                                                {{ $cert->signature_position }}
                                            @endif
                                        </td>


                                        <td>{{ $cert->address }}</td>

                                      
                                       
                                        <td>
                                            <button
                                                class="btn btn-{{ $cert->status == 1 ? 'success' : 'danger' }} status-toggle btn-sm"
                                                data-cert-id="{{ $cert->id }}"
                                                data-status="{{ $cert->status }}">
                                                {{ $cert->status == 1 ? 'Active' : 'Inactive' }}
                                            </button>
                                        </td>
                                        


                                        <td>

                                            <a href="{{ route('certificate.edit', $cert->id) }}" class="text-secondary"><i
                                                    class="bi bi-pen"></i></a> |

                                                    <form id="deleteForm{{ $cert->id }}" action="{{ route('certificate.delete', $cert->id) }}" method="POST" style="display: none;">  
                                                    @csrf
                                                    </form>
                                                    <a class="text-danger" href="#"
                                                        onclick="event.preventDefault(); 
                                                                var confirmDelete = confirm('Are you sure you want to delete this certificate?');
                                                                if (confirmDelete) {
                                                                    var form = document.getElementById('deleteForm{{ $cert->id }}');
                                                                    if (form) {
                                                                        form.submit();
                                                                    } else {
                                                                        console.error('Form element not found for order ID: {{ $cert->id }}');
                                                                    }
                                                                }">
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
            // Get the certificate ID from the button's data attribute
            const certificateId = $(this).data('cert-id');
            const currentStatus = $(this).data('status');

            // Make an AJAX request to update the certificate status
            $.ajax({
                method: 'POST',
                url: '{{ route('certificate.toggleStatus') }}', // Update with your route
                data: {
                    '_token': '{{ csrf_token() }}',
                    'cert_id': certificateId,
                    'current_status': currentStatus
                },
                success: function(response) {
                    
                    // Update the button text and class based on the response
                    if (response.status == 1) {
                      
                        $(`.status-toggle[data-cert-id=${certificateId}]`)
                            .text('Active')
                            .removeClass('btn-danger')
                            .addClass('btn-success');
                    } else {
            
                        $(`.status-toggle[data-cert-id=${certificateId}]`)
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
