@include('includes.admin.header')
@include('includes.admin.sidebar')

<main id="main" class="main">
    <h1>List All the Questions!</h1>
    <div class="border border-secondary">

    <!-- Empty State Check -->
        @if($questions->isEmpty())
            <p>No questions found.</p>
        @else
            <form action="" method="post">
                @csrf
                @foreach($questions as $index => $question)
                    <div class="question-block mb-4 mr-3 mt-3 ml-4 ">
                        <h4>{{ $index + 1 }}. {{ $question->question }}</h4>

                        <!-- Options Check -->
                        @if($question->options)
                            @php
                                $hasValidOptions = false;
                                foreach ($question->options->getAttributes() as $key => $value) {
                                    if (str_starts_with($key, 'option_') && !is_null($value) && trim($value) !== '') {
                                        $hasValidOptions = true;
                                        break;
                                    }
                                }
                            @endphp

                            <!-- Displaying Valid Options -->
                            @if($hasValidOptions)
                                <div class="options">
                                    @foreach($question->options->getAttributes() as $key => $value)
                                        @if(str_starts_with($key, 'option_') && !is_null($value) && trim($value) !== '')
                                            <div class="form-check">
                                                <input type="radio" name="question_{{ $question->id }}" 
                                                       id="option_{{ $question->id }}_{{ $key }}" 
                                                       value="{{ $key }}" class="form-check-input">
                                                <label for="option_{{ $question->id }}_{{ $key }}" 
                                                       class="form-check-label">
                                                    {{ $value }}
                                                </label>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            @else
                                <p>No valid options available for this question.</p>
                            @endif
                        @else
                            <p>No options available for this question.</p>
                        @endif
                    </div>
                @endforeach
                
                <div class="d-flex justify-content-between">
                    <a class="btn btn-danger" href="{{ route('admin.dashboard') }}">Cancel</a>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </form>
        @endif
    </div>
</main>

<!-- ======= Footer ======= -->
@include('includes.admin.footer')