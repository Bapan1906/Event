@include('includes.admin.header')
@include('includes.admin.sidebar')
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css">
<main id="main" class="main">
    <span style="float:right;">
        <a href="{{ route('agent.commission.index') }}" class="btn btn-info float-right-side">Add New</a>
    </span>

    <div class="pagetitle">
        <h1>QR Code Generator</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Admin</a></li>
                <li class="breadcrumb-item active"><a href="{{ url('connect/sitesettings') }}">Site Settings</a></li>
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

    <section id="services" class="services">
        <div class="container">

            <div class="section-title" data-aos="fade-up">
                <h2>Generate QR Code</h2>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="box" data-aos="fade-up" data-aos-delay="200">
                        <form id="qrForm" class="form-inline justify-content-center" onsubmit="return false;">
                            <div class="row w-100">
                                <div class="col-md-12 mb-2">
                                    <label for="customerSelect" class="sr-only">Select Customer</label>
                                    <select class="form-control w-100" id="customerSelect" required>
                                        <option value="">Select Customer</option>
                                        @foreach ($customers as $customer)
                                            <option value="{{ $customer->qr_id }}">{{ $customer->full_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <button type="button" class="btn btn-primary w-100"
                                        onclick="generateQRCode()">Generate QR Code</button>
                                </div>
                            </div>
                        </form>
                        <div class="text-center mt-2" id="qrcode"></div>
                        <div class="text-center mt-2">
                            <div style="display: inline-block;">
                                <button id="downloadBtn" class="btn btn-success" onclick="downloadQRCode()"
                                    style="display: none;">Download QR Code</button>
                            </div>
                            <div style="display: inline-block;">
                                <button id="shareBtn" class="btn btn-info" onclick="shareQRCode()"
                                    style="display: none;">Share QR Code via Email</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
</main>

<script src="https://cdn.rawgit.com/davidshimjs/qrcodejs/gh-pages/qrcode.min.js"></script>
<script>
    function generateQRCode() {
        const customerSelect = document.getElementById('customerSelect');
        const selectedCustomerId = customerSelect.value;

        if (selectedCustomerId === "") {
            alert("Please select a customer");
            return;
        }

        const qrcodeDiv = document.getElementById('qrcode');
        qrcodeDiv.innerHTML = ""; // Clear previous QR code
        new QRCode(qrcodeDiv, {
            text: selectedCustomerId, // Use the selected customer's qr_id
            width: 128,
            height: 128,
        });
        document.getElementById('downloadBtn').style.display = 'block';
        document.getElementById('shareBtn').style.display = 'block';
    }

    function downloadQRCode() {
        const qrImage = document.getElementById('qrcode').querySelector('img');
        const link = document.createElement('a');
        link.href = qrImage.src;
        link.download = 'qrcode.png';
        link.click();
    }

    function shareQRCode() {
        // Get the QR image
        const qrImage = document.getElementById('qrcode').querySelector('img');

        // Convert the image to a data URL
        const canvas = document.createElement('canvas');
        const ctx = canvas.getContext('2d');
        canvas.width = qrImage.width;
        canvas.height = qrImage.height;
        ctx.drawImage(qrImage, 0, 0);
        const dataUrl = canvas.toDataURL('image/png');

        // Get the CSRF token from the meta tag
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // Get the selected customer's qr_id
        const customerSelect = document.getElementById('customerSelect');
        const selectedCustomerId = customerSelect.value;

        if (selectedCustomerId === "") {
            alert("Please select a customer");
            return;
        }

        // Send the QR image data to the server via AJAX
        $.ajax({
            type: 'POST',
            url: "{{ route('qr.mail') }}", // Using the named route 'qr.mail'
            data: {
                qrData: dataUrl,
                customerId: selectedCustomerId
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Include CSRF token in the headers
            },
            success: function (response) {
                alert(response.message); // Display success or error message
            },
            error: function (xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    }


</script>

@include('includes.admin.footer')

<!-- ======= Footer ======= -->