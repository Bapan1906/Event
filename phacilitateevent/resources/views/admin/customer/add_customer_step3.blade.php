@include('includes.admin.header')
@include('includes.admin.sidebar')
<main id="main" class="main">

    <div class="pagetitle">
        <h1>Buyer Process | Step -3 | Register Customer</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Admin</a></li>
                <li class="breadcrumb-item"><a href="javascript:void(0);">Customer</a></li>
                <li class="breadcrumb-item active"><a href="{{ url('connect/user/customer-list') }}">List</a></li>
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




        <form action="{{ route('customer.add3') }}" method="POST">
            @csrf


            @if (!is_null($applicant))
                <div class="applicant-section">
                    <h3>Applicant- {{ $applicant->applicant_number }}</h3>
                    <input type="hidden" name="applicant_id[]" value="{{ $applicant->id }}">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="applicant_name" style="margin-top: 11px">Applicant Name <span
                                        style="color:#FF0000;"> *</span></label>
                                <input type="text" class="form-control" name="applicant_name[]"
                                    value="{{ $applicant->applicant_name }}" placeholder="Applicant Name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="gurdian_type" style="margin-top: 11px">Guardian Type <span
                                        style="color:#FF0000;"> *</span></label>
                                <select class="form-control" name="gurdian_type[]" required>
                                    <option value="S/O" @if ($applicant->gurdian_type === 'S/O') selected @endif>S/O
                                    </option>
                                    <option value="D/O" @if ($applicant->gurdian_type === 'D/O') selected @endif>D/O
                                    </option>
                                    <option value="W/O" @if ($applicant->gurdian_type === 'W/O') selected @endif>W/O
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="gurdian_name" style="margin-top: 11px">Guardian Name <span
                                        style="color:#FF0000;"> *</span></label>
                                <input type="text" class="form-control" name="gurdian_name[]"
                                    value="{{ $applicant->gurdian_name }}" placeholder="Guardian Name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="occupation" style="margin-top: 11px">Occupation <span
                                        style="color:#FF0000;"> *</span></label>
                                <input type="text" class="form-control" name="occupation[]"
                                    value="{{ $applicant->occupation }}" placeholder="Occupation" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group" style="margin-top: 11px">
                                <label for="by_faith">Religion <span style="color:#FF0000;"> *</span></label>
                                <select class="form-control" name="by_faith[]" required>
                                    <option value="" disabled selected>Select Religion</option>
                                    <option value="Hindu" @if ($applicant->by_faith == 'Hindu') selected @endif>Hindu
                                    </option>
                                    <option value="Muslim" @if ($applicant->by_faith == 'Muslim') selected @endif>Muslim
                                    </option>
                                    <option value="Christian" @if ($applicant->by_faith == 'Christian') selected @endif>
                                        Christian</option>
                                    <option value="Sikh" @if ($applicant->by_faith == 'Sikh') selected @endif>Sikh
                                    </option>
                                    <option value="Jain" @if ($applicant->by_faith == 'Jain') selected @endif>Jain
                                    </option>
                                    <option value="Other" @if ($applicant->by_faith == 'Other') selected @endif>Other
                                    </option>
                                    <!-- Add more options as needed -->
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nationality" style="margin-top: 11px">Nationality <span
                                        style="color:#FF0000;"> *</span></label>
                                <input type="text" class="form-control" name="nationality[]"
                                    value="{{ $applicant->nationality }}" placeholder="Nationality" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nominee_name" style="margin-top: 11px">Nominee Name <span
                                        style="color:#FF0000;"> *</span></label>
                                <input type="text" class="form-control" name="nominee_name[]"
                                    value="{{ $applicant->nominee_name }}" placeholder="Nominee Name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="relationship_with_applicant" style="margin-top: 11px">Relationship with Applicant <span style="color:#FF0000;"> *</span></label>
                                <select class="form-control" name="relationship_with_applicant[]" required>
                                    <option value="" disabled>Select Relationship</option>
                                    <option value="Spouse" {{ $applicant->relationship_with_applicant == 'Spouse' ? 'selected' : '' }}>Spouse</option>
                                    <option value="Parent" {{ $applicant->relationship_with_applicant == 'Parent' ? 'selected' : '' }}>Parent</option>
                                    <option value="Sibling" {{ $applicant->relationship_with_applicant == 'Sibling' ? 'selected' : '' }}>Sibling</option>
                                    <option value="Child" {{ $applicant->relationship_with_applicant == 'Child' ? 'selected' : '' }}>Child</option>
                                    <option value="Other" {{ $applicant->relationship_with_applicant == 'Other' ? 'selected' : '' }}>Other</option>
                                    <!-- Add more options as needed -->
                                </select>
                            </div>
                            
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="dob" style="margin-top: 11px">Date of Birth <span
                                    style="color:#FF0000;"> *</span></label>
                            <input type="date" class="form-control" name="dob[]" value="{{ $applicant->dob }}"
                                placeholder="Date of Birth" required>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Add More Applicants -->
            <button type="button" class="btn btn-primary" id="addApplicant" style="margin: 20px 0px 10px 0px;">Add
                More Applicants</button>

            <!-- Submit All Applicants -->
            <div style = "display: flex;
                justify-content: center;
                margin-top: 14px;"
                id="button1" onClick="return check();">
                <button type="submit" value = "submit"
                    style = "border: 0px;
                padding: 10px;
                width: 120px;
                border-radius: 5px;
                background-color: navy;
                color: white;">Proceed</button>

                &nbsp; &nbsp;
                <a href="{{ route('sale-a-property.prebooking-form.step2', $customerId) }}"
                    style = "border: 0px;
                padding: 10px; width: 120px; border-radius: 5px;
                background-color: navy;
                color: white;">Back</a>
        </form>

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
@include('includes.admin.footer')

