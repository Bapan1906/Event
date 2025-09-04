@include('includes.admin.header')

@include('includes.admin.sidebar')

<main id="main" class="main ">



 <div class="pagetitle ">

      <h1>Imoport Excel</h1>

      <nav>

        <ol class="breadcrumb">

          <li class="breadcrumb-item"><a href="#">Admin</a></li>

          <li class="breadcrumb-item active">Import Excel</li>

        </ol>

      </nav>
    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}

    </div>
    @endif
{{-- User upload --}}
        {{-- Customer upload --}}
 <section id="excel" class="bg-white p-4">
        <h1> Customer Bulk Upload<span style="font-size: 16px;">(Please upload the customers table here)</span></h1>
      <div style = 'margin-top:10px'>

        <form action="{{ route('import.step3') }}" method="post" enctype="multipart/form-data" onsubmit="return check();">
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <input type="file" name="excel_file" id="excel_file" accept=".xls, .xlsx" class="form-control">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group" style = 'margin-top:10px'>
                        <button class="btn btn-success" type="submit">Upload</button>
                        <a href="{{ asset('storage/excels/customer.xlsx') }}" class="btn btn-primary">Download
                          Template</a>
                      </div>
                </div>
            </div>
        </form>
    </section>
        
        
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

</div>

</main><!-- End #main -->





<!-- ======= Footer ======= -->

@include('includes.admin.footer')

<script>

function check()
{
  var checkFile = $("#excel_file").val();
  
    if(checkFile!='')
    {
        //alert("/////");
        /*
           $("#excel_file").change(function () {

              var fileExtension = ['xlsx', 'xls'];
              if ($.inArray($(this).val().split('.').pop().toLowerCase(), fileExtension) == -1){
                 alert("Invalid file type");
                 $(this).val('');
                 return false;
              }
              
          });
        */
        var regEx = new RegExp("^.*\.xls[xm]?$");//reg ex for excel file
        if(!regEx.test(checkFile))
        {
          alert("Not a valid file");
          return false;
        }
        else
        {
          return true;
        }

    }
    else
    {
      alert("Please select a file");
      return false;
     
    }
}
    
</script>