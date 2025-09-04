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
		        <div class="col-md-4 d-flex">
		            <div class="card border-info mx-sm-1 p-4 flex-fill">
		                <!-- <div class="card border-info shadow text-info p-3 my-card" ><span class="fa fa-car" aria-hidden="true"></span></div> -->
		                <div class="text-info text-center mt-3"><h4>Total Customer</h4></div>
		                <div class="text-info text-center mt-2"><h1>{{ $totalCustomers }}</h1></div>
		            </div>
		        </div>
		        <div class="col-md-4 d-flex">
		            <div class="card border-success mx-sm-1 p-4 flex-fill">
		                <!-- <div class="card border-success shadow text-success p-3 my-card"><span class="fa fa-eye" aria-hidden="true"></span></div> -->
		                <div class="text-success text-center mt-3"><h4>Total Category</h4></div>
		                <div class="text-success text-center mt-2"><h1>{{ $totalCategories }}</h1></div>
		            </div>
		        </div>
		        <div class="col-md-4 d-flex">
		            <div class="card border-danger mx-sm-1 p-4 flex-fill">
		                <!-- <div class="card border-danger shadow text-danger p-3 my-card" ><span class="fa fa-heart" aria-hidden="true"></span></div> -->
		                <div class="text-danger text-center mt-3"><h4>Last Event</h4></div>
		                <div class="text-danger text-center mt-2">
		                	@if(!empty($lastEvent))
		                		<h1>{{ $lastEvent }}</h1>
		                	@else

		                	@endif
		               	</div>
		            </div>
		        </div>
			</div>
		</div>

		@if(!empty($lastEvent))
			<div class="jumbotron">
				<div class="row w-100">
			        <div class="col-md-4 d-flex">
			            <div class="card border-info mx-sm-1 p-4 flex-fill">
			                <!-- <div class="card border-info shadow text-info p-3 my-card" ><span class="fa fa-car" aria-hidden="true"></span></div> -->
			                <div class="text-danger text-center mt-3"><h4>Total Customer of {{ $lastEvent }}</h4></div>
			                <div class="text-info text-center mt-2"><h1>{{ $totEventDocCount }}</h1></div>
			            </div>
			        </div>

			        <div class="col-md-4 d-flex">
			            <div class="card border-success mx-sm-1 p-4 flex-fill">
			                <!-- <div class="card border-success shadow text-success p-3 my-card"><span class="fa fa-eye" aria-hidden="true"></span></div> -->
			                <div class="text-success text-center mt-3"><h4>Total Not verified Customer of {{ $lastEvent }}</h4></div>
			                <div class="text-success text-center mt-2"><h1>{{ $totInactiveEventDocCount }}</h1></div>
			            </div>
			        </div>
			        
				</div>
			</div>
		
			<br/>&nbsp;

			<div class="jumbotron">
				<p><strong>Category Wise Customer Count</strong></p>
				<table>
					  
					    <tr>
					      <th>#</th>
					      <th>Category Name</th>
					      <th>Customer Count</th>
					      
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

			<br/>&nbsp;

			<div class="jumbotron">
				<p><strong>Facility Wise Customer Count</strong></p>
				<table>
					  
					    <tr>
					      <th>#</th>
					      <th>Facility</th>
					      <th>Customer Count</th>
					      
					    </tr>
					  
					  <tbody>
					  	@php $i=1; @endphp
					  	@foreach($newArray2 as $new2)
					    <tr>
					      <td>{{$i}}</th>
					      <td>{{ $new2['facility'] }}</td>
					      <td>{{ $new2['docCount'] }}</td>
					      
					    </tr>
					    @php $i++;  @endphp
					   	@endforeach
					    
					  </tbody>
					</table>
			</div>
		

		@else
    <div class="card border-warning mt-3 mx-1 me-4">
        <div class="card-body text-center text-warning">
            <h5>{{ $prompt }}</h5>
        </div>
    </div>
@endif
    </div>

</div> 



</main><!-- End #main -->



 <!-- ======= Footer ======= -->
 @include('includes.admin.footer')