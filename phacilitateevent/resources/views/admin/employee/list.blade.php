@include('includes.admin.header')
@include('includes.admin.sidebar')

  <main id="main" class="main">

    <div class="pagetitle">
      <h1>Consultation Management</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.html">Admin</a></li>
          <li class="breadcrumb-item">Consultation</li>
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
              <h5 class="card-title">Consultation Management</h5>
             
              <!-- Table with stripped rows -->
              <table class="table datatable" id="list-table-page">
                <thead>
                  <tr>
                    <th scope="col">Name</th>
                    <th scope="col">Phone Number</th>
                    <th scope="col">Email</th>
                    <th scope="col">Treatments </th>
                    <th scope="col">Action</th>
                  </tr>
                </thead>
                <tbody>
                @foreach ($data as $data2)
                  <tr>
                    <th scope="row">{{$data2->name}}</th>
                    <td>{{$data2->phone_number}}</td>
                    <td>{{$data2->email}}</td>
                    <td>{{$data2->treatments}}</td>
                    <td>
                                            <a onclick="return confirm('Are you sure, you want to Delete this ?')"
                                                href="{{ route('consultation.delete', $data2->id) }}">Delete</a>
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
    </section>

  </main><!-- End #main -->

  <!-- ======= Footer ======= -->
  @include('includes.admin.footer')