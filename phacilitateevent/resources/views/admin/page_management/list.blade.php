@include('includes.admin.header')
@include('includes.admin.sidebar')

  <main id="main" class="main">

    <div class="pagetitle">
      <h1>Page Management</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="#">Admin</a></li>
          <li class="breadcrumb-item">Page</li>
          <li class="breadcrumb-item active">List</li>
        </ol>
      </nav>
    <a href="{{ route('pagemanagement.index') }}" class="btn btn-info float-right-side">Add New</a>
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
              <h5 class="card-title">Page Management</h5>
             
              <!-- Table with stripped rows -->
              <table class="table datatable" id="list-table-page">
                <thead>
                  <tr>
                    <th scope="col">Page Title</th>
                    <th scope="col">Banner Image</th>
                    <th scope="col">Status</th>
                    <th scope="col">Action</th>
                  </tr>
                </thead>
                <tbody>
                @foreach ($data as $page_management)
                  <tr>
                    <th scope="row">{{$page_management->page_title}}</th>
                  <td>  @if( $page_management->banner_image!=NULL)
                      <img src= "{{asset('/storage/uploads/page/'. $page_management->banner_image)}}" alt="" width = "50px" height="50px">
                      @endif </td>
            
                      @if($page_management->status == 1)
                    <td ><a href="{{ route('pagemanagement.changeStatus', $page_management->id) }}">Active</a></td>            
@else
<td ><a href="{{ route('pagemanagement.changeStatus', $page_management->id) }}">InActive</a></td>
@endif

<td ><a href="{{ route('pagemanagement.edit', $page_management->id) }}">Edit</a> | 
<a onclick="return confirm('Are you sure, you want to Delete this ?')" href="{{ route('pagemanagement.delete', $page_management->id) }}">Delete</a></td>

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

  <!-- ======= Footer ======= -->
  @include('includes.admin.footer')