@include('includes.admin.header')

@include('includes.admin.sidebar')



<main id="main" class="main">
    <div class="pagetitle">
        <h1>Site Settings</h1>
        <nav>

            <ol class="breadcrumb">

                <li class="breadcrumb-item"><a href="#">Home</a></li>

                <li class="breadcrumb-item active">Site Settings</li>

            </ol>

        </nav>



        <form action="{{ route('sitesettings.edit') }}" method="post" enctype="multipart/form-data" class="card p-3">

            @csrf

            <div class="row">
            <div class="col-lg-6">
                <div class="form-group" style="margin-top : 7px">
                    <div style="    margin-left: 4px; margin-bottom: 2px;">
                        <label>Site Logo</label>
                    </div>
                    <img src="{{ asset('/storage/uploads/' . @$data->sitelogo) }}" alt="" class="sitelogo">
                    <input type="file" class="form-control" name="sitelogo" value="{{ @$data->sitelogo }}" accept="image/png">
                        <span class="text-danger"> Image Size must be less than 2 MB</span>
                        <span class="invalid-feedback" role="alert">
                        <strong></strong>
                    </span>
                </div>
            </div>
        </div>
        <div class="row">
                <div class="col-lg-3">
                    <div class="form-group" style="margin-top : 7px">
                        <div style="    margin-left: 4px; margin-bottom: 2px;">
                            <label>Site name</label>
                        </div>
                        <input type="text" class="form-control" name="sitename" value="{{ @$data->sitename }}">
                        <span class="invalid-feedback" role="alert">
                            <strong></strong>
                        </span>
                    </div>
                </div>
            <div class="col-lg-3">
            <div class="form-group" style="margin-top : 7px">
                <div style="    margin-left: 4px; margin-bottom: 2px;">
                    <label>Admin Phone</label>
                </div>
                <input type="text" class="form-control" name="admin_phone" value="{{ @$data->admin_phone }}">
                <span class="invalid-feedback" role="alert">
                    <strong></strong>
                </span>
            </div>
        </div>
    <div class="col-lg-6">
            <div class="form-group" style="margin-top : 7px">
                <div style="    margin-left: 4px;  margin-bottom: 2px;">
                    <label>Admin Email</label>
                </div>
                <input type="text" class="form-control" name="admin_email" value="{{ @$data->admin_email }}">
                <span class="invalid-feedback" role="alert">
                    <strong></strong>
                </span>
            </div>
        </div>
    </div>
    <div style="display: flex; justify-content: center; margin-top: 14px;">
        <button type="submit" value="submit" style="border: 0px; padding: 10px; width: 120px; border-radius: 5px; background-color: navy; color: white;">
            Submit
        </button>
    </div>
    </div>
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

