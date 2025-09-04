@include('includes.admin.header')
@include('includes.admin.sidebar')

<main id="main" class="main">

    <div class="pagetitle">
        <span style="float:right;">
            <a href="{{ route('user.add.index') }}" class="btn btn-primary float-right-side"><i class="fa fa-plus" aria-hidden="true" data-bs-toggle="tooltip" title="Add New"></i></a>
        </span>
        <h1>User Management</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Admin</a></li>
                <li class="breadcrumb-item">User</li>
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
                                        <th scope="col">Email</th>
                                        <th scope="col">Employee ID</th>
                                        <th scope="col">Phone</th>
                                        <th scope="col">Address</th>
                                        <th scope="col">Role</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Action</th>
                                        <th scope="col">Voucher</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data as $user)
                                        <tr>
                                            <td>
                                                @if ($user->name != '')
                                                    {{ $user->name }}
                                                @endif
                                            </td>
                                            <td>
                                                @if ($user->email != '')
                                                    {{ $user->email }}
                                                @endif
                                            </td>
                                            <td>
                                                @if ($user->employeeID != '')
                                                    {{ $user->employeeID }}
                                                @endif
                                            </td>
                                            <td>
                                                @if ($user->phone_number != '')
                                                    {{ $user->phone_number }}
                                                @endif
                                            </td>
                                            <td>{{ $user->address }}</td>
                                            <td>{{ $user->title }}</td>
                                            <td>
                                                <button
                                                    class="btn btn-{{ $user->status == 1 ? 'success' : 'danger' }} status-toggle btn-sm"
                                                    data-user-id="{{ $user->id }}"
                                                    data-status="{{ $user->status }}">
                                                    {{ $user->status == 1 ? 'Active' : 'Inactive' }}
                                                </button>
                                            </td>
                                            <td>
                                                <a href="{{ route('user.edit', $user->id) }}" class="text-secondary"><i class="bi bi-pen"></i></a> |
                                                <form action="{{ route('user.delete', $user->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure, you want to Delete this ?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-danger border-0 bg-transparent p-0"><i class="bi bi-trash"></i></button>
                                                </form>
                                            </td>
                                            <td>
                                                @if ($user->title === 'Seller Agent')
                                                    <a href="#" class="text-info" data-toggle="modal" data-target="#voucherModal_{{ $user->id }}"><i class="bi bi-receipt"></i></a>
                                                @endif
                                            </td>
                                        </tr>
                                        <div class="modal fade" id="voucherModal_{{ $user->id }}" tabindex="-1" role="dialog" aria-labelledby="voucherModalLabel" aria-hidden="true">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="voucherModalLabel">Select Date Range</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">×</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <!-- Form to set the month and year range -->
                                                        <form action="{{ route('voucher.show', $user->id) }}" method="GET" target="_blank">
                                                            @csrf
                                                            <div class="form-group">
                                                                <div class="input-group">
                                                                    <select class="form-control" name="start_month">
                                                                        <option value="1">January</option>
                                                                        <option value="2">February</option>
                                                                        <option value="3">March</option>
                                                                        <option value="4">April</option>
                                                                        <option value="5">May</option>
                                                                        <option value="6">June</option>
                                                                        <option value="7">July</option>
                                                                        <option value="8">August</option>
                                                                        <option value="9">September</option>
                                                                        <option value="10">October</option>
                                                                        <option value="11">November</option>
                                                                        <option value="12">December</option>
                                                                    </select>
                                                                    <!-- Year Dropdown for Start Date -->
                                                                    <select class="form-control" name="start_year">
                                                                        @php
                                                                            $currentYear = date('Y');
                                                                        @endphp
                                                                        @for ($i = $currentYear; $i >= $currentYear - 10; $i--)
                                                                            <option value="{{ $i }}">{{ $i }}</option>
                                                                        @endfor
                                                                    </select>
                                                                    <div class="input-group-prepend" style="margin-left:10px ; margin-right:10px">
                                                                        <span class="input-group-text">to</span>
                                                                    </div>
                                                                    <!-- Month Dropdown for End Date -->
                                                                    <select class="form-control" name="end_month">
                                                                        <option value="1">January</option>
                                                                        <option value="2">February</option>
                                                                        <option value="3">March</option>
                                                                        <option value="4">April</option>
                                                                        <option value="5">May</option>
                                                                        <option value="6">June</option>
                                                                        <option value="7">July</option>
                                                                        <option value="8">August</option>
                                                                        <option value="9">September</option>
                                                                        <option value="10">October</option>
                                                                        <option value="11">November</option>
                                                                        <option value="12">December</option>
                                                                    </select>
                                                                    <select class="form-control" name="end_year">
                                                                        @for ($i = $currentYear; $i >= $currentYear - 10; $i--)
                                                                            <option value="{{ $i }}">{{ $i }}</option>
                                                                        @endfor
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <button type="submit" style="margin-top:10px" class="btn btn-primary">Submit</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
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
    $(document).ready(function() {
        $('.status-toggle').click(function() {
            const userId = $(this).data('user-id');
            const currentStatus = $(this).data('status');

            $.ajax({
                method: 'POST',
                url: '{{ route('user.toggleStatus') }}',
                data: {
                    '_token': '{{ csrf_token() }}',
                    'user_id': userId,
                    'current_status': currentStatus
                },
                success: function(response) {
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