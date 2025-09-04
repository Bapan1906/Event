@include('includes.admin.header')
@include('includes.admin.sidebar')

<main id="main" class="main">
    <div class="pagetitle">
        <h1>Add Template</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Admin</a></li>
                <li class="breadcrumb-item active">Template Detaills</li>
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

            
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="mb-4 p-3 border rounded bg-light">
                        <div class="row mb-2">
                            <div class="col-md-6">
                                <strong>Event Name:</strong> {{ $template->event->event_name ?? 'N/A' }}
                            </div>
                            <div class="col-md-6">
                                <strong>Template Name:</strong> {{ $template->template_name }}
                            </div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-md-6">
                                <strong>Image:</strong><br>
                                @if($template->template_image)
                                    <img src="{{ asset($template->template_image) }}" width="200">
                                @else
                                    No image available
                                @endif
                            </div>

                            <div class="col-md-6">
                                <strong>Source Code:</strong><br>
                                <textarea id="source_code" readonly class="form-control">{{ $template->source_code }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-3">
                        @if(session('event_id') > 0 && session('role_id') > 1)
                            <a href="{{route('admin.dashboard')}}" class="btn btn-secondary">Cancel</a>
                            <a href="{{ route('template.edit', ['id' => $template->id]) }}" class="btn btn-success">Edit</a>

                        @endif
                    </div>
                </div>
            </div>
      

        
    </div>
</main>

<!-- ======= Footer ======= -->
@include('includes.admin.footer')

<script src="https://cdn.ckeditor.com/4.21.0/standard/ckeditor.js"></script>
<script>
    CKEDITOR.replace('source_code');
</script>