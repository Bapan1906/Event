@include('includes.admin.header')

@include('includes.admin.sidebar')

<main id="main" class="main">



    <div class="pagetitle">

      <h1>{{$pageHeader}}</h1>

      <nav>

        <ol class="breadcrumb">

          <li class="breadcrumb-item"><a href="#">Admin</a></li>

          <li class="breadcrumb-item active">Event Management</li>

        </ol>

      </nav>

      <div class="col-md-12"> <div class="flash-message"> @if ($errors->any()) <ul class="alert alert-danger">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li> @endforeach </ul> @endif </div> 
      </div> 
      @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        
        
          

        <form action="{{ route('user.facilited_items.save') }}" method="POST" enctype="multipart/form-data" id="mailForm">
            @csrf
            <div id="facilited-items-container">
                  <div class="form-row facilited-item mb-2">
                    @if($eventId == null)
                    <div class="col">
                        <label for="event">Event:</label>
                        <select name="event" class="form-control" id="event">
                          <option value="">Select One</option>
                          @foreach($events as $event)
                            <option value="{{$event->event_id}}">{{$event->event_name}}</option>
                          @endforeach
                        </select>
                    </div>
                    @else
                    <input type="hidden" value="{{$eventId}}" id="event">
                    @endif
                    <div class="col">
                        <label for="category">Category:</label>
                        <select name="category" class="form-control" id="category" onchange="changeDoc();">
                          <option value="">Select One</option>
                          @foreach($categories as $cat)
                            <option value="{{$cat->id}}">{{$cat->category_name}}</option>
                          @endforeach
                        </select>
                        
                    </div>

                    <div id="allDoc" style="display:none;">

                        
                    </div>
                  </div>
            </div>
            
            
        </form>
      
    </div><!-- End Page Title -->


    <!-- Modal Start -->

            <div id="myModal" class="modal fade" role="dialog" tabindex="-1">
            
              <div class="modal-dialog">

                <!-- Modal content-->
                <div class="modal-content">
                  <div class="modal-header">
                    <!-- <button type="button" class="close" data-dismiss="modal">&times;</button> -->
                    <h4 class="modal-title">Configure Mail</h4>
                  </div>
                  <div class="modal-body">

                    <span id="msgDisp" style="font-weight:bold; color:#FF0000;"></span>

                    <form id="modalForm">
                        @csrf
                        <input type="text" name="mail_subject" id="mail_subject" class="form-control" placeholder="Subject">
                        <textarea name="mail_body" id="mail_body" class="form-control" placeholder="Mail Body" style="height:200px;">This is to confirm your registration for the upcoming [EVENT_NAME] [YEAR] happening at [ADDRESS] on [EVENT_START_DATE] to [EVENT_END_DATE], [YEAR].

                        We have received an amount of Rs. [AMOUNT] against your registration and we are delighted to have you as a part of [EVENT_NAME] [YEAR].
                      </textarea>
                      <span style="color:#FF0000;">* [EVENT_NAME], [AMOUNT], [ADDRESS], [EVENT_START_DATE], [EVENT_END_DATE], [YEAR] are dynamic element will change accordingly</span>
                    </form>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-primary" onclick="modalSubmit2();">Send</button>
                    <button type="button" class="btn btn-default" data-dismiss="modal" id="close" onclick="closeMod();">Close</button>
                  </div>
                </div>

              </div>
            </div>
    <!-- Modal End -->

</main><!-- End #main -->

<!-- ======= Footer ======= -->




</main><!-- End #main -->

<!-- ======= Footer ======= -->


<script>
  function closeMod()
  {
    //$("#close").on('click', function(){
      $('#myModal').modal('toggle');
      window.location.reload();
      $("#mailForm")[0].reset();

    //});
  }
    /*
    $("#event").on("change", function(){

        let xx = $(this).val();
        if(xx =='')
        {
          alert("Please select an Event"); 
            $("#allDoc").hide();
            return false;
        }

    });*/

    function changeDoc()
    {
      //$("#category").on('change', function(){
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        var event_id = $("#event").val();
        var cat_id = $("#category").val();
       
          if(cat_id == '')
          {
              alert("Please select a Category"); 
              $("#allDoc").hide();
              return false;
          }
          else if(event_id == '')
          {
              alert("Please select an Event"); 
              $("#allDoc").hide();
              $("#mailForm")[0].reset();
              return false;
          }
          else
          {
            $.ajax({

              url: "{{ route('email.emailFetch.show') }}",
              type: 'POST',
              data: {event_id:event_id, cat_id:cat_id},
              headers: {'X-CSRF-TOKEN': csrfToken},
              success: function(response){
                //alert(response);
                $("#allDoc").show();
                $("#allDoc").html(response);
                $('#list-table-page22').DataTable({ 
                      "destroy": true, //use for reinitialize datatable
                   });
              },
              error: function(xhr, status, error){

                console.error(xhr.responseText);
              }
            });
            
          }
      //});
    }
    
    function modalSubmit2()
    {
        var values = new Array();

            $.each($("input[name='all_user[]']:checked"), function() {
                values.push($(this).val());
                var i= $(this).val();
                //alert($(this).val());      
            });

            var mailBody = $("#mail_body").val();
            var mail_subject = $("#mail_subject").val();
            var event_id = $("#event").val();
            var category_id = $("#category").val();

            //alert(event_id);

            //alert(category_id);

            

            $.each(values, function(index, id){

              // Get the CSRF token from the meta tag
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                const selectedCustomerId = id;

                $.ajax({
                    type: 'POST',
                    url: "{{ route('email.emailShow.notify') }}", // Using the named route 'qr.mail'
                    data: {
                        customerId: selectedCustomerId, 
                        mailBody: mailBody,
                        mail_subject : mail_subject,
                        event_id: event_id,
                        category_id: category_id
                    },
                    headers: {
                        'X-CSRF-TOKEN': csrfToken // Include CSRF token in the headers
                    },
                    success: function (response) {
                        //$('#myModal').modal('hide');
                        //alert(response.message); // Display success or error message
                        if(response.message!='')
                        {
                          setTimeout(function(){

                            $("#msgDisp").html(response.message);
                            //window.location.reload();
                            $('#mailForm')[0].reset();

                          }, 500);
                            
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                }); // End of Ajax
            });
            
    }

    function mailPop()
    {
      var atLeastOneIsChecked = $('input[name="all_user[]"]:checked').length;
      if(!atLeastOneIsChecked)
      {
          alert("You haven't checked anything yet");
      }
      else
      {
        var evt = $("#event").val();
        if(evt!="")
        {
          $('#myModal').modal('toggle');
        }
        else{
          alert("Please select an Event");
        }
      }
    }

    function chip()
    {
      $("#checkAll").on('click', function(){
        
        $("input[type=checkbox]").prop('checked', $(this).prop('checked'));

     });
    }
  
    
</script>

@include('includes.admin.footer')