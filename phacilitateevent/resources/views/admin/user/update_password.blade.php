@include('includes.admin.header')
@include('includes.admin.sidebar')
<main id="main" class="main">

    <div class="pagetitle">
      <h1>Update Password</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="#">Admin</a></li>
          <li class="breadcrumb-item active">Update Pssword</li>
        </ol>
      </nav>
      <div>
        @if (session()->has('message'))
            <div class="alert alert-success">
                {{ session('message') }}
            </div>
        @endif
<form method="POST" action="{{ route('update-password') }}">
    @csrf

    <!-- Current Password -->
    <div class="form-group">
        <label for="current_password">Current Password</label>
        <input type="password" name="current_password" class="form-control" required>
    </div>

    <!-- New Password -->
    <div class="form-group">
        <label for="new_password">New Password</label>
        <input type="password" name="new_password" class="form-control" required>
    </div>

    <!-- Confirm New Password -->
    <div class="form-group">
        <label for="new_password_confirmation">Confirm New Password</label>
        <input type="password" name="new_password_confirmation" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-primary">Update Password</button>
</form>
</div><!-- End Page Title -->



<section class="section dashboard">
  <div class="row">

    <!-- Left side columns -->
    <div class="col-lg-8">
      <div class="row">

      </div>
    </div><!-- End Left side columns -->

    <!-- Right side columns -->
    <div class="col-lg-4">

    </div> 

    </div><!-- End Right side columns -->

  </div>
</section>

</main><!-- End #main -->


<!-- ======= Footer ======= -->
@include('includes.admin.footer')
