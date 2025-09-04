@include('includes.admin.header')
@include('includes.admin.sidebar')

  <main id="main" class="main">

    <div class="pagetitle">
      <h1>Banner Management</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.html">Admin</a></li>
          <li class="breadcrumb-item">Banner</li>
          <li class="breadcrumb-item active">List</li>
        </ol>
      </nav>
    <a href="{{ route('banner.add.index') }}" class="btn btn-info float-right-side">Add New</a>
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
              <h5 class="card-title">Banner Management</h5>
             
              <!-- Table with stripped rows -->
              <table class="table datatable" id="list-table-page">
                <thead>
                  <tr>
                    <th scope="col">Banner Title</th>
                    <th scope="col">Image</th>
                    <th scope="col">Status</th>
                    <th scope="col">Action</th>
                  </tr>
                </thead>
                <tbody>
                @foreach ($data as $banner)
                  <tr>
                    <th scope="row">{{$banner->title}}</th>
                    <td>@if($banner->banner_image!='')
                      <img src= "{{asset('/storage/uploads/banner/'. $banner->banner_image)}}" alt="" width = "50px" height="50px">
                      @endif</td>
                  
                    @if($banner->status == 1)
                    <td ><a href="{{ route('banner.changeStatus', $banner->id) }}">Active</a>             
@else
<td ><a href="{{ route('banner.changeStatus', $banner->id) }}">InActive</a>
@endif

<td ><a href="{{ route('banner.edit', $banner->id) }}">Edit</a> | 
<a onclick="return confirm('Are you sure, you want to Delete this ?')" href="{{ route('banner.delete', $banner->id) }}">Delete</a></td>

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