<script>
    let addApplicantButton = document.getElementById('addApplicant');
    let applicantsSection = document.querySelector('form');
    let usedApplicantNumbers = [1]; // Initialize with 1 for the existing applicant

    addApplicantButton.addEventListener('click', function() {
        let totalApplicants = document.querySelectorAll('.applicant-section').length;
        if (totalApplicants < 6) {
            let availableNumbers = [2, 3, 4, 5, 6].filter(num => !usedApplicantNumbers.includes(num));
            if (availableNumbers.length > 0) {
                let nextApplicantNumber = availableNumbers[0];
                usedApplicantNumbers.push(nextApplicantNumber);
                let additionalApplicant = document.createElement('div');
                additionalApplicant.classList.add('applicant-section');
                additionalApplicant.innerHTML = `
                    
                <h3>Applicant- ${nextApplicantNumber}</h3>
     
          <div class="row">
              <div class="col-md-6">
                  <div class="form-group">
                      <label for="applicant_name" style="margin-top: 11px">Applicant Name <span style="color:#FF0000;"> *</span></label>
                      <input type="text" class="form-control" name="applicant_name[]" placeholder="Applicant Name" required>
                  </div>
              </div>
              <div class="col-md-6">
                  <div class="form-group">
                      <label for="gurdian_type" style="margin-top: 11px">Guardian Type <span style="color:#FF0000;"> *</span></label>
                      <select class="form-control" name="gurdian_type[]" placeholder="Guardian Type" required>
                          <option value="S/O">S/O</option>
                          <option value="D/O">D/O</option>
                          <option value="W/O">W/O</option>
                      </select>
                  </div>
              </div>
          </div>
          
          <!-- Repeat the pattern for other input fields -->
          <div class="row">
              <div class="col-md-6">
                  <div class="form-group">
                      <label for="gurdian_name" style="margin-top: 11px">Guardian Name <span style="color:#FF0000;"> *</span></label>
                      <input type="text" class="form-control" name="gurdian_name[]" placeholder="Guardian Name" required>
                  </div>
              </div>
              <div class="col-md-6">
                  <div class="form-group">
                      <label for="occupation" style="margin-top: 11px">Occupation <span style="color:#FF0000;"> *</span></label>
                      <input type="text" class="form-control" name="occupation[]" placeholder="Occupation" required>
                  </div>
              </div>
          </div>
          
          <!-- Continue the same pattern for other input fields -->
          
          <div class="row">
            <div class="col-md-6">
    <div class="form-group" style="margin-top: 11px">
        <label for="by_faith">Religion <span style="color:#FF0000;"> *</span></label>
        <select class="form-control" name="by_faith[]">
            <option value="" disabled selected>Select Religion</option>
            <option value="Hindu">Hindu</option>
            <option value="Muslim">Muslim</option>
            <option value="Christian">Christian</option>
            <option value="Sikh">Sikh</option>
            <option value="Jain">Jain</option>
            <option value="Other">Other</option>
            <!-- Add more options as needed -->
        </select>
    </div>
</div>

              <div class="col-md-6">
                  <div class="form-group">
                      <label for="nationality" style="margin-top: 11px">Nationality <span style="color:#FF0000;"> *</span></label>
                      <input type="text" class="form-control" name="nationality[]" placeholder="Nationality" required>
                  </div>
              </div>
          </div>
          
          <!-- Adding the rest of the fields in a similar way -->
  
          <div class="row">
              <div class="col-md-6">
                  <div class="form-group">
                      <label for="nominee_name" style="margin-top: 11px">Nominee Name <span style="color:#FF0000;"> *</span></label>
                      <input type="text" class="form-control" name="nominee_name[]" placeholder="Nominee Name" required>
                  </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
    <label for="relationship_with_applicant" style="margin-top: 11px">Relationship with Applicant <span style="color:#FF0000;"> *</span></label>
    <select class="form-control" name="relationship_with_applicant[]" required>
        <option value="" disabled selected>Select Relationship</option>
        <option value="Spouse">Spouse</option>
        <option value="Parent">Parent</option>
        <option value="Sibling">Sibling</option>
        <option value="Child">Child</option>
        <option value="Other">Other</option>
        <!-- Add more options as needed -->
    </select>
</div>

              </div>
          </div>
  
          <div class="row">
              <div class="col-md-6">
                  <div class="form-group">
                      <label for="dob" style="margin-top: 11px">Date of Birth <span style="color:#FF0000;"> *</span></label>
                      <input type="date" class="form-control" name="dob[]" placeholder="Date of Birth" required>
                  </div>
              </div>
          </div>
         
          <button type="button" class="remove-applicant" style="background-color: red; color: white; border: none; border-radius: 5px; padding: 8px 16px; cursor: pointer; margin-top:10px; margin-bottom:10px;">Remove</button>
      
  
  
                `;
                applicantsSection.insertBefore(additionalApplicant, addApplicantButton);
                attachRemoveEvent();
            } else {
                alert('You have reached the limit of 6 applicants!');
            }
        } else {
            alert('You have reached the limit of 6 applicants!');
        }
    });

    function attachRemoveEvent() {
        let removeButtons = document.querySelectorAll('.remove-applicant');
        removeButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.target.parentNode.remove();
                const applicantNumber = parseInt(e.target.parentNode.querySelector('h3').textContent
                    .split(' ')[1]);
                const index = usedApplicantNumbers.indexOf(applicantNumber);
                if (index > -1) {
                    usedApplicantNumbers.splice(index, 1);
                }
            });
        });
    }

    attachRemoveEvent();
</script>
