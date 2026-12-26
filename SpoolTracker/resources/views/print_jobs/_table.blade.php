<div class="card card-body">
    <table class="table table-striped table-hover">
        <thead>
            <tr><th>Date</th><th>Design</th><th>Filament</th><th>Used</th><th>Cost</th><th>Action</th></tr>
        </thead>
        <tbody>
            @foreach ($printJobs as $print)
                <tr>
                    <td>{{ $print->print_date }}</td>
                    <td>{{ $print->design->name }}</td>
                    <td>{{ $print->filament->colour }} {{ $print->filament->material }}</td>
                    <td>{{ $print->grams_used }}g</td>
                    <td>€{{ number_format($print->cost(), 2) }}</td>
                    <td>
                        {{-- Task 3: edit and delete buttons --}}
                        <a href="{{ route('print_jobs.edit', $print->id) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                        <form action="{{ route('print_jobs.destroy', $print->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>