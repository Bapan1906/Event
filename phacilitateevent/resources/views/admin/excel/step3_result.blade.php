@include('includes.admin.header')

@include('includes.admin.sidebar')
<main id="main" class="main">



    <div class="pagetitle">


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
                        <h5 class="card-title">Customer Management</h5>
                        @if (isset($importedEntries) && $importedEntries > 0)
                            <p>{{ $importedEntries }} entries imported successfully.</p>
                            @if (isset($skippedEntries) && $skippedEntries > 0)
                                <div class="alert alert-warning">
                                    <p>{{ $skippedEntries }} entries skipped:</p>
                                    
                                </div>
                            @endif

                            <table class="table table-bordered table-hover datatable" id="list-table-page">
                                <thead>
                                    <tr>
                                        <th>Skipped Emails</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($skippedEmails as $email)
                                        <tr>
                                            <td>{{ $email }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            <table class="table table-bordered table-hover datatable" id="list-table-page">
                                <thead>
                                    <tr>
                                        <th>Full Name</th>
                                        <th>Phone Number</th>
                                        <th>Customer Email</th>
                                        <th>Address</th>
                                        <th>Category Name</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($importedData as $row)
                                        <tr>
                                            <td>{{ $row['full_name'] }}</td>
                                            <td>{{ $row['phone_no'] }}</td>
                                            <td>{{ $row['customer_email'] }}</td>
                                            <td>{{ $row['address'] }}</td>
                                            <td>{{ $row['category'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                        <div class="alert alert-warning">
                            <p>No entries imported.</p>
                            <p>
                                @foreach ($logs as $log)
                                    <li>{{ $log }}</li>
                                @endforeach

                            </p>
                        </div>
                            
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

</main><!-- End #main -->
@include('includes.admin.footer')
