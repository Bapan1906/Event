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

      <div>
        @if (session()->has('message'))
            <div class="alert alert-success">
                {{ session('message') }}
            </div>
        @endif
        </div>

      <form action="{{ route('agent.commission.update') }}" method="post" enctype="multipart/form-data" onsubmit="return check();" class="card p-3">
        @csrf

        <input type="hidden" id="category_id" name="category_id" value="{{ $fetchCategory->id }}">
            
            <div class="form-group" id="showUser" style="display:none;">
                <label>Select User</label>
                <div class="input-group">
                    <input type="text" name="user_list" id="user_list" placeholder="" autocomplete="off" class="form-control input-lg" />
                                
                </div>
                <br />
                <span id="country_name"></span>
            </div>
           
            <input type="hidden" name="oldUser" value="{{ $compactOldUser}}">

            <p id="existUser">Existing Users : 
                @if(!empty($fetchUser))
                    @foreach($fetchUser as $pastUser)
                        {{ $pastUser->name }} <strong><a href="javascript:void(0);" onclick="removeUser(<?php echo $pastUser->id ?>);"><i class="fa fa-times" aria-hidden="true"></i></strong></a> ,
                    @endforeach
                @else Nil
                @endif
                 <!-- <a href="javascript:void(0);" onclick="viewSearch();">Update</a> -->
                 <button type="button" class="btn btn-primary btn-sm" onclick="viewSearch();">Update User</button>
            </p>
        

        <div class="form-group" style = "margin-top : 7px">
            <div style = "margin-left: 4px;margin-bottom: 2px;">

                <label>Category Name</label>
                
            </div>
            <input type="text" class="form-control" id="category_name" name="category_name" value="{{ $fetchCategory->category_name }}">
                <div class="text-danger" id="cat_message" style="margin-top:5px;"></div>
          
        </div>
        

            <div class="form-group" style = "margin-top : 7px">
                <div style = "margin-left: 4px; margin-bottom: 2px;">
                    <label>Status</label>
                    <span class="text-danger">*</span>
                </div>
                <input type="radio"  name="status" value="0" @if($fetchCategory->status == 0) checked @endif>
                    <label for="html">In-Active</label>

                <input type="radio"  name="status" value="1" @if($fetchCategory->status == 1) checked @endif>
                <label for="active">Active</label>

                    <span class="invalid-feedback" role="alert">
                        <strong></strong>
                    </span>
                
            </div>
        <div style = "display: flex;
            justify-content: center;
            margin-top: 14px;">
            <button type="submit" value = "submit" class="btn btn-primary" >   Submit  </button>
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
        var catId = $("#category_id").val();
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
        //var user_list = $("#user_list").val();
        var category = $("#category_name").val();
        /*
        if(user_list == '')
        {
            //alert("Please select user");
            $("#user_message").text("Please select user");
            $("#user_list").focus();
            return false;
        }
        */
        if(category == '')
        {
            //alert("Please Enter Category");
            $("#cat_message").text("Please Enter Category");
            $("#category_name").focus();
            return false;
        }
        else
        {
            return true;
        }
    }
      

    function viewSearch()
    {
       $("#showUser").show(); 
       $("#existUser").show();
    }

    function removeUser(userId)
    {
        var userId = userId;
        var catId = $('#category_id').val();
        $.ajax({
            url: "{{ route('agent.commission.removeUserCategory')}}",
            type:'GET',
            data:{userId:userId, catId:catId},
            success:function(response){
                //alert(response);
                if(response == 1)
                {
                    
                    //$( "#existUser" ).load(window.location.href + " #existUser" );
                    window.location.reload();
                }
            },
            error:function(xhr, ajaxOptions, thrownError){
                var errorMsg = 'Ajax request for User delete failed!';
                alert(errorMsg);
            }

        });
    }
</script>

<!-- ======= Footer ======= -->
@include('includes.admin.footer')
 




