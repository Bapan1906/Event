@include('includes.admin.header')
@include('includes.admin.sidebar')
<main id="main" class="main">

    <div class="pagetitle">
        <h1>Certificate Edit</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Admin</a></li>
                <li class="breadcrumb-item"><a href="javascript:void(0);">Certificate</a></li>
                <li class="breadcrumb-item active"><a href="{{ url('connect/certificate/list') }}">Certificate List</a>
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
                        
                        <form method="POST" action="{{ route('certificate.update', $certificate->id) }}"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="row">

                                <!-- <input type="hidden" name="reg_id" value="{{ old('reg_id', $certificate->reg_id) }}">

                               -->

                               @php $sessionEventId = session('event_id'); @endphp

                                @if(!$sessionEventId || $sessionEventId <= 0)
                                {{-- Show event dropdown if event_id not set or 0 --}}
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="event_id">Event <span style="color:#FF0000;"> *</span></label>
                                            <select name="event_id" id="event_id" class="form-control">
                                                <option value="">Select One</option>
                                                @foreach($events as $event)
                                                <option value="{{$event->event_id}}" @if($event->event_id == $certificate->event_id) selected @endif>{{$event->event_name}}</option>
                                                @endforeach
                                            </select>
                                                                               
                                        <div class="text-danger" id="event_message" style="margin-top:5px;"></div>
                                    </div>
                                </div>
                                @else
                                    {{-- Hidden field + optional event name display --}}
                                    <input type="hidden" name="event_id" value="{{ $sessionEventId }}">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="event_display">Event</label>
                                            <input type="text" class="form-control" value="{{ $events->firstWhere('event_id', $sessionEventId)->event_name ?? 'Selected Event' }}" readonly>
                                        </div>
                                    </div>
                                @endif

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="name">Name <span style="color:#FF0000;"> *</span></label>
                                        <input type="text" name="name" value="{{ old('name', $certificate->name) }}" class="form-control">
                                        @error('name')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="Title">Header Title <span style="color:#FF0000;"> *</span></label>
                                        <input type="text" name="title" id="title" class="form-control"
                                            value="{{ old('title', $certificate->title) }}">
                                         @error('name')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="Signature Name">Signature Name <span style="color:#FF0000;"> *</span></label>
                                        <input type="text" name="signature_name" id="signature_name" class="form-control"
                                            value="{{ old('signature_name', $certificate->signature_name) }}">
                                        @error('name')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>


                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="Signature Position">Signature Position<span style="color:#FF0000;"> *</span></label>
                                        <input type="text" name="signature_position" id="signature_position" class="form-control"
                                            value="{{ old('signature_position', $certificate->signature_position) }}">
                                        @error('name')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="Body Header">Body Header<span style="color:#FF0000;"> *</span></label>
                                        <input type="text" name="body_header" id="body_header" class="form-control"
                                            value="{{ old('body_header', $certificate->body_header) }}">
                                        @error('name')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label> Body <span style="color:#FF0000;"> *</span></label>
                                        <textarea class="form-control" name="body"
                                            id="body">{{ old('body', $certificate->body) }}</textarea>
                                        @error('name')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>


                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="address">Address <span style="color:#FF0000;"> *</span></label>
                                        
                                        <textarea class="form-control" name="address"
                                            id="address">{{ old('address', $certificate->address) }}</textarea>
                                        @error('address')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col">
                                    <label for="certificate_image">Image:</label>
                                    <input type="file" name="certificate_image" class="form-control">
                                    @if($certificate->certificate_image!='')
                                    <span><img src="{{url('/public/eventcode/template/'.$certificate->certificate_image)}}" width="50" height="50"></span>
                                    @else
                                    No Image Uploaded
                                    @endif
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
