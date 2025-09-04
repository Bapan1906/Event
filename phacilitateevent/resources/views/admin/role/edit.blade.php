@include('includes.admin.header')
@include('includes.admin.sidebar')
<main id="main" class="main">

    <div class="pagetitle">
        <h1>Role Management</h1>
        <nav>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="#">Admin</a></li>
              <li class="breadcrumb-item active">Role Management</li>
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
                <form action="{{ route('role.update', $role->id) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        
                        <div class="col-md-12">
                            <div class="form-group  mb-3">
                                <div style = "margin-left: 4px;margin-bottom: 2px;">

                                    <label>Name <span class="text-danger">*</span></label>
                                    
                                </div>
                                <input type="text" class="form-control" name="name" value="{{ $role->title}}"  required>
                                <span class="invalid-feedback" role="alert">
                                    <strong></strong>
                                </span>
                            
                            </div>
                            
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
 




