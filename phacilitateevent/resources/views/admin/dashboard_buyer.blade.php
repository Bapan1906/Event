@include('includes.admin.header')
@include('includes.admin.sidebar')

<main id="main" class="main">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  
<div class="pagetitle">
    <h1>Dashboard Management</h1>
</div><!-- End Page Title -->

<div class="card">
  <div class="card-body">
    <p style="margin-left:15px;">Welcome <strong>{{ session('name')}}</strong></p>
      <div class="container">
          <div class="row dashboard">
              <div class="col-sm-4">
                  <div class="card text-white bg-primary mb-3">
                      <div class="card-body">
                        <h5 class="card-title" style="font-size: 30px;">{{ $landpurchases->count() }}</h5>
                          <p class="card-text"> Total Purchases</p>
                      </div>
                  </div>
              </div>
              <div class="col-sm-4">
                  <div class="card text-white bg-logo1 mb-3">
                      <div class="card-body">
                          <h5 class="card-title" style="font-size: 30px;">{{ $landpurchases->where('created_at', '>=', \Carbon\Carbon::now()->startOfYear())->count() }}</h5>
                          <p class="card-text"> Purchases This Year</p>
                      </div>
                  </div>
              </div>
              <div class="col-sm-4">
                  <div class="card text-white bg-logo2 mb-3">
                      <div class="card-body">
                          <h5 class="card-title" style="font-size: 30px;">{{ $landpurchases->where('created_at', '>=', \Carbon\Carbon::now()->startOfMonth())->count() }}</h5>
                          <p class="card-text"> Purchases This Month</p>
                      </div>
                  </div>
              </div>
          </div>
      </div>
      
  </div>
</div>
<div class="card">
    <div class="card-body">
        <div class="container">
            <canvas id="myChart"></canvas>
        </div>
    </div>
</div>
<div class="card">
    <div class="card-body">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <canvas id="myChart2"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    var ctx = document.getElementById('myChart2').getContext('2d');
    var dataValues = {!! json_encode($statusesCount->values()) !!};
    var dataLabels = {!! json_encode($statusesCount->keys()) !!}.map(function(label) {
        return label.replace(/_/g, '-'); 
    });
    var backgroundColors = ['#28166F','#0D6EFD', '#99AE6A', '#6AADA1', '#AD6A76', 'purple', 'pink', 'gray'];

    
    var total = dataValues.reduce(function(a, b) { return a + b; }, 0);
    if (total === 0) {
        
        dataValues = [1];
        dataLabels = ["No data yet"];
        backgroundColors = ["lightgray"];
    }

    var myChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: dataLabels,
            datasets: [{
                data: dataValues,
                backgroundColor: backgroundColors,
            }]
        },
        options: {
            responsive: true,
        }
    });
</script>

</main><!-- End #main -->
<script>
  var ctx = document.getElementById('myChart').getContext('2d');
  var myChart = new Chart(ctx, {
      type: 'bar',
      data: {
          labels: {!! json_encode(config('app.months')) !!}, // Array of month names
          datasets: [{
              label: 'Number of Bookings',
              data: {!! json_encode($purchasesCountByMonth) !!}, // Array of bookings count for each month
              backgroundColor: 'rgba(75, 192, 192, 0.2)',
              borderColor: 'rgba(75, 192, 192, 1)',
              borderWidth: 1
          }]
      },
      options: {
          responsive: true,
          scales: {
              y: {
                  beginAtZero: true
              }
          }
      }
  });
</script>

 <!-- ======= Footer ======= -->
 @include('includes.admin.footer')