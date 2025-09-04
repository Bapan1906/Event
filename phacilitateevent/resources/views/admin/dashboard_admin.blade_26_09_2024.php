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
    <h1>Dashboard Management</h1>
</div><!-- End Page Title -->

 <div class="card">
    <div class="card-body">
      <p>Welcome <strong>{{ session('name')}}</strong></p>

      	<div class="jumbotron">
			<div class="row w-100">
		        <div class="col-md-4">
		            <div class="card border-info mx-sm-1 p-4">
		                <!-- <div class="card border-info shadow text-info p-3 my-card" ><span class="fa fa-car" aria-hidden="true"></span></div> -->
		                <div class="text-info text-center mt-3"><h4>Total Doctor</h4></div>
		                <div class="text-info text-center mt-2"><h1>{{ $totalCustomers }}</h1></div>
		            </div>
		        </div>
		        <div class="col-md-4">
		            <div class="card border-success mx-sm-1 p-4">
		                <!-- <div class="card border-success shadow text-success p-3 my-card"><span class="fa fa-eye" aria-hidden="true"></span></div> -->
		                <div class="text-success text-center mt-3"><h4>Total Category</h4></div>
		                <div class="text-success text-center mt-2"><h1>{{ $totalCategories }}</h1></div>
		            </div>
		        </div>
		        <div class="col-md-4">
		            <div class="card border-danger mx-sm-1 p-4">
		                <!-- <div class="card border-danger shadow text-danger p-3 my-card" ><span class="fa fa-heart" aria-hidden="true"></span></div> -->
		                <div class="text-danger text-center mt-3"><h4>Last Event</h4></div>
		                <div class="text-danger text-center mt-2"><h1>{{ $lastEvent }}</h1></div>
		            </div>
		        </div>
			</div>
		</div>

		<div class="jumbotron">
			<div class="row w-100">
		        <div class="col-md-4">
		            <div class="card border-info mx-sm-1 p-4">
		                <!-- <div class="card border-info shadow text-info p-3 my-card" ><span class="fa fa-car" aria-hidden="true"></span></div> -->
		                <div class="text-danger text-center mt-3"><h4>Total Doctor of {{ $lastEvent }}</h4></div>
		                <div class="text-info text-center mt-2"><h1>{{ $totEventDocCount }}</h1></div>
		            </div>
		        </div>

		        <div class="col-md-4">
		            <div class="card border-success mx-sm-1 p-4">
		                <!-- <div class="card border-success shadow text-success p-3 my-card"><span class="fa fa-eye" aria-hidden="true"></span></div> -->
		                <div class="text-success text-center mt-3"><h4>Total Not verified Doctor of {{ $lastEvent }}</h4></div>
		                <div class="text-success text-center mt-2"><h1>{{ $totInactiveEventDocCount }}</h1></div>
		            </div>
		        </div>
		        
			</div>
		</div>

		<div class="jumbotron">
			<p><strong>Attending Doctor List</strong></p>
			
				<table>
				    <tr>
				      <th scope="col">#</th>
				      <th scope="col">Name</th>
				      <th scope="col">Phone</th>
				      <th scope="col">Email</th>
				      <th scope="col">Category</th>
				      <th scope="col">Spend Time</th>
				    </tr>
				  
				  	<tbody>
					  	@php $i=1; @endphp

					  	@if(isset($attendingDoc) && count($attendingDoc) > 0)
					  		@foreach($attendingDoc as $cust)
					  			@if(isset($cust['timeSpend']) && $cust['timeSpend']!='')
					  				@if(strtotime($cust['timeSpend']) !== false)

								  		@php 
								  			$hours = floor($cust['timeSpend'] / 3600);
											$minutes = floor(($cust['timeSpend'] / 60) % 60);
										@endphp
									@else
										@php 
											$hour = $cust['timeSpend']; 
											$minutes = '';
										@endphp
									@endif

								@else

									@php 
							  			$hours = '';
										$minutes = '';
									@endphp
								@endif

						    	<tr>
							      	<td>{{$i}}</th>
							      	<td>{{ $cust['name']}}</td>
							      	<td>{{ $cust['phone']}}</td>
							      	<td>{{ $cust['email']}}</td>
							      	<td>{{ $cust['category']}}</td>
							      	<td>
							      			@if($hours!=0){{ $hours}} Hour @endif
							      			@if($minutes!='') {{ $minutes }} Minute @endif
							      	</td>
						    	</tr>
					    		@php $i++;  @endphp
					   		@endforeach
					   	@else
					   		<tr><td colspan="6">No record Found</td></tr>
						@endif	
				  	</tbody>
				</table>

				@if(isset($attendingDoc) && count($attendingDoc) > 0)
					<a href="{{route('admin.dashboard.viewAll', ['verified' => 1, 'event' => $eventId])}}" style="float:right; font-weight:bold;">View All</a>
				@else

				@endif
		</div>

		<div class="jumbotron">
			<p><strong>Attending Doctor List</strong></p>
			
				<table>
				    <tr>
				      <th scope="col">#</th>
				      <th scope="col">Name</th>
				      <th scope="col">Phone</th>
				      <th scope="col">Email</th>
				      <th scope="col">Category</th>
				      
				      <th scope="col">View</th>
				    </tr>
				  
				  	<tbody>
					  	@php $i=1; @endphp

					  	@if(isset($attendingDoc) && count($attendingDoc) > 0)
					  		@foreach($attendingDoc as $cust2)
					  			

						    	<tr>
							      	<td>{{$i}}</th>
							      	<td>{{ $cust2['name']}}</td>
							      	<td>{{ $cust2['phone']}}</td>
							      	<td>{{ $cust2['email']}}</td>
							      	<td>{{ $cust2['category']}}</td>
							      	
							      	<td>
							      		<a href="{{ route('admin.dashboard.viewSpent', ['customer'=> $cust2['custId'], 'event' => $eventId])}}">
							      			<i class="fa fa-eye" aria-hidden="true"></i>
							      		</a>
							      	</td>
						    	</tr>
					    		@php $i++;  @endphp
					   		@endforeach
					   	@else
					   		<tr><td colspan="6">No record Found</td></tr>
						@endif	
				  	</tbody>
				</table>

				@if(isset($attendingDoc) && count($attendingDoc) > 0)
					<a href="{{route('admin.dashboard.viewAll', ['verified' => 1, 'event' => $eventId])}}" style="float:right; font-weight:bold;">View All</a>
				@else

				@endif
		</div>

		<br/>&nbsp;
		<div class="jumbotron">
			<p><strong>Not Attending Doctor List</strong></p>
			
				<table >
				  
				    <tr>
				      <th scope="col">#</th>
				      <th scope="col">Name</th>
				      <th scope="col">Phone</th>
				      <th scope="col">Email</th>
				    </tr>
				  
				  <tbody>
				  	@php $i=1; @endphp
				  	@if($inactiveEventCustomers->isNotEmpty())
					  	@foreach($inactiveEventCustomers as $custNo)
					    <tr>
					      <td>{{$i}}</th>
					      <td>{{ $custNo->full_name }}</td>
					      <td>{{ $custNo->phone_no }}</td>
					      <td>{{ $custNo->email }}</td>
					    </tr>
					    @php $i++;  @endphp
					   	@endforeach
					@else
						<tr>
							<td colspan="4">No Record Found</td>
					    </tr>
					@endif
				    
				  </tbody>
				</table>
			@if($inactiveEventCustomers->isNotEmpty())
				<a href="{{route('admin.dashboard.viewAll', ['verified' => 0, 'event' => $eventId])}}" style="float:right; font-weight:bold;">View All</a>
			@else

			@endif

		</div>

		<br/>&nbsp;
		
		<div class="jumbotron">
			<p><strong>Category Wise Doctor Count</strong></p>
			<table>
				  
				    <tr>
				      <th>#</th>
				      <th>Category Name</th>
				      <th>Doctor Count</th>
				      
				    </tr>
				  
				  <tbody>
				  	@php $i=1; @endphp
				  	@foreach($newArray as $new)
				    <tr>
				      <td>{{$i}}</th>
				      <td>{{ $new['category'] }}</td>
				      <td>{{ $new['docCount'] }}</td>
				      
				    </tr>
				    @php $i++;  @endphp
				   	@endforeach
				    
				  </tbody>
				</table>
		</div>
    </div>

</div> 



</main><!-- End #main -->



 <!-- ======= Footer ======= -->
 @include('includes.admin.footer')