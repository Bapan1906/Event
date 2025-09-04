@include('includes.admin.header')
@include('includes.admin.sidebar')

<main id="main" class="main">
    <h1 class="question-h1">Add questions</h1>
    
    <div class="bg-white p-4 ">


    <form action="{{route('store.questions')}}" method="POST">
        @csrf
        <div class="justify-content-center" style="">
            <div class="text-center" >

                <div class="mb-3">
                    <select class="form-control" name="event_id" style=" height: 40px;" required>
                        <option value="" disabled selected>Select an Event</option>
                        @foreach($events as $event)
                            <option value="{{ $event->event_id }}">{{ $event->event_id }} - {{ $event->event_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <input type="text" class="form-control" name="question" placeholder="Add a new question." style=" height: 40px; " required>
                    
                </div>

                
                <div id="options-container">
                    <div class="input-group mb-2">
                        <div class="row w-100 align-items-start">
                            <!-- Option Input - 50% width -->
                            <div class="col-6">
                                <input type="text" class="form-control" name="options[]" placeholder="Enter option" style="height: 40px;" required>
                            </div>

                            <!-- Right Side: Heading + Radio Button -->
                            <div class="col-5">
                                <h6 class="mb-1">Select the Answer</h6>
                                <input type="radio" name="correct_answer" value="0" class="form-check-input" onchange="showCorrectMessage(this)">
                                <span class="correct-message" style="display: none; color: green; margin-left: 5px;">Correct Answer</span>
                            </div>

                            <!-- "+" Button -->
                            <div class="col-1">
                                <button class="btn btn-success" style="height: 40px;" type="button" onclick="addOptionField(this)">+</button>
                            </div>
                        </div>
                    </div>
                </div>


            </div>
        </div>

        
        
        <div class="justify-content-between mb-4 mr-3 mt-3 ml-4 p-2">
            <a class="btn btn-danger" href="{{ route('admin.dashboard') }}">Cancel</a>
            <button type="submit" class="btn btn-success">Submit</button>
        </div>
    </form>

    </div>
</main>

<!-- footer section -->
@include('includes.admin.footer')

<script>
    let optionIndex = 1;

    function addOptionField(button) {
        const container = document.getElementById('options-container');
        const buttons = container.querySelectorAll('button');
        buttons.forEach(btn => btn.style.display = 'none');

        const div = document.createElement('div');
        div.className = 'input-group mb-2';

        const row = document.createElement('div');
        row.className = 'row w-100 align-items-start';

        // Input field
        const inputCol = document.createElement('div');
        inputCol.className = 'col-6';
        const input = document.createElement('input');
        input.type = 'text';
        input.className = 'form-control';
        input.name = 'options[]';
        input.placeholder = 'Enter option';
        input.required = true;
        input.style.height = '40px';
        inputCol.appendChild(input);

        // Radio + Message
        const radioCol = document.createElement('div');
        radioCol.className = 'col-5';
        
        const radio = document.createElement('input');
        radio.type = 'radio';
        radio.name = 'correct_answer';
        radio.value = optionIndex;
        radio.className = 'form-check-input';
        radio.onchange = function() { showCorrectMessage(this); };
        
        const messageSpan = document.createElement('span');
        messageSpan.className = 'correct-message';
        messageSpan.style.display = 'none';
        messageSpan.style.color = 'green';
        messageSpan.style.marginLeft = '5px';
        messageSpan.textContent = 'Correct Answer';
        
        radioCol.appendChild(radio);
        radioCol.appendChild(messageSpan);

        // Add button
        const btnCol = document.createElement('div');
        btnCol.className = 'col-1';
        const btn = document.createElement('button');
        btn.className = 'btn btn-success';
        btn.type = 'button';
        btn.innerText = '+';
        btn.style.height = '40px';
        btn.onclick = function() { addOptionField(this); };
        btnCol.appendChild(btn);

        // Combine all
        row.appendChild(inputCol);
        row.appendChild(radioCol);
        row.appendChild(btnCol);
        div.appendChild(row);
        container.appendChild(div);

        optionIndex++;
    }

    function showCorrectMessage(element) {
        // Hide all messages
        document.querySelectorAll('.correct-message').forEach(span => {
            span.style.display = 'none';
        });
        
        // Find the message span
        let messageSpan = element.nextElementSibling;
        
        // Fallback for first static element
        if (!messageSpan || !messageSpan.classList.contains('correct-message')) {
            const parent = element.parentElement;
            messageSpan = Array.from(parent.children).find(child => 
                child.classList.contains('correct-message')
            );
        }
        
        // Show if found
        if (messageSpan) {
            messageSpan.style.display = 'inline';
        }
    }

    // Initialize first radio button
    document.addEventListener('DOMContentLoaded', function() {
        const firstRadio = document.querySelector('input[name="correct_answer"][value="0"]');
        if (firstRadio) {
            firstRadio.onchange = function() { showCorrectMessage(this); };
        }
    });

    
</script>

