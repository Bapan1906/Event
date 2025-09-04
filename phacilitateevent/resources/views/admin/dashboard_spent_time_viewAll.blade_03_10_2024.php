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
    <h1>Doctor [{{$custName}}] Spent at Facility</h1>
</div><!-- End Page Title -->

 <div class="card">
    <div class="card-body">
      <p>Welcome <strong>{{ session('name')}}</strong></p>

      	@if(@finalOutPut->isNotEmpty())
		<div class="jumbotron">
			
			
				<table>
				    <tr>
				      	<th scope="col">#</th>
				      	<th scope="col">Facility</th>
				      	<th scope="col">Spend Time</th>
				    </tr>
				  
				  <tbody>
				  	@php $i=1; @endphp
				  	@foreach($finalOutPut as $custSpent)
				  		
				  		 
				  			@if(strtotime($custSpent['actualTime']) !== false)
				  				@php
					  						$hours = $custSpent['actualTime']; 
											$minutes = '';
								@endphp
				  			@else

				  				@php

				  					$hours = floor($custSpent['actualTime'] / 3600);
									$minutes = floor(($custSpent['actualTime'] / 60) % 60);
								@endphp
				  			@endif

			  				
							
						
						
				    <tr>
				      	<td>{{$i}}</th>
				      	<td>{{ $custSpent['facilitated_items'] }}</td>
				        <td>
				      		@if($hours!=0){{ $hours}} Hour @endif
				      		@if($minutes!='') {{ $minutes }} Minute @endif
				      	</td>
				    </tr>
				    @php $i++;  @endphp
				   	@endforeach
				    
				  </tbody>
				</table>
			<a href="{{route('admin.dashboard')}}" style="float:right; font-weight:bold;">Back</a>
		</div>

		@endif


		<br/>&nbsp;

		@if(@finalOutPut2->isNotEmpty())

		<div class="jumbotron">
			
			
				<table>
				    <tr>
				      	<th scope="col">#</th>
				      	<th scope="col">Facility</th>
				      	<th scope="col">Spend Time</th>
				    </tr>
				  
				  <tbody>
				  	@php $i=1; @endphp
				  	@foreach($finalOutPut2 as $custSpent2)
				  	
				    <tr>
				      	<td>{{$i}}</th>
				      	<td>{{ $custSpent2['facilitated_items'] }}</td>
				        <td>
				      		{{ $custSpent2['actualTime]}}
				      	</td>
				    </tr>
				    @php $i++;  @endphp
				   	@endforeach
				    
				  </tbody>
				</table>
			<a href="{{route('admin.dashboard')}}" style="float:right; font-weight:bold;">Back</a>
		</div>
		@endif
		
		
    </div>

</div> 



</main><!-- End #main -->



 <!-- ======= Footer ======= -->
 @include('includes.admin.footer')