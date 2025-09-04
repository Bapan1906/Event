@include('quiz_layout.header_view')

<section class="quiz-bg">
    <div class="quiz-text container">
        <h1>Event Code: {{ $eventCode }}</h1>
        <h2>Welcome to the quiz for event <strong>{{ $eventCode }}</strong>. Answer the questions below.</h2>
    </div>

    <div class="d-flex justify-content-center align-items-center min-vh-100 px-3 py-5 quiz-q">
        <div class="quiz-card bg-white" style="width: 100%; max-width: 500px; min-height: 400px;">
            <div class="card-header">
                <div class="question-counter">
                    Question <span id="currentQuestion">1</span> of <span id="totalQuestions">3</span>
                </div>
                <div class="progress">
                    <div class="progress-bar" id="progressBar" role="progressbar" style="width: 33%"></div>
                </div>
            </div>
            <div class="card-body">
                <h5 class="card-title mb-4" id="questionText">Question text</h5>
                <form id="optionList" class="mb-4"></form>

                <div class="d-flex justify-content-between mt-4">
                    <button class="btn btn-secondary" id="prevBtn" style="display: none;">Previous</button>
                    <button class="btn btn-primary" id="nextBtn" disabled>Next</button>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Safe JSON output --}}
<script>
    const quizData = @json($quizData);
    const eventCode = "{{ $eventCode }}";
</script>

{{-- main JS logic --}}
<script src="{{ asset('js/script.js') }}"></script>

@include('quiz_layout.footer_view', ['eventCode' => $eventCode])

