@include('includes.admin.header')
@include('includes.admin.sidebar')
<main id="main" class="main">

    <div class="pagetitle">
      <h1>Agent Commission Management</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="#">Admin</a></li>
          <li class="breadcrumb-item active"><a href="{{ url('sitesettings')}}">Site Settings</a></li>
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

      

      <form action="{{ route('agent.commission.add') }}" method="post" enctype="multipart/form-data" id="basic-form" onsubmit="return check();" class="p-3 card">
        @csrf

         <div class="form-group">
            <label>Select User <span style="color:#FF0000;"> *</span></label>
            <div class="input-group">
                <input type="text" name="user_list" id="user_list" placeholder="" autocomplete="off" class="form-control input-lg"/>
                            
            </div>

            <div class="text-danger" id="user_message" style="margin-top:5px;"></div>
            
            
            <span id="country_name"></span>
        </div>

         <!-- 
        <div class="form-group" style = "margin-top : 7px">
            <div style = "margin-left: 4px;margin-bottom: 2px;">

                <label>Users</label>

                <div class="input-group">
                   
                    
                </div>
                
                
            </div>
            <select name="user_list[]" class="form-group"  multiple required>
                @if(empty($page))
                    <option value="">Select One</option>
                @else
                    <option value="">Select One</option>
                    @foreach($page as $users)

                        <option value="{{ $users->id }}">{{ $users->name }}</option>
                    @endforeach
                @endif
            </select>
        </div> -->

        <div class="form-group" style = "margin-top : 7px">
            <div style = "margin-left: 4px;margin-bottom: 2px;">

                <label>Category Name <span style="color:#FF0000;"> *</span></label>
                
            </div>
            <input type="text" class="form-control" id="category_name" name="category_name" value="{{ old('category_name') }}">

                <div class="text-danger" id="cat_message" style="margin-top:5px;"></div>
          
        </div>
        
        


            <div class="form-group" style = "margin-top : 7px">
                <div style = "margin-left: 4px; margin-bottom: 2px;">
                    <label>Status</label>
                    <span class="text-danger">*</span>
                </div>
                <input type="radio"  name="status" value="0">
                    <label for="html">In-Active</label>
                  <input type="radio"  name="status" checked="checked" value="1">
                  <label for="active">Active</label>
                    <span class="invalid-feedback" role="alert">
                        <strong></strong>
                    </span>
                
            </div> 
        <div style = "display: flex;
            justify-content: center;
            margin-top: 14px;">
            <button type="submit" value = "submit" class="btn btn-primary">   Submit  </button>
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
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script> 

<script>
    
    $(document).ready(function(){

$('#user_list').tokenfield({
    autocomplete :{
        source: function(request, response)
        {
            // Check if the input length is at least 2
            if(request.term.length >= 2) {
                jQuery.get("{{ route('agent.commission.searchUser')}}", {
                    query : request.term
                }, function(data){
                    data = JSON.parse(data);
                    response(data);
                });
            } else {
                response([]); // Clear the autocomplete list
            }
        },
        delay: 100
    }
});

$('#search').click(function(){
    $('#country_name').text($('#user_list').val());
});

});

      
    function check()
    {
        //alert("llll");
        var user_list = $("#user_list").val();
        var category = $("#category_name").val();
        var catPercentage = $("#category_percentage").val();

        if(user_list == '')
        {
            //alert("Please select user");
            $("#user_message").text("Please select user");
            $("#user_list").focus();
            return false;
        }

        if(category == '')
        {
            //alert("Please Enter Category");
            $("#cat_message").text("Please Enter Category");
            $("#category_name").focus();
            return false;
        }

        if(catPercentage == '')
        {
            //alert("Please Enter Category Percentage");
            $("#percentage_message").text("Please Enter Category Percentage");
            $("#category_percentage").focus();
            return false;
        }
    }
   
    
</script>
<!-- ======= Footer ======= -->
@include('includes.admin.footer')
 




