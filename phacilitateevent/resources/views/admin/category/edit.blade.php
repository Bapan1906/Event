@include('includes.admin.header')
@include('includes.admin.sidebar')
<main id="main" class="main">

    <div class="pagetitle">
        <h1>Category Management</h1>
        <nav>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="#">Admin</a></li>
              <li class="breadcrumb-item active">Category Management</li>
            </ol>
        </nav>

            <div class="col-md-12"> 
            <div class="flash-message"> 
              @if ($errors->any()) 
              <ul class="alert alert-danger">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li> 
                @endforeach 
              </ul>
              @endif 
            </div> 
          </div> 
    </div>


    <section class="section">
      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-body">
                <form action="{{ route('category.update', $category->id) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        
                        
                        <div class="form-group">
                            <div style = "margin-left: 4px; margin-bottom: 2px;">
                                <label>Category Title</label>
                                <span class="text-danger">*</span>
                            </div>
                            <input type="text" class="form-control" name="title" value="{{ $category->category_name}}" required>
                            <span class="invalid-feedback" role="alert">
                                <strong></strong>
                            </span>
                                                
                        </div>

                        <div class="form-group" style = "margin-top : 7px">
                            <div style = "margin-left: 4px; margin-bottom: 2px;">
                                <label>Status</label>
                                <span class="text-danger">*</span>
                            </div>
                            <input type="radio"  name="status" value="0" @if($category->status==0) checked="checked" @endif>
                              <label for="html">In-Active</label>
                              <input type="radio"  name="status" value="1" @if($category->status==1) checked="checked" @endif>
                              <label for="active">Active</label>
                            <span class="invalid-feedback" role="alert">
                                <strong></strong>
                            </span>
                           
                           
                        </div>
                       
                        
                       
                        <div class="col-md-12">
                            <div style = "display: flex; justify-content: center; margin-top: 14px;">
                                <button class="btn btn-primary" type="submit" value = "submit" style = "border: 0px; padding: 10px;
                                width: 120px;">   Submit  </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
          </div>
        </div>
      </div>
    </section>

    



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
 




