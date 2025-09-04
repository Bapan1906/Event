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
        <div class="col-lg-12">
          <div class="card">
            <div class="card-body">
                <form action="{{ route('user.add') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <!-- @if(!(session()->has('event_id') && session('event_id') != 0)) 
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="only_name">Event <span class="text-danger"> *</span></label>
                                    <select name="event_id" id="event_id" class="form-control">
                                        <option value="">Select One</option>
                                        @foreach($events as $event)
                                        <option value="{{$event->event_id}}">{{$event->event_name}}</option>
                                        @endforeach
                                    </select>
                                                                        
                                <div class="text-danger" id="event_message" style="margin-top:5px;"></div>
                            </div>
                        </div>
                        @endif -->

                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="event_id">Event <span class="text-danger">*</span></label>
                                <select name="event_id" id="event_id" class="form-control" 
                                        {{ session()->has('event_id') && session('event_id') > 0 ? 'readonly disabled' : '' }}>
                                    <option value="">Select One</option>
                                    @foreach($events as $event)
                                        <option value="{{ $event->event_id }}"
                                            {{ session('event_id') == $event->event_id ? 'selected' : '' }}>
                                            {{ $event->event_name }}
                                        </option>
                                    @endforeach
                                </select>

                                @if(session()->has('event_id') && session('event_id') > 0)
                                    <!-- If the select is disabled, include hidden input to still submit value -->
                                    <input type="hidden" name="event_id" value="{{ session('event_id') }}">
                                @endif

                                <div class="text-danger" id="event_message" style="margin-top:5px;"></div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group  mb-3">
                                <div style = "margin-left: 4px;margin-bottom: 2px;">

                                    <label>User Type <span class="text-danger">*</span></label>
                            
                                </div>
                        
                                <select name="role_id" class="form-control form-select">
                            
                                    @if(!empty($allRoles))
                                            <option value="">Select One</option>
                                        @foreach($allRoles as $roles)
                                            @if($roles->title !== 'Super Admin')
                                                <option value="{{ $roles->id}}">{{ $roles->title }}</option>
                                            @endif
                                        @endforeach
                                    @else
                                        <option value="">Select One</option>    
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
                                <input type="text" class="form-control" name="name" value="{{ old('name') }}">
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
                                <input type="text" class="form-control" name="email"  value="{{ old('email') }}">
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
                                <input type="text" class="form-control" name="phone_number" maxlength="10" value="{{ old('phone_number') }}">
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
                                <textarea name="address" class="form-control">{{old('address')}}</textarea>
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
                                <option value="">Select One</option>
                                <option values="Pan Card">  Pan Card  </option>
                                <option values="Adhaar Card">  Adhaar Card  </option>
                                <option values="Voter Id">  VoterId </option>
                                <option values="Driving License">  Driving License  </option>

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
                                <input type="file" class="form-control" name="document_url" accept="image/*">
                                    <span class="invalid-feedback" role="alert">
                                        <strong></strong>
                                    </span>
                                
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group  mb-3">
                                <div style = "margin-left: 4px; margin-bottom: 2px;">
                                    <label>Status</label>
                                    <!-- <span class="text-danger">*</span> -->
                                </div>
                                <input type="radio"  name="status" value="0">
                                  <label for="html">In-Active</label>
                                  <input type="radio"  name="status" checked="checked" value="1">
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
                                        <input type="checkbox" name="is_admin" value="1" {{ old('is_admin') ? 'checked' : '' }}>
                                        Check if you want to add this user as Admin
                                    </label>
                                </div>

                                @error('is_admin')
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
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
 

