@extends('layouts.main')
@section('content')
    <h1>Designs</h1>
    <p>Manage your designs here.</p>
    @if ($message = session('message'))
        <div class="alert alert-success">{{ $message }}</div>
    @endif
    {{-- Task 3: the button opens the form --}}
    <details @if ($errors->any()) open @endif>
        <summary class="btn btn-success mb-3">Add design</summary>
        <form action="{{ route('designs.store') }}" method="POST" class="card card-body mb-3">
            @csrf
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="description">Description (optional)</label>
                <input type="text" name="description" id="description" maxlength="255" value="{{ old('description') }}" class="form-control @error('description') is-invalid @enderror">
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div><button class="btn btn-primary">Save</button></div>
        </form>
    </details>
    {{-- Task 1: one row for each design --}}
    <div class="card card-body">
        <table class="table table-striped table-hover">
            <thead>
                <tr><th>Name</th>
                <th>Description</th>
                <th>Times printed</th>
                <th>Action</th></tr>
            </thead>
            <tbody>
                @foreach ($designs as $design)
                    <tr>
                        <td>{{ $design->name }}</td>
                        <td>{{ $design->description }}</td>
                        <td>{{ $design->printJobs->count() }}</td>
                        <td>
                            {{-- Task 3: delete button --}}
                            <form action="{{ route('designs.destroy', $design->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure? This also deletes its print jobs.')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection