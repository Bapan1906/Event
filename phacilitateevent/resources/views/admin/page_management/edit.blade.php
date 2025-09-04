@include('includes.admin.header')
@include('includes.admin.sidebar')
<main id="main" class="main">

    <div class="pagetitle">
        <h1>Page Management</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Admin</a></li>
                <li class="breadcrumb-item active">Page Management</li>
            </ol>
        </nav>

        <form action="{{ route('pagemanagement.edit', $data->id) }}" method="post" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <div style="    margin-left: 4px;
    margin-bottom: 2px;">
                    <label>Page Title</label>
                    <span class="text-danger">*</span>
                </div>
                <input type="text" class="form-control" name="page_title" value="{{ $data->page_title }}" required>
                <span class="invalid-feedback" role="alert">
                    <strong></strong>
                </span>

            </div>

            <div class="form-group">
                <div style="    margin-left: 4px;
    margin-bottom: 2px;">
                    <label>Short description</label>

                </div>
                <input type="text" class="form-control" name="short_description"
                    value="{{ $data->short_description }}">
                <span class="invalid-feedback" role="alert">
                    <strong></strong>
                </span>

            </div>

            <div class="form-group">
                <div style="    margin-left: 4px;
    margin-bottom: 2px;">
                    <label>Long Description</label>

                </div>


                <textarea id="my-editor" name="long_description" placeholder="long_description" class="form-control"> {{ $data->long_description }}</textarea>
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
                <img src="{{ asset('/storage/uploads/page/' . $data->banner_image) }}" alt="" width="50px"
                    height="50px">
                <input type="file" class="form-control" name="banner_image" value="{{ $data->banner_image }}" accept="image/*">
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
                <select name="category_id" class="form-control">
                    @foreach ($category as $data2)
                        <option value="{{ $data2->id }}" {{ $data->category_id == $data2->id ? 'selected' : '' }}>
                            {{ $data2->title }}</option>
                    @endforeach
                </select>


            </div>

            <div class="form-group" style="margin-top : 7px">
                <div style="    margin-left: 4px;
    margin-bottom: 2px;">
                    <label>Meta Title</label>

                </div>
                <input type="text" class="form-control" name="meta_title" value="{{ $data->meta_title }}">
                <span class="invalid-feedback" role="alert">
                    <strong></strong>
                </span>

            </div>
            <div class="form-group" style="margin-top : 7px">
                <div style="    margin-left: 4px;
    margin-bottom: 2px;">
                    <label>Meta Description</label>

                </div>
                <textarea name="meta_description" placeholder="meta_description" class="form-control">{{ $data->meta_description }} </textarea>
                <span class="invalid-feedback" role="alert">
                    <strong></strong>
                </span>

            </div>
            <div class="form-group" style="margin-top : 7px">
                <div style="    margin-left: 4px;
    margin-bottom: 2px;">
                    <label>Meta Keyword(s)</label>

                </div>
                <input type="text" class="form-control" name="meta_keyword" value="{{ $data->meta_keyword }}">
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
                <input type="radio" name="status" value="0"
                    @if ($data->status == 0) checked="checked" @endif>
                <label for="html">In-Active</label>
                <input type="radio" name="status" value="1"
                    @if ($data->status == 1) checked="checked" @endif>
                <label for="active">Active</label>
                <span class="invalid-feedback" role="alert">
                    <strong></strong>
                </span>

            </div>
            <div style="    display: flex;
    justify-content: center;
    margin-top: 14px;">
                <button type="submit" value="submit"
                    style="border: 0px;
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
