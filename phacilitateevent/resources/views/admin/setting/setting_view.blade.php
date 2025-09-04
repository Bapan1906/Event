@include('includes.admin.header')
@include('includes.admin.sidebar')

<main id="main" class="main">
    <h1 class="mb-4">Settings</h1>

    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Admin</a></li>
            <li class="breadcrumb-item active">Settings</li>
        </ol>
    </nav>

    {{-- Flash Message --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif

    {{-- Form --}}
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form action="" method="post">
                @csrf
                <div class="row mb-4">
                    {{-- Question Set Name --}}
                    <div class="col-md-6">
                        <label for="question_set_name" class="form-label"><strong>Question Set Name:</strong></label>
                        <input type="text" class="form-control" name="question_set_view" value="{{$questionSet->question_set_name}}" readonly>
                    </div>

                    {{-- Controlled By --}}
                    <div class="col-md-6">
                        <label class="form-label d-block"><strong>Controlled By:</strong></label>
                        <div class="form-check form-check-inline">
                            <input type="radio" id="controlled_by_admin" name="controlled_by" value="admin" class="form-check-input">
                            <label for="controlled_by_admin" class="form-check-label">Admin</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input type="radio" id="controlled_by_customer" name="controlled_by" value="customer" class="form-check-input">
                            <label for="controlled_by_customer" class="form-check-label">Customer</label>
                        </div>
                    </div>
                </div>

                {{-- Submit Buttons --}}
                <div class="d-flex justify-content-between">
                    <a class="btn btn-secondary me-2" href="{{route('dashboard.question.set')}}">Cancel</a>
                    <button class="btn btn-success" type="submit">Submit</button>
                </div>
            </form>
        </div>
    </div>
</main>

@include('includes.admin.footer')
