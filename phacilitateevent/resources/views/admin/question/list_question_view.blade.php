@include('includes.admin.header')
@include('includes.admin.sidebar')

<main id="main" class="main">
    <h1 class="question-h1">List All the Questions!</h1>

    <form method="GET" action="{{ route('questions.search') }}" class="mb-4">
        <div class="row align-items-end">
            <div class="col-md-4">
                <label for="event_id" class="form-label">Filter by Event</label>
                <select name="event_id" id="event_id" class="form-select" onchange="this.form.submit()">
                    <option value="">-- All Events --</option>
                    @foreach($events as $event)
                        <option value="{{ $event->event_id }}" {{ request('event_id') == $event->event_id ? 'selected' : '' }}>
                            {{ $event->event_name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </form>


    <div class="bg-white p-4">
        @if($questions->isEmpty())
            <p>No questions found.</p>
        @else
            @foreach($questions as $index => $question)
                <div class="question-block mb-4 p-3 border rounded shadow-sm">
                    <h5 class="mb-3">{{ $index + 1 }}. {{ $question->question }}</h5>

                    @if($question->options instanceof \Illuminate\Database\Eloquent\Collection && $question->options->count())
                        @foreach($question->options as $optIndex => $option)
                            <div class="form-check mb-2">
                                <input type="radio"
                                       class="form-check-input"
                                       disabled
                                       {{ $option->answer === 'correct' ? 'checked' : '' }}>
                                <label class="form-check-label">
                                    {{ $option->option }}
                                    @if($option->answer === 'correct')
                                        <span class="text-success fw-bold"> (Correct)</span>
                                    @endif
                                </label>
                            </div>
                        @endforeach
                    @else
                        <p class="text-muted">No options available for this question.</p>
                    @endif
                </div>
            @endforeach
        @endif
    </div>
</main>

@include('includes.admin.footer')