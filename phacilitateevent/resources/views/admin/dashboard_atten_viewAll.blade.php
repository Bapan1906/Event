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
    <h1>Doctor List</h1>
</div><!-- End Page Title -->

 <div class="card">
    <div class="card-body">
      <p>Welcome <strong>{{ session('name')}}</strong></p>

      	
		<div class="jumbotron">
			<p><strong>@if($verified == 1) Attending @else Not Attending @endif Doctor List</strong></p>
			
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
				  	@foreach($attendingDoc as $cust)
				  		
				  		@php 
				  			
			  				$hours = floor($cust['timeSpend'] / 3600);
							$minutes = floor(($cust['timeSpend'] / 60) % 60);
							
						@endphp
						
				    <tr>
				      <td>{{$i}}</th>
				      <td>{{ $cust['name'] }}</td>
				      <td>{{ $cust['phone'] }}</td>
				      <td>{{ $cust['email'] }}</td>
				      <td>{{ $cust['category'] }}</td>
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

		<br/>&nbsp;
		
		
    </div>

</div> 



</main><!-- End #main -->



 <!-- ======= Footer ======= -->
 @include('includes.admin.footer')