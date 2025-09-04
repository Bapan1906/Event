@include('includes.admin.header')
@include('includes.admin.sidebar')

  <main id="main" class="main">

    <span style="float:right;">
        
        <a href="{{ route('category.add.index') }}" class="btn btn-primary float-right-side">
        <i class="fa fa-plus" aria-hidden="true" data-bs-toggle="tooltip" aria-label="Add New" data-bs-original-title="Add New"></i>
        </a>

    </span>

    <div class="pagetitle">
      <h1>Category Management</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.html">Admin</a></li>
          <li class="breadcrumb-item">Category</li>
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
              <h5 class="card-title">Category Management</h5>
             
              <!-- Table with stripped rows -->
              <table class="table datatable" id="list-table-page">
                <thead>
                  <tr>
                    <th scope="col"> Title</th>
                   
                    <th scope="col">Status</th>
                    <th scope="col">Action</th>
                  </tr>
                </thead>
                <tbody>
                @foreach ($data as $section)
                  <tr>
                    <td scope="row">{{$section->category_name}}</td>
                    
                    @if($section->status == 1)
                    <td>Active</td>
                    @else
                    <td>InActive</td>
                    @endif
                    <!--  -->

                    <td>
                      
                        <a href="{{ route('category.edit', $section->id) }}"><i class="bi bi-pen"></i></a> |
                        
                        <form id="deleteForm{{ $section->id }}" action="{{ route('category.delete', $section->id) }}" method="POST" style="display: none;">  
                          @csrf
                        </form>
                          <a href="#"
                              onclick="event.preventDefault(); 
                                      var confirmDelete = confirm('Are you sure you want to delete this Category?');
                                      if (confirmDelete) {
                                          var form = document.getElementById('deleteForm{{ $section->id }}');
                                          if (form) {
                                              form.submit();
                                          } else {
                                              console.error('Form element not found for order ID: {{ $section->id }}');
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
    </section>

  </main><!-- End #main -->

  <!-- ======= Footer ======= -->
  @include('includes.admin.footer')