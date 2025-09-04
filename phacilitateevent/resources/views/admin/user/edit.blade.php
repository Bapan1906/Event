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
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('user.update', $user->id)  }}" method="post" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row">

                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="only_name">Event <span style="color:#FF0000;"> *</span></label>
                                        <select name="event_id" id="event_id" class="form-control">
                                            <option value="">Select One</option>
                                            @foreach($events as $event)
                                            <option value="{{$event->event_id}}" @if($event->event_id == $user->event_id) selected @endif>{{$event->event_name}}</option>
                                            @endforeach
                                        </select>
                                                                            
                                    <div class="text-danger" id="event_message" style="margin-top:5px;"></div>
                                </div>
                            </div>
                        
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <div style = "margin-left: 4px;margin-bottom: 2px;">

                                    <label>User Type <span class="text-danger">*</span></label>
                                    
                                </div>
                                <select name="role_id" class="form-control form-select">
                                @if(request()->session()->get('role_id') == '92d4e506-586b-11ee-b0ba-505bc2e0fcfe')
                                    @if(!empty($allRoles))
                                            <option value="">Select One</option>
                                        @foreach($allRoles as $roles)
                                        <option value="{{ $roles->id}}" @if($roles->id == $user->role_id) selected @endif>{{ $roles->title }}</option>
                                        @endforeach
                                    @else
                                        <option value="">Select One</option>    
                                    @endif
                                @else
                                <option value="">Select One</option>
                                <option value="1" @if ($user->role_id == '1') selected @endif>Seller Agent</option>
                                <option value="2" @if ($user->role_id == '2') selected @endif>Buy Agent</option>

                                @endif
                                </select>
                                <span class="invalid-feedback" role="alert">
                                    <strong></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group  mb-3">
                                <div style = "margin-left: 4px;margin-bottom: 2px;">
                                    <label>Name <span class="text-danger">*</span></label>
                                </div>
                                <input type="text" class="form-control" name="name" value="{{ $user->name}}"  required>
                                    <span class="invalid-feedback" role="alert">
                                        <strong></strong>
                                    </span>
                            
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group  mb-3">
                                <div style = "margin-left: 4px;margin-bottom: 2px;">

                                    <label>Email <span class="text-danger">*</span></label>
                                    
                                </div>
                                <input type="email" class="form-control" name="email" value="{{ $user->email}}"  required>
                                    <span class="invalid-feedback" role="alert">
                                        <strong></strong>
                                    </span>
                            
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group  mb-3">
                                <div style = "margin-left: 4px;margin-bottom: 2px;">

                                    <label>Phone No <span class="text-danger">*</span></label>
                                    
                                </div>
                                <input type="text" class="form-control" name="phone_number" value="{{ $user->phone_number}}"  required>
                                    <span class="invalid-feedback" role="alert">
                                        <strong></strong>
                                    </span>
                            
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group  mb-3">
                                <div style = "margin-left: 4px;margin-bottom: 2px;">

                                    <label>Address <span class="text-danger">*</span></label>
                                    
                                </div>
                                <textarea name="address" class="form-control" required>{{ $user->address}}</textarea>
                                    <span class="invalid-feedback" role="alert">
                                        <strong></strong>
                                    </span>
                            
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group  mb-3">
                                <div style = "margin-left: 4px;margin-bottom: 2px;">

                                    <label>Document Type <span class="text-danger">*</span></label>
                                    
                                </div>
                                <select name="document_type" class="form-control form-select">
                                <option values="Pan Card" @if($user->document_type=='Pan Card') selected="selected" @endif>  Pan Card  </option>
                                <option values="Adhaar Card" @if($user->document_type=='Adhaar Card') selected="selected" @endif>  Adhaar Card  </option>
                                <option values="Voter Id" @if($user->document_type=='Voter Id') selected="selected" @endif>  VoterId </option>
                                <option values="Driving License" @if($user->document_type=='Driving License') selected="selected" @endif>  Driving License  </option>

                                </select>
                                    <span class="invalid-feedback" role="alert">
                                        <strong></strong>
                                    </span>
                            
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group  mb-3">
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
                        </div>
                        <div class="col-md-6">
                            <div class="form-group  mb-3">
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
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <div style="margin-left: 4px; margin-bottom: 2px;">
                                    <label>
                                        <input type="checkbox" name="is_admin" value="1" {{ $user->is_admin ? 'checked' : '' }}>
                                        Check if you want to add this user as Admin
                                    </label>
                                </div>

                                <span class="invalid-feedback d-block" role="alert">
                                    <strong></strong>
                                </span>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div style = "display: flex;
                                justify-content: center;
                                margin-top: 14px;">
                                <button type="submit" value = "submit" style = "border: 0px;
                                padding: 10px;
                                width: 120px;"  class="btn btn-primary">   Submit  </button>
                            </div>
                        </div>
                        </div>
                    </form>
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
 




