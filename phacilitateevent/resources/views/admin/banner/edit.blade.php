@include('includes.admin.header')
@include('includes.admin.sidebar')
<main id="main" class="main">

    <div class="pagetitle">
      <h1>Banner Management</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="#">Admin</a></li>
          <li class="breadcrumb-item active">Banner Management</li>
        </ol>
      </nav>

      <form action="{{ route('banner.update', $banner->id) }}" method="post" enctype="multipart/form-data" >
        @csrf
        
      <div class="form-group">
                                <div style = "    margin-left: 4px;
    margin-bottom: 2px;">
                                    <label>Title</label>
                                 
                                </div>
                                <input type="text" class="form-control" name="title" value="{{$banner->title}}" >
                                    <span class="invalid-feedback" role="alert">
                                        <strong></strong>
                                    </span>
                             
                            </div>

                    

                            <div class="form-group" style = "margin-top : 7px">
                                <div style = "    margin-left: 4px;
    margin-bottom: 2px;">
                                    <label>Image</label>
                                    <span class="text-danger"> Image Size must be less than 2 MB</span>
                                </div>
                                <img src= "{{asset('/storage/uploads/banner/'. $banner->banner_image)}}" alt="" width = "50px" height="50px">
                                <input type="file" class="form-control" name="banner_image" value="{{$banner->banner_image}}" accept="image/*">
                                    <span class="invalid-feedback" role="alert">
                                        <strong></strong>
                                    </span>
                             
                            </div>


                            <div class="form-group">
                                <div style = "    margin-left: 4px;
    margin-bottom: 2px;">
                                    <label>Button Link</label>
                                 
                                </div>
                                <input type="text" class="form-control" name="button_link" value="{{$banner->button_link}}" >
                                    <span class="invalid-feedback" role="alert">
                                        <strong></strong>
                                    </span>
                             
                            </div>

                            <div class="form-group" style = "margin-top : 7px">
                                <div style = "    margin-left: 4px;
    margin-bottom: 2px;">
                                    <label>Status</label>
                                    <span class="text-danger">*</span>
                                </div>
                                <input type="radio"  name="status" value="0" @if($banner->status == 0) checked="checked" @endif >
                                  <label for="html">In-Active</label>
                                  <input type="radio"  name="status" value="1" @if($banner->status == 1) checked="checked" @endif>
                                  <label for="active">Active</label>
                                    <span class="invalid-feedback" role="alert">
                                        <strong></strong>
                                    </span>
                             
                            </div>
<div style = "    display: flex;
    justify-content: center;
    margin-top: 14px;">
                            <button type="submit" value = "submit" style = "border: 0px;
    padding: 10px;
    width: 120px;
    border-radius: 5px;
    background-color: navy;
    color: white;" >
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
 




