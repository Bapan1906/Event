
<!-- ======= Footer ======= -->
<footer id="footer" class="footer">
    <div class="copyright">
        &copy; Copyright <strong><span>Event</span></strong>. All Rights Reserved
    </div>
</footer><!-- End Footer -->

<a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
        class="bi bi-arrow-up-short"></i></a>

<!-- Vendor JS Files -->
<script src="{{ asset('assets2/vendor/apexcharts/apexcharts.min.js') }}"></script>
<script src="{{ asset('assets2/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets2/vendor/chart.js/chart.umd.js') }}"></script>
<script src="{{ asset('assets2/vendor/echarts/echarts.min.js') }}"></script>
<script src="{{ asset('assets2/vendor/quill/quill.min.js') }}"></script>
<script src="{{ asset('assets2/vendor/simple-datatables/simple-datatables.js') }}"></script>
<script src="{{ asset('assets2/vendor/tinymce/tinymce.min.js') }}"></script>
<script src="{{ asset('assets2/vendor/php-email-form/validate.js') }}"></script>

<!-- Template Main JS File -->
<script src="{{ asset('assets2/js/main.js') }}"></script>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>


<script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>

<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tokenfield/0.12.0/bootstrap-tokenfield.js"></script>


<!-- Question list Filtering -->
<script>
    let clickTimeout;
    let clickCount = 0;

    document.getElementById('resetFilterBtn').addEventListener('click', function () {
        clickCount++;

        if (clickCount === 1) {
            // Wait for double click
            clickTimeout = setTimeout(() => {
                // Single click: remove question_set only
                const url = new URL(window.location.href);
                url.searchParams.delete('question_set'); // remove question set
                window.location.href = url.toString();

                clickCount = 0;
            }, 300); // 300ms threshold for double click
        } else if (clickCount === 2) {
            clearTimeout(clickTimeout);
            // Double click: clear event_id session (trigger controller to forget it)
            window.location.href = "{{ route('dashboard.list.questions', ['reset_all' => true]) }}";
            clickCount = 0;
        }
    });
</script>


</body>



</html>
