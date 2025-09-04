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
                        {{-- <form method="POST" action="{{ route('customer.update', $customer->id) }}" enctype="multipart/form-data">
                            @csrf
                            @method('PATCH')
                            <div class="row">

                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="full_name">Full Name <span style="color:#FF0000;"> *</span></label>
                                    <input type="text" name="full_name" value="{{ old('full_name', $customer->full_name) }}" class="form-control">
                                    @error('full_name')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="phone_no">Phone Number <span style="color:#FF0000;"> *</span></label>
                                    <input type="text" name="phone_no" value="{{ old('phone_no', $customer->phone_no) }}" class="form-control" >
                                    @error('phone_no')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="email">Email <span style="color:#FF0000;"> *</span></label>
                                    <input type="email" name="email" value="{{ old('email', $customer->email) }}" class="form-control" >
                                    @error('email')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="document_type">Document Type <span style="color:#FF0000;"> *</span></label>
                                    <select name="document_type" class="form-control form-select" >
                                    <option value="">Select One</option>
                                    <option value="aadhaar" {{ old('document_type', $customer->document_type) === 'aadhaar' ? 'selected' : ''
                                        }}>Aadhaar Card</option>
                                        <option value="voter" {{ old('document_type', $customer->document_type) === 'voter' ? 'selected' : ''
                                        }}>Voter
                                        Card</option>
                                    <option value="passport" {{ old('document_type', $customer->document_type) === 'passport' ? 'selected' : ''
                                    }}>Passport</option>
                                    <option value="pan" {{ old('document_type', $customer->document_type) === 'pan' ? 'selected' : '' }}>Pan Card
                                        </option>
                                        </select>
                                        @error('document_type')
                                        <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-3"> <label for="document_url">Document Image</label> @if ($customer->document_url != '')
                                    <a href="{{ url('public/storage/uploads/customer/'.$customer->document_url) }}" target="_blank">
                                    <img src="{{ asset('storage/uploads/customer/'.$customer->document_url) }}" width="120" height="100">
                                    </a>
                                    @else
                                    No Image Found
                                    @endif
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="document_url">Document File</label>
                                    <input type="file" name="document_url" class="form-control">
                                    @error('document_url')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="address">Address <span style="color:#FF0000;"> *</span></label>
                                    <input type="text" name="address" value="{{ old('address', $customer->address) }}" class="form-control">
                                    @error('address')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div style="display: flex; justify-content: center; margin-top: 20px;"> 
                                    <button type="submit" value="submit" style="border: 0px; padding: 10px; width: 120px;" class="btn btn-primary">Submit</button>
                                </div>
                            </div>
                            </div>
                        </form> --}}
                        <form method="POST" action="{{ route('customer.update', $customer->id) }}"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PATCH')
                            <div class="row">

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
                                        <label for="address">Address <span style="color:#FF0000;"> *</span></label>
                                        <input type="text" name="address"
                                            value="{{ old('address', $customer->address) }}" class="form-control">
                                        @error('address')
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
