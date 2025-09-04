@include('includes.admin.header')
@include('includes.admin.sidebar')

<main id="main" class="main">
    <div class="pagetitle">
        <h1>Edit Template</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Admin</a></li>
                <li class="breadcrumb-item active">Edit Template</li>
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

        @if(session('message'))
            <div class="alert alert-success">{{ session('message') }}</div>
        @endif

        <div class="bg-white p-4">
            <form action="{{ route('template.update', $template->id) }}" method="post" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="form-row facilited-item mb-2">

                    <div class="col">
                        <label for="event_name"><strong>Event Name:</strong></label>
                        <input type="text" class="form-control" name="event_name" value="{{ $template->event_name }}" readonly>
                    </div>

                    <div class="col">
                        <label for="template_name"><strong>Template Name:</strong></label>
                        <input type="text" class="form-control" name="template_name" value="{{ $template->template_name }}">
                    </div>

                    <div class="col">
                        <label for="template_image"><strong>Template Image:</strong></label><br>
                        @if($template->template_image)
                            <img src="{{ asset($template->template_image) }}" width="120" class="mb-2"><br>
                        @endif
                        <input type="file" class="form-control" name="template_image">
                    </div>

                    <div class="col">
                        <label for="source_code"><strong>Source Code:</strong></label>
                        <textarea name="source_code" id="source_code" class="form-control" rows="12">{{ $template->source_code }}</textarea>
                    </div>
                </div>

                <div style="margin-top: 20px;">
                    <button type="submit" class="btn btn-success">Update</button>
                    @if(session('role_id') == 1)
                        <a href="{{ route('template.list') }}" class="btn btn-secondary">Cancel</a>
                    @endif

                    @if(session('event_id') > 0 && session('role_id') > 1)
                        <a href="{{ route('template.detaills', ['id' => $template->id]) }}" class="btn btn-secondary">Cancel</a>
                    @endif
                </div>
            </form>
        </div>
    </div>
</main>

<!-- ======= Footer ======= -->
@include('includes.admin.footer')
