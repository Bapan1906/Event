@include('includes.admin.header')
@include('includes.admin.sidebar')

<main id="main" class="main">
    <h1>Add questions</h1>

    <form action="{{route('store.questions')}}" method="POST">
        @csrf
        <div class="d-flex justify-content-center" style="min-height: 70vh;">
            <div class="text-center">

                <div class="mb-3">
                    <select class="form-control" name="event_id" style="width: 800px; height: 40px;" required>
                        <option value="" disabled selected>Select an Event</option>
                        @foreach($events as $event)
                            <option value="{{ $event->event_id }}">{{ $event->event_id }} - {{ $event->event_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <input type="text" class="form-control" name="question" placeholder="Add a new question." style="width: 800px; height: 60px;" required>
                </div>

                <div id="options-container">
                    <div class="input-group mb-2">
                        <input type="text" class="form-control" name="options[]" placeholder="Enter option" style="height: 40px;" required>
                        <button class="btn btn-success ms-2 fw-bold" type="button" onclick="addOptionField(this)">+</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between">
            <a class="btn btn-danger" href="{{ route('admin.dashboard') }}">Cancel</a>
            <button type="submit" class="btn btn-primary">Submit</button>
        </div>
    </form>
</main>

<!-- footer section -->
@include('includes.admin.footer')

<script>
    function addOptionField(button) {
        const container = document.getElementById('options-container');
        const optionFields = container.querySelectorAll('.input-group');

        // Limit to 5 options
        if (optionFields.length >= 5) return;

        // Hide all "+" buttons
        const buttons = container.querySelectorAll('button');
        buttons.forEach(btn => btn.style.display = 'none');

        // Create new input group
        const div = document.createElement('div');
        div.className = 'input-group mb-2';

        const input = document.createElement('input');
        input.type = 'text';
        input.className = 'form-control';
        input.name = 'options[]';
        input.placeholder = 'Enter option';
        input.required = true;
        input.style.height = '40px';

        const btn = document.createElement('button');
        btn.className = 'btn btn-success ms-2 fw-bold';
        btn.type = 'button';
        btn.innerText = '+';
        btn.onclick = function () {
            addOptionField(this);
        };

        div.appendChild(input);
        div.appendChild(btn);
        container.appendChild(div);

        if (container.querySelectorAll('.input-group').length >= 5) {
            btn.style.display = 'none';
        }
    }
</script>
