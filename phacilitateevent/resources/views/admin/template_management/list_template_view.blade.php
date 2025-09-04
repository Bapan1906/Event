@include('includes.admin.header')
@include('includes.admin.sidebar')

<main id="main" class="main">
    <div class="pagetitle">
        <h1>List Template</h1>
        <span style="float:right;">
            <a href="{{ route('template.add') }}" class="btn btn-primary float-right-side">
                <i class="fa fa-plus" aria-hidden="true" data-bs-toggle="tooltip" aria-label="Add New" data-bs-original-title="Add New"></i>
            </a>
        </span>

        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Admin</a></li>
                <li class="breadcrumb-item active">List Template</li>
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
        
        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <span id="dispMsg" style="color:#FF0000;"></span>
                            <div class="">
                                <table class="table datatable table-hover" id="list-table-page">
                                    <thead>
                                        <tr>
                                            <th scope="col">Event</th>
                                            <th scope="col">Template Name</th>
                                            <th scope="col">Image</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($allData as $data)
                                            <tr>
                                                <td>{{ $data->event_name }}</td>
                                                <td>{{$data->template_name}}</td>
                                                <td>
                                                    @if($data->template_image)
                                                        <img src="{{ asset($data->template_image) }}" width="80" height="60" alt="Template Image">
                                                    @else
                                                        N/A
                                                    @endif
                                                </td>
                                                <td>
                                                    <a href="{{route('template.edit', ['id' => $data->id])}}" title="Edit"><i class="bi bi-pen"></i></a> |
                                                    <a href="{{ route('template.delete', ['id' => $data->id]) }}"
                                                        title="Delete"
                                                        onclick="return confirm('Are you sure you want to delete this template?')">
                                                        <i class="bi bi-trash"></i>
                                                    </a>

                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</main>

<!-- ======= Footer ======= -->
@include('includes.admin.footer')