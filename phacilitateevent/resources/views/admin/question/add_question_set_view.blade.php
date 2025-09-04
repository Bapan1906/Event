@include('includes.admin.header')
@include('includes.admin.sidebar')

<main id="main" class="main">
    <h1 class="mb-4">Add Question Set</h1>

    <form method="post" action="{{route('dashboard.question.save')}}" class="card p-4 shadow-sm">
        @csrf

         <!-- {{-- Conditional Event Dropdown / Hidden --}} -->
        @if(session('event_id'))
            <input type="hidden" name="event_id" value="{{ session('event_id') }}">
            <div class="mb-3">
                <label class="form-label"><strong>Event:</strong> {{ session('event_id') }}</label>
            </div>
        @else
            <div class="mb-3">
                <label for="event_id" class="form-label">Select Event</label>
                <select name="event_id" id="event_id" class="form-select" required>
                    <option value="">Choose an Event</option>
                    @foreach($events as $event)
                        <option value="{{ $event->event_id }}">{{ $event->event_name }}</option>
                    @endforeach
                </select>
            </div>
        @endif

        <div class="mb-3">
            <label for="question_list" class="form-label">Question List</label>
            <input type="text" name="question_list" id="question_list" class="form-control" placeholder="Add a question list">
        </div>

        <div class="d-flex justify-content-between">
            <a href="{{route('dashboard.question.set')}}" class="btn btn-outline-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">Submit</button>
        </div>
    </form>
</main>

@include('includes.admin.footer')
