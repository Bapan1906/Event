@include('includes.admin.header')
@include('includes.admin.sidebar')
<main id="main" class="main">

    <div class="pagetitle">
        <h1>Customer Edit</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Admin</a></li>
                <li class="breadcrumb-item"><a href="javascript:void(0);">User</a></li>
                <li class="breadcrumb-item active"><a href="{{ url('connect/user/customer-list') }}">Customer List</a>
                </li>
            </ol>
        </nav>
    </div>
    <section class="section">
        <div class="row">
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
            <div>
                @if (session()->has('message'))
                    <div class="alert alert-success"> {{ session('message') }} </div>
                @endif
            </div>
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        
                        <form method="POST" action="{{ route('customer.update', $customer->id) }}"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PATCH')
                            <div class="row">

                                <input type="hidden" name="reg_id" value="{{ old('reg_id', $customer->reg_id) }}">

                                <input type="hidden" name="cat_id" value="{{ old('cat_id', $customer->category_id) }}">

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="event_id">Event <span style="color:#FF0000;"> *</span></label>
                                            <select name="event_id" id="event_id" class="form-control">
                                                <option value="">Select One</option>
                                                @foreach($events as $event)
                                                <option value="{{$event->event_id}}" @if($event->event_id == $customer->event_id) selected @endif>{{$event->event_name}}</option>
                                                @endforeach
                                            </select>
                                                                               
                                        <div class="text-danger" id="event_message" style="margin-top:5px;"></div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="full_name">Full Name <span style="color:#FF0000;"> *</span></label>
                                        <input type="text" name="full_name"
                                            value="{{ old('full_name', $customer->full_name) }}" class="form-control">
                                        @error('full_name')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>



                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="only_name">Institute <span style="color:#FF0000;"> *</span></label>
                                        <input type="text" name="institute" id="institute" class="form-control"
                                            value="{{ old('institute', $customer->institute) }}">
                                        <div class="text-danger" id="institute_message" style="margin-top:5px;"></div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="only_name">State <span style="color:#FF0000;"> *</span></label>
                                        <select class="form-control" name="state">
                                            <option value="">Select State</option>
                                            @foreach($states as $state)
    <option value="{{ $state->id }}" @if($state->id == $customer->state) selected @endif>{{ $state->state_name }}</option>
                                            @endforeach
                                        </select>
                                        <div class="text-danger" id="state_message" style="margin-top:5px;"></div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="only_name">Member </label>
                                        <select class="form-control" name="member">
                                            <option value="">Select One</option>
                                            
                                                <option value="yes" @if($customer->member == 'yes') selected @endif>Yes</option>
                                                <option value="no" @if($customer->member == 'no') selected @endif>No</option>
                                            
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="phone_no">Phone Number <span style="color:#FF0000;">
                                                *</span></label>
                                        <input type="text" name="phone_no"
                                            value="{{ old('phone_no', $customer->phone_no) }}" class="form-control">
                                        @error('phone_no')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="email">Email <span style="color:#FF0000;"> *</span></label>
                                        <input type="email" name="email"
                                            value="{{ old('email', $customer->email) }}" class="form-control">
                                        @error('email')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label>Category <span style="color:#FF0000;"> *</span></label>
                                        <select class="form-control" name="category">
                                            <option value="">Select Category</option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}"
                                                    {{ old('category', $customer->category_id) == $category->id ? 'selected' : '' }}>
                                                    {{ $category->category_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="text-danger" id="category_message" style="margin-top:5px;"></div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="accompany">Accompany </label>
                                            <select class="form-control" name="accompany">
                                                <option value="">Select One</option>
                                                
                                                    <option value="yes" @if($customer->accompany == 'yes') selected @endif>Yes</option>
                                                    <option value="no" @if($customer->accompany == 'no') selected @endif>No</option>
                                                
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="accompany_name">Accompany Name </label>

                                            <input type="text" class="form-control" id="accompany_name" name="accompany_name"
                                                value="{{old('accompany_name', $customer->accompany_name)}}">
                                            
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="accompany_name">Amount </label>

                                            <input type="number" class="form-control" id="amount" name="amount" value="{{old('amount', $customer->amount)}}">
                                            
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="accompany_name">Mode </label>

                                            <select class="form-control" name="pay_mode">
                                                <option value="">Select One</option>
                                                
                                                    <option value="cash" @if($customer->pay_mode == 'cash') selected @endif>Cash</option>
                                                    <option value="bank_transfer" @if($customer->pay_mode == 'bank_transfer') selected @endif>Bank Transfer</option>

                                                    <option value="upi" @if($customer->pay_mode == 'upi') selected @endif>UPI</option>
                                                
                                            </select>
                                            
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="accompany_name">Ref No </label>

                                            <input type="number" class="form-control" name="ref_no" value="{{old('ref_no', $customer->ref_no)}}">
                                                
                                            
                                        </div>
                                    </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="address">Address <span style="color:#FF0000;"> *</span></label>
                                        <input type="text" name="address"
                                            value="{{ old('address', $customer->address) }}" class="form-control">
                                        @error('address')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                

                                <div class="col-md-12">
                                    <div style="display: flex; justify-content: center; margin-top: 20px;">
                                        <button type="submit" value="submit"
                                            style="border: 0px; padding: 10px; width: 120px;"
                                            class="btn btn-primary">Submit</button>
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
