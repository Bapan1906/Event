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
			
				<table>
				    <tr>
				      	<th scope="col">#</th>
				      	<th scope="col">Facility</th>
				      	<th scope="col">Time</th>
				    </tr>
				  
				  <tbody>
				  	@php $i=1; @endphp

				  	@if(!empty($outPut))
					  	@foreach($outPut as $custSpent)

					    <tr>
					      	<td>{{$i}}</th>
					      	<td>{{ $custSpent['facilitated_items'] }}</td>
					        <td>{{$custSpent['actualTime']}}</td>
					    </tr>
					    @php $i++;  @endphp
					   	@endforeach
					@else

                        <tr>
                            <td colspan="3">No record Found</td>
                        </tr>
                    @endif

				    
				  </tbody>
				</table>
			
		</div>

		<br/>&nbsp;

		<div class="jumbotron">
            
                <table>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Facility</th>
                        <th scope="col">Time</th>
                    </tr>
                  
                  <tbody>
                    @if(!empty($outPut2))
                        @php $i=1; @endphp
                        @foreach($outPut2 as $custSpent2)

                        <tr>
                            <td>{{$i}}</th>
                            <td>{{ $custSpent2['facilitated_items'] }}</td>
                            <td>{{$custSpent2['actualTime']}}</td>
                        </tr>
                        @php $i++;  @endphp
                        @endforeach
                    @else

                        <tr>
                            <td colspan="3">No record Found</td>
                        </tr>
                    @endif
                    
                  </tbody>
                </table>
            <a href="{{route('admin.attendance.viewAll', ['verified' => $event])}}" style="float:right; font-weight:bold;">Back</a>
        </div>
		
		
    </div>

</div> 



</main><!-- End #main -->



 <!-- ======= Footer ======= -->
 @include('includes.admin.footer')