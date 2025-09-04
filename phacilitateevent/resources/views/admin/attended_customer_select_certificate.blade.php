@include('includes.admin.header')
@include('includes.admin.sidebar')



<main id="main" class="main">

    <div class="pagetitle">
    <h1>{{ $pageHeader }}</h1>
    </div><!-- End Page Title -->

    <div class="card">
        <div class="card-body">
            

            <div class="container">
                <div class="row">
                    @foreach($templates as $template)
                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <a href="{{ route('customer.certificate', [$customer, $template->id]) }}">

                                    <img src="{{ asset($template->template_image) }}" alt="Certificate Template" class="card-img-top" style="height: 200px; object-fit: cover;">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">{{ $template->template_name }}</h5>
                                    </div>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            

            
        </div>
    </div>
</main>

 <!-- ======= Footer ======= -->
 @include('includes.admin.footer')