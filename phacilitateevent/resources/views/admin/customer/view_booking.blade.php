@include('includes.admin.header')
@include('includes.admin.sidebar')


<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css">

<style>
.accordion {
  background-color: #eee;
  color: #444;
  /*color: #FFF;*/
  cursor: pointer;
  padding: 18px;
  width: 100%;
  border: none;
  text-align: left;
  outline: none;
  font-size: 15px;
  transition: 0.4s;
}

.active, .accordion:hover {
  background-color: #ccc;
  /*background-color:#0d6efd;*/
}

.panel {
  padding: 0 18px;
  display: none;
  background-color: white;
  overflow: hidden;
}
</style>
<main id="main" class="main">
  
    <div class="pagetitle"> 
          <h1>Booking View </h1>
       
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="#">Admin</a></li>
          <li class="breadcrumb-item"><a href="javascript:void(0);">Booking</a></li>
          <li class="breadcrumb-item active1">View</li>
        </ol>
      </nav>

      
    </div>

        <div>
        @if (session()->has('message'))
            <div class="alert alert-success">
                {{ session('message') }}
            </div>
        @endif
        </div>

    <section class="section">
      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <!-- <h5 class="card-title">Sale-a-Property/Prebooking list</h5> -->
             
              <!-- Table with stripped rows -->

              <button class="accordion">Payment Information</button>
                <div class="panel" style="margin-top: 15px; display: block;">
                  <div class="row">
                    
                      <div class="col-lg-6"><p><strong>Rate per Katha: </strong> @if($otherPlotDetails['rate_per_kh']!='') <i class="fa fa-inr" aria-hidden="true"></i>{{$otherPlotDetails['rate_per_kh']}} @else Nill @endif</p></div>
                      <div class="col-lg-6"><p><strong> Total Plot Value: </strong>@if($otherPlotDetails['plot_total_value']!='') <i class="fa fa-inr" aria-hidden="true"></i>{{$otherPlotDetails['plot_total_value']}} @else Nill @endif</p></div>
                    
                      <div class="col-lg-6">
                        <p><strong>Payment Type:</strong> @if($otherPlotDetails['payment_type']!=''){{$otherPlotDetails['payment_type']}} @else Nill @endif</p>
                        </div>
                      <div class="col-lg-6"><p><strong> Discount Amount: </strong> @if($otherPlotDetails['discount_amount']!='')<i class="fa fa-inr" aria-hidden="true"></i>{{$otherPlotDetails['discount_amount']}} @else Nill @endif</p></div>
                   
                      <div class="col-lg-6"><p><strong>Locking Amount: </strong> @if($otherPlotDetails['locking_amount']!='')<i class="fa fa-inr" aria-hidden="true"></i>{{$otherPlotDetails['locking_amount']}} @else Nill @endif</p></div>
                      <div class="col-lg-6"><p><strong> Transaction ID:</strong> @if($otherPlotDetails['transaction_id']!=''){{$otherPlotDetails['transaction_id'] }} @else Nill @endif</p></div>
                   
                                    <div class="col-lg-6">
                                        <p>
                                            <strong>Booking Amount: </strong>
                                            <i class="fa fa-inr"
                                                aria-hidden="true"></i>{{ $additionalData->booking_amount ?? 'Nill' }}
                                        </p>

                                    </div>
                                    <div class="col-lg-6">
                                        <p><strong>Booking Transaction ID:</strong>
                                            {{ $additionalData->booking_transaction_id ?? 'Nill' }}
                                        </p>
                                    </div>
                                    <div class="col-lg-6">
                                        <p><strong>Installment Duration: </strong>
                                            {{ $additionalData->installment_duration ?? 'Nill' }}
                                        </p>
                                    </div>
                                    <div class="col-lg-6">
                                        <p><strong>Special Discount:</strong>
                                            {{ $additionalData->special_discount ?? 'Nill' }}
                                        </p>
                                    </div>
                                    <div class="col-lg-12 text-center">
                                        <p><strong style="font-size: 24px;">Net Amount:</strong>
                                            <span style="font-size: 24px;"><i class="fa fa-inr"
                                                    aria-hidden="true"></i>{{ $additionalData->net_booking_amount ?? $otherPlotDetails['net_value'] - $otherPlotDetails['locking_amount'] }}

                                    </div>
                                </div>

                  </div>
                

              <button class="accordion">Customer Information</button>
                <div class="panel" style="margin-top: 15px; display: block;">
                  <div class="row">
                      <div class="col-lg-6"><p><strong>Customer Name:</strong> {{ $customerDetails->full_name }}</p></div>

                      <div class="col-lg-6"><p><strong>Gurdian Name:</strong> {{ $customerDetails->gurdian_name }}</p>
                        </div>
                   
                      <div class="col-lg-6"><p><strong>Phone Number:</strong> {{ $customerDetails->phone_no }}</p></div>
                      <div class="col-lg-6"><p><strong>Email:</strong> {{ $customerDetails->email }}</p></div>
                      
                    
                      <div class="col-lg-6"><p><strong>Address:</strong> {{ $customerDetails->address }}</p></div>
                      <div class="col-lg-6"><p><strong>Document:</strong> {{ $customerDetails->document_type }} Card  [{{ $customerDetails->document_id}}]</p></div>
                    
                      <div class="col-lg-6"><p><strong>Religion:</strong> {{ $customerDetails->by_faith }}</p></div>
                      
                      <div class="col-lg-6"><p><strong>Nationality:</strong> {{ $customerDetails->nationality }} </p>
                      </div>
                    
                       <div class="col-lg-6"><p><strong>Occupation:</strong> {{ $customerDetails->occupation }} </p>
                      </div>

                      <div class="col-lg-6">
                        <p><strong>Date of Birth:</strong>
                          @if($customerDetails->dob == '0000-00-00')
                            Nill
                          @else
                            {{ \Carbon\Carbon::parse($customerDetails->dob)->format('jS M, Y') }}
                          @endif
                        </p>
                        
                      </div>
                    <div class="col-lg-12 mt-3">
                      <div class="button-container">

                         
                              <button class="btn btn-success" onclick="toggleInstallmentTable()">Show
                                  Installment Details</button>
                          

                      </div>
                  </div>
                  <div style='margin-top: 15px'>
                      @if ($installmentTransactions->isEmpty())
                          <p id="noInstallmentMessage">No installment details available.</p>
                      @else
                          <table id="installmentTable" class="table table-bordered"
                              style="display: none;">
                              <thead>
                                  <tr>
                                      <th scope="col">Installment Amount</th>
                                      <th scope="col">Payment Type</th>
                                      <th scope="col">Due Date</th>
                                      <th scope="col">Payment Date</th>
                                      <th scope="col">Remarks</th>
                                      <th scope="col">Status</th>
                                  </tr>
                              </thead>
                              <tbody>
                                  @foreach ($installmentTransactions as $installment)
                                      <tr>
                                          <td>{{ $installment->installment_amount }}</td>
                                          <td>{{ $installment->payment_type ?? 'No payment information available' }}
                                          </td>
                                          
                                          <td>{{ $installment->payment_date
                                              ? \Carbon\Carbon::parse($installment->payment_date)->format('jS M, Y')
                                              : 'Payment is due' }}
                                          </td>
                                          <td>{{ $installment->payment_update_date
                                              ? \Carbon\Carbon::parse($installment->payment_update_date)->format('jS M, Y')
                                              : 'Payment is due' }}
                                          </td>
                                          <td>{{ $installment->remark ?? 'No remarks available' }}</td>
                                          <td>
                                              @if ($installment->status == 'unpaid')
                                                  <button class="btn btn-danger">Unpaid</button>
                                                  
                                              @else
                                                  <button class="btn btn-success">Paid</button>
                                              @endif
                                          </td>



                                      </tr>
                                  @endforeach
                              </tbody>
                          </table>
                      @endif
                  </div>
                </div>
                </div>

              <button class="accordion">Applicant Information</button>
                <div class="panel" style="margin-top:15px; display: block;">
                  @php 
                    $i=1;
                  @endphp
                  @foreach($customerRestDetails as $crd)
                    <span style="font-weight:bold; text-decoration: underline;">Applicant - {{$i}}</span><br/>&nbsp;
                    <div class="row">
                      <div class="col-lg-12">
                        <div class="col-lg-6"><p><strong>Applicant Name:</strong> {{ $crd->applicant_name }}</p>
                        </div>
                          
                        <div class="col-lg-6"><p><strong>Gurdian Name:</strong> [ {{ $crd->gurdian_type }} ] {{ $crd->gurdian_name }} </p>
                        </div>
                      </div>

                      <div class="col-lg-12">
                        <div class="col-lg-6"><p><strong>Occupation:</strong> {{ $crd->occupation }}</p>
                        </div>
                          
                        <div class="col-lg-6"><p><strong>Relegian:</strong> {{ $crd->by_faith }} </p>
                        </div>
                      </div>

                      <div class="col-lg-12">
                        <div class="col-lg-6"><p><strong>Nationality:</strong> {{ $crd->nationality }}</p>
                        </div>
                          
                        <div class="col-lg-6"><p><strong>Date of Birth:</strong> {{ \Carbon\Carbon::parse($crd->dob)->format('jS M, Y') }} </p>
                        </div>
                      </div>

                      <div class="col-lg-12">
                        <div class="col-lg-6"><p><strong>Nominee Name:</strong> {{ $crd->nominee_name }}</p>
                        </div>
                          
                        <div class="col-lg-6"><p><strong>Relation with Nominee:</strong> {{ $crd->relationship_with_applicant }} </p>
                        </div>
                      </div>
                    </div>
                    <br/>&nbsp;
                    <?php $i++; ?>
                  @endforeach
                </div>

              <button class="accordion">Agent Information</button>
              <div class="panel" style="margin-top: 15px; display: block;">

                <div class="row">
                    <div class="col-lg-6"><p><strong>Agent Name:</strong> @if($agentDetails->name!=''){{ $agentDetails->name }}@else Nill @endif</p></div>

                    <div class="col-lg-6"><p><strong>Phone Number:</strong> @if($agentDetails->phone_number!=''){{ $agentDetails->phone_number }}@else Nill @endif</p>
                    </div>
                    <div class="col-lg-6"><p><strong>Email:</strong> @if( $agentDetails->email!=''){{ $agentDetails->email }}@else Nill @endif</p></div>

                    <div class="col-lg-6"><p><strong>Commission:</strong>@if($otherPlotDetails['agent_commission']!='') {{$otherPlotDetails['agent_commission']}} % @else Nill @endif</p></div>
                  
                    <div class="col-lg-6">
                      <!-- <p><strong>Category:</strong> @if($fetchCatPercentage!=''){{-- $fetchCatPercentage->category_name --}}@else Nill @endif</p> -->
                    </div>
                </div>
                  <button class="btn btn-success" onclick="toggleCommissionTable()">Show Commission
                    Details</button>

                <div style='margin-top: 15px'>
                    @if ($commissionDetails->isEmpty())
                        <p id="noCommissionMessage">No commission details available.</p>
                    @else
                        <table id="commissionTable" class="table table-bordered"
                            style="display: none;">
                            <thead>
                                <tr>
                                    <th scope="col">Commission Amount</th>
                                    <th scope="col">Payment Type</th>
                                    <th scope="col">Remarks</th>
                                    <th scope="col">Payment Date</th>
                                    <th scope="col">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($commissionDetails as $commission)
                                    <tr>
                                        <td>{{ $commission->commission_amount }}</td>
                                        <td>{{ $commission->payment_type ?? 'No payment information available' }}
                                        </td>
                                        <td>{{ $commission->remark ?? 'No remarks available' }}</td>
                                        <td>{{ $commission->payment_agent_date ?? 'Payment is due' }}
                                        </td>
                                        <td>
                                            @if (request()->session()->get('role_id') == '8d04d6df-586e-11ee-b0ba-505bc2e0fcfe')
                                                <span
                                                    class="btn {{ $commission->agent_status == 'unpaid' ? 'btn-danger' : 'btn-success' }}">
                                                    {{ $commission->agent_status == 'unpaid' ? 'Unpaid' : 'Paid' }}
                                                </span>
                                            @else
                                                @if ($commission->agent_status == 'unpaid')
                                                    <button class="btn btn-danger">Unpaid</button>

                                          
                                                @else
                                                    <button class="btn btn-success">Paid</button>
                                                @endif
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
                
              </div>



              <button class="accordion">Property Information</button>
                <div class="panel" style="margin-top: 15px; display: block;">
                  <div class="row">
                      <div class="col-lg-6"><p><strong>Property Name:</strong> {{$propertyDetails->property_name}}</p></div>
                      <div class="col-lg-6"><p><strong> Company Name:</strong> {{$companyDetails->name}}</p></div>
                    
                      <div class="col-lg-6"><p><strong> Block Number:</strong> {{$propertyDetails->block_no}}</p></div>
                      <div class="col-lg-6">
                          <a href="{{ URL::asset('storage/uploads/property/'.$propertyDetails->blueprint_image)}}" target="_blank">View Image</a>
                      </div>
                  </div>
                </div>



              <button class="accordion">Plots Information</button>
              <div class="panel" style="margin-top: 15px; display: block;">

                  <div class="row">
                      <div class="col-lg-3">
                          <p><strong>Plot No:</strong> {{ $plotDetails->plot_no }}</p>
                      </div>
                      <div class="col-lg-3">
                        <strong>Plot Area:</strong> @if($otherPlotDetails['plot_kh']=='') Nill @else {{ $otherPlotDetails['plot_kh'] }} Katha
                        @endif
                      </div>
                      <div class="col-lg-3">
                        <strong>Plot Chatak:</strong> @if( $otherPlotDetails['plot_ch'] == '') Nill @else {{ $otherPlotDetails['plot_ch'] }} Chatak @endif
                      </div>

                      <div class="col-lg-3">
                        <strong>Plot Sqft:</strong> @if($otherPlotDetails['plot_sqft'] == '') Nill @else {{ $otherPlotDetails['plot_sqft'] }} sqft @endif</div>
                    
                      <div class="col-lg-3">
                        <strong>Plot Width:</strong> @if( $otherPlotDetails['plot_width'] == '') Nill @else {{ $otherPlotDetails['plot_width'] }} m. @endif
                      </div>
                      <div class="col-lg-3">
                        <strong>Plot Length:</strong> @if( $otherPlotDetails['plot_length'] == '') Nill @else {{ $otherPlotDetails['plot_length'] }} m. @endif
                      </div>

                      <div class="col-lg-3">
                        <strong>Plot Type:</strong> @if($otherPlotDetails['plot_type'] == '') Nill @else {{ $otherPlotDetails['plot_type'] }} @endif
                      </div>
                      <div class="col-lg-3">
                        <p><strong>Block Number:</strong> {{ $otherPlotDetails['deed_no'] != '' ? $otherPlotDetails['deed_no'] : 'Nill' }}</p>
                    </div>
                    
              </div>
              
          </div>
          <button class="accordion">After Purchase Section</button>
          <div class="panel" style="margin-top: 15px; display: block;">

              <div class="row">
                
                  <div class="col-lg-3">
                    <label for="document_url"> Dalil:</label>
                    <p>
                        @if (!empty($otherPlotDetails['dalil']))
                        <a href="{{ asset('storage/uploads/customer/' . $otherPlotDetails['dalil']) }}" target="_blank">
                            View Document
                        </a>
                    @else
                        No Dalil uploaded.
                    @endif
                    
                    </p>
                </div>
                  <div class="col-lg-3">
                    <strong>Deed No.:</strong> @if($otherPlotDetails['deed_no']=='') Nill @else {{ $otherPlotDetails['deed_no'] }} 
                    @endif
                  </div>
                  <div class="col-lg-3">
                    <strong>Deed Handover Status:</strong> {{ $otherPlotDetails['deed_status']}}
                  </div>

                  <div class="col-lg-3">
                    <strong>Mutation Status:</strong> {{ $otherPlotDetails['mutation_status']}}</div>
                
                  <div class="col-lg-3">
                    <strong>Mutation No.:</strong> @if( $otherPlotDetails['mutation_no'] == '') Nill @else {{ $otherPlotDetails['mutation_no'] }}  @endif
                  </div>
                  <div class="col-lg-3">
                    <strong>Mutation Document Handover Status:</strong> {{$otherPlotDetails['mutation_handover']}}
                  </div>

                  <div class="col-lg-3">
                    <strong>Conversion Status:</strong> {{ $otherPlotDetails['conversion_status']}}
                  </div>
                  <div class="col-lg-3">
                    <p><strong>Conversion Certificate Handover Status:</strong> {{ $otherPlotDetails['certificate_handover']}}
                </div>
                
          </div>
            </div>
              <!-- End Table with stripped rows -->

            </div>
          </div>

        </div>
        
      </div>
    </section>

  
  </main><!-- End #main -->


<!-- ======= Footer ======= -->


<script>
var acc = document.getElementsByClassName("accordion");
var i;

for (i = 0; i < acc.length; i++) {
  acc[i].addEventListener("click", function() {
    this.classList.toggle("active");
    var panel = this.nextElementSibling;
    if (panel.style.display === "block") {
      panel.style.display = "none";
    } else {
      panel.style.display = "block";
    }
  });
}
function toggleCommissionTable() {
        var table = document.getElementById('commissionTable');
        var noCommissionMessage = document.getElementById('noCommissionMessage');

        if (table.style.display === 'none') {
            table.style.display = 'table';
            noCommissionMessage.style.display = 'none';
        } else {
            table.style.display = 'none';
            noCommissionMessage.style.display = 'block';
        }
    }

function toggleInstallmentTable() {
  var table = document.getElementById('installmentTable');
  var noInstallmentMessage = document.getElementById('noInstallmentMessage');

  if (table.style.display === 'none') {
      table.style.display = 'table';
      noInstallmentMessage.style.display = 'none';
  } else {
      table.style.display = 'none';
      noInstallmentMessage.style.display = 'block';
  }
}
</script>
  

@include('includes.admin.footer')
 




