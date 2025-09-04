@include('includes.admin.header')
@include('includes.admin.sidebar')
<main id="main" class="main">

    <div class="pagetitle">
        <h1>Page Management</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item active">Page Management</li>
            </ol>
        </nav>


        <form action="{{ route('pagemanagement.add') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <div style="    margin-left: 4px;
    margin-bottom: 2px;">
                    <label>Page Title</label>
                    <span class="text-danger">*</span>
                </div>
                <input type="text" class="form-control" name="page_title" value="" required>
                <span class="invalid-feedback" role="alert">
                    <strong></strong>
                </span>

            </div>

            <div class="form-group">
                <div style="    margin-left: 4px;
    margin-bottom: 2px;">
                    <label>Short description</label>

                </div>
                <input type="text" class="form-control" name="short_description" value="">
                <span class="invalid-feedback" role="alert">
                    <strong></strong>
                </span>

            </div>

            <div class="form-group">
                <div style="    margin-left: 4px;
    margin-bottom: 2px;">
                    <label>Long Description</label>

                </div>


                <textarea id="my-editor" name="long_description" placeholder="long_description" class="form-control"> </textarea>
                <span class="invalid-feedback" role="alert">
                    <strong></strong>
                </span>

            </div>

            <div class="form-group" style="margin-top : 7px">
                <div style="    margin-left: 4px;
    margin-bottom: 2px;">
                    <label>Banner Image</label>
                    <span class="text-danger"> Image Size must be less than 2 MB</span>
                </div>
                <input type="file" class="form-control" name="banner_image" accept="image/*">
                <span class="invalid-feedback" role="alert">
                    <strong></strong>
                </span>

            </div>

            <div class="form-group" style="margin-top : 7px">
                <div style="    margin-left: 4px;
    margin-bottom: 2px;">
                    <label>Category</label>
                    <span class="text-danger">*</span>
                </div>
                <select name="category_id" id="" class="form-control">
                    @foreach ($category as $data)
                        <option value="{{ $data->id }}">{{ $data->title }}</option>
                    @endforeach
                </select>


            </div>

            <div class="form-group" style="margin-top : 7px">
                <div style="    margin-left: 4px;
    margin-bottom: 2px;">
                    <label>Meta Title</label>

                </div>
                <input type="text" class="form-control" name="meta_title" value="">
                <span class="invalid-feedback" role="alert">
                    <strong></strong>
                </span>

            </div>
            <div class="form-group" style="margin-top : 7px">
                <div style="    margin-left: 4px;
    margin-bottom: 2px;">
                    <label>Meta Description</label>

                </div>
                <textarea name="meta_description" placeholder="meta_description" class="form-control"> </textarea>
                <span class="invalid-feedback" role="alert">
                    <strong></strong>
                </span>

            </div>
            <div class="form-group" style="margin-top : 7px">
                <div style="    margin-left: 4px;
    margin-bottom: 2px;">
                    <label>Meta Keyword(s)</label>

                </div>
                <input type="text" class="form-control" name="meta_keyword" value="">
                <span class="invalid-feedback" role="alert">
                    <strong></strong>
                </span>

            </div>
            <div class="form-group" style="margin-top : 7px">
                <div style="    margin-left: 4px;
    margin-bottom: 2px;">
                    <label>Status</label>
                    <span class="text-danger">*</span>
                </div>
                <input type="radio" name="status" value="0">
                <label for="html">In-Active</label>
                <input type="radio" name="status" value="1">
                <label for="active">Active</label>
                <span class="invalid-feedback" role="alert">
                    <strong></strong>
                </span>

            </div>
            <div style="    display: flex;
    justify-content: center;
    margin-top: 14px;">
                <button type="submit" value="submit" style="border: 0px;
    padding: 10px;
    width: 120px;
    border-radius: 5px;
    background-color: navy;
    color: white;">
                    Submit
                </button>
            </div>
    </div>
    </form>

    </div><!-- End Page Title -->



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





<!-- Template Main JS File -->

<script type="text/javascript" charset="utf8" src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js">
</script>
<link href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css" rel="stylesheet">
<script>
    $(document).ready(function() {
        $('#example').DataTable();
    });
</script>

<script src="//cdn.ckeditor.com/4.6.2/standard/ckeditor.js"></script>
<script>
    var options = {};
</script>
<script>
    CKEDITOR.replace('my-editor', options);
</script>
<script>
    CKEDITOR.replace('description', options);
</script>

<!-- ======= Footer ======= -->
@include('includes.admin.footer')
