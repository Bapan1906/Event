@include('includes.admin.header')
@include('includes.admin.sidebar')

<style>
table {
  border-collapse: collapse;
  width: 100%;
}

th, td {
  text-align: left;
  padding: 8px;
}

tr:nth-child(even){background-color: #f2f2f2}

th {
  background-color: #283943;
  color: white;
}
</style>

<main id="main" class="main">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<div class="pagetitle">
    <h1>Attended Customer List</h1>
</div><!-- End Page Title -->

 <div class="card">
    <div class="card-body">
		<p>Welcome <strong>{{ session('name')}}</strong></p>
		
		@if(!(session()->has('event_id') && session('event_id') != 0)) 
		<form method="GET" action="{{ route('attendance.search',1) }}" class="mb-4">
			<div class="row align-items-end">
				<div class="col-md-4">
					<label for="event_id" class="form-label">Filter by Event</label>
					<select name="event_id" id="event_id" class="form-select" onchange="this.form.submit()">
						<option value="">-- All Events --</option>
						@foreach($Allevents as $event)
							<option value="{{ $event->event_id }}" {{ request('event_id') == $event->event_id ? 'selected' : '' }}>
								{{ $event->event_name }}
							</option>
						@endforeach
					</select>
				</div>
			</div>
		</form>
		@endif

      	
		<div class="jumbotron">
		
			
				<table>
				    <tr>
				      <th scope="col">#</th>
				      <th scope="col">Event</th>
				      <th scope="col">Name</th>
				    
				      <th scope="col">Certificate</th>
				      
				    </tr>
				  
				  <tbody>
				  	@php $i=1; @endphp
				  	@foreach($data as $cust)
				  		
				  								
				    <tr>
						<td>{{$i}}</th>
						<td>{{ $cust->event_name }}</td>
						<td>{{ $cust->full_name }}</td>
						
						<td>
				      		<a href="{{ route('admin.attended.customer.assign.certificate', ['customer'=> $cust->customer_id, 'event' => $cust->event_id])}}">
								  <i class="fa fa-eye" aria-hidden="true"></i>
				      			<!--
				      			<i class="fa fa-file-download" aria-hidden="true"></i> -->
								  <!-- <i class="fa-solid fa-files"></i> -->
							
				      		</a>
						</td>
				      
				    </tr>
				    @php $i++;  @endphp
				   	@endforeach
				    
				  </tbody>
				</table>
			
		</div>

		<br/>&nbsp;
		
		
    </div>

</div> 



</main><!-- End #main -->



 <!-- ======= Footer ======= -->
 @include('includes.admin.footer')