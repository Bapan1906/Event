@include('includes.admin.header')
@include('includes.admin.sidebar')

<main id="main" class="main">
    <h1 class="mb-4">Question Sets</h1>

     <span style="float:right;">
        <a href="{{ route('dashboard.question.add') }}" class="btn btn-primary float-right-side">
            <i class="fa fa-plus" aria-hidden="true" data-bs-toggle="tooltip" aria-label="Add New" data-bs-original-title="Add New"></i>
        </a>
    </span>

    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Admin</a></li>
            <li class="breadcrumb-item"><a href="#">Questions</a></li>
            <li class="breadcrumb-item"><a href="{{url('/connect/dashboard/question-set')}}">Sets</a></li>
        </ol>
    </nav>

    <div class="card p-4 shadow-sm">
        <table class="table datatable table-bordered table-hover">
            <thead class="table-primary">
                <tr>
                    <th>Question Set Name</th>
                    <th>Event Name</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($questionSets as $qs)
                    <tr>
                        <td>{{ $qs->question_set_name }}</td>
                        <td>{{ $qs->event->event_name ?? 'N/A' }}</td>

                        
                        <td>
                            <a href="{{ route('dashboard.question.set.edit', $qs->id) }}"><i class="bi bi-pen"></i></a> |
                            
                            <form action="{{ route('dashboard.question.set.delete', $qs->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"><i class="bi bi-trash"></i></button>
                            </form> |

                            <a href="{{route('dashboard.setting', $qs->id)}}"><i class="bi bi-gear"></i></a>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="3">No question sets found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</main>

@include('includes.admin.footer')
