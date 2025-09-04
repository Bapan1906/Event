@include('includes.admin.header')
@include('includes.admin.sidebar')
<main id="main" class="main">

    <div class="pagetitle">
      <h1>User Management</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="#">Admin</a></li>
          <li class="breadcrumb-item active">User Management</li>
        </ol>
      </nav>

      <form action="{{ route('user.update', $user->id)  }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group" style="margin-top : 7px">
            <div style = "margin-left: 4px;margin-bottom: 2px;">

                <label>User Type</label>
                
            </div>
            <select name="role_id" class="form-group">
            <option values="8d04c145-586e-11ee-b0ba-505bc2e0fcfe" @if($user->role_id=="8d04c145-586e-11ee-b0ba-505bc2e0fcfe") selected="selected" @endif>  Manager  </option>
            <option values="8d04d6df-586e-11ee-b0ba-505bc2e0fcfe"  @if($user->role_id=="8d04d6df-586e-11ee-b0ba-505bc2e0fcfe") selected="selected" @endif>  Seller Agent  </option>
            <option values="a0a6ae76-586e-11ee-b0ba-505bc2e0fcfe"  @if($user->role_id=="a0a6ae76-586e-11ee-b0ba-505bc2e0fcfe") selected="selected" @endif>  Buy Agent  </option>
            <option values="a0a6ba27-586e-11ee-b0ba-505bc2e0fcfe"  @if($user->role_id=="a0a6ba27-586e-11ee-b0ba-505bc2e0fcfe") selected="selected" @endif>  Employee  </option>

            </select>
                <span class="invalid-feedback" role="alert">
                    <strong></strong>
                </span>
          
        </div>

        <div class="form-group" style = "margin-top : 7px">
            <div style = "margin-left: 4px;margin-bottom: 2px;">

                <label>Name</label>
                
            </div>
            <input type="text" class="form-control" name="name" value="{{ $user->name}}"  required>
                <span class="invalid-feedback" role="alert">
                    <strong></strong>
                </span>
          
        </div>
        <div class="form-group" style = "margin-top : 7px">
            <div style = "margin-left: 4px;margin-bottom: 2px;">

                <label>Email</label>
                
            </div>
            <input type="email" class="form-control" name="email" value="{{ $user->email}}"  required>
                <span class="invalid-feedback" role="alert">
                    <strong></strong>
                </span>
          
        </div>
        <div class="form-group" style = "margin-top : 7px">
            <div style = "margin-left: 4px;margin-bottom: 2px;">

                <label>Phone No</label>
                
            </div>
            <input type="text" class="form-control" name="phone_number" value="{{ $user->phone_number}}"  required>
                <span class="invalid-feedback" role="alert">
                    <strong></strong>
                </span>
          
        </div>
        <div class="form-group" style = "margin-top : 7px">
            <div style = "margin-left: 4px;margin-bottom: 2px;">

                <label>Address</label>
                
            </div>
            <textarea name="address"  required>{{ $user->address}}</textarea>
                <span class="invalid-feedback" role="alert">
                    <strong></strong>
                </span>
          
        </div>

        <div class="form-group" style = "margin-top : 7px">
            <div style = "margin-left: 4px;margin-bottom: 2px;">

                <label>Document Type</label>
                
            </div>
            <select name="document_type" class="form-group">
            <option values="Pan Card" @if($user->document_type=='Pan Card') selected="selected" @endif>  Pan Card  </option>
            <option values="Adhaar Card" @if($user->document_type=='Adhaar Card') selected="selected" @endif>  Adhaar Card  </option>
            <option values="Voter Id" @if($user->document_type=='Voter Id') selected="selected" @endif>  VoterId </option>
            <option values="Driving License" @if($user->document_type=='Driving License') selected="selected" @endif>  Driving License  </option>

            </select>
                <span class="invalid-feedback" role="alert">
                    <strong></strong>
                </span>
          
        </div>

            <div class="form-group" style = "margin-top : 7px">
                <div style = "margin-left: 4px;margin-bottom: 2px;">

                    <label>Document</label>
                    <span class="text-danger">* Document Size must be less than 2 MB</span>
                </div>
                <input type="file" class="form-control" name="document_url" accept="image/*" >
                    <span class="invalid-feedback" role="alert">
                        <strong></strong>
                    </span>
                  <a href="{{asset('/storage/uploads/user/'. $user->document_url)}}" target="_blank">Document</a>

            </div>

            <div class="form-group" style = "margin-top : 7px">
                <div style = "margin-left: 4px; margin-bottom: 2px;">
                    <label>Status</label>
                    <span class="text-danger">*</span>
                </div>
                <input type="radio"  name="status" value="0" @if($user->status==0) checked="checked" @endif>
                <label for="html">In-Active</label>
                 <input type="radio"  name="status" @if($user->status==1) checked="checked" @endif  value="1">
                 <label for="active">Active</label>
                    <span class="invalid-feedback" role="alert">
                        <strong></strong>
                    </span>
                
            </div>
        <div style = "display: flex;
            justify-content: center;
            margin-top: 14px;">
            <button type="submit" value = "submit" style = "border: 0px;
            padding: 10px;
            width: 120px;
            border-radius: 5px;
            background-color: navy;
            color: white;" >   Submit  </button>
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
 




