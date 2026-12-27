@extends('layouts.main')
@section('content')
    <h1>Spools</h1>
    <p>Manage your filament spools here.</p>
    @if ($message = session('message'))
        <div class="alert alert-success">{{ $message }}</div>
    @endif

    {{-- Task 3: the button opens the form, used for add and edit --}}
    <details @if ($errors->any() || $filament->id) open @endif>
        <summary class="btn btn-success mb-3">{{ $filament->id ? 'Edit spool' : 'Add spool' }}</summary>
        <div class="card">
            <div class="card-body">
                <form action="{{ $filament->id ? route('filaments.update', $filament->id) : route('filaments.store') }}" method="POST">
                    @csrf
                    @if ($filament->id)
                        @method('PUT')
                    @endif
                    <div class="row">
                        @foreach (['material' => 'Material', 'colour' => 'Colour', 'price' => 'Price (€)', 'spool_weight' => 'Full Spool weight (g)', 'low_threshold' => 'Low warning at (g)'] as $name => $label)
                            <div class="form-group col-md-4">
                                <label for="{{ $name }}">{{ $label }}</label>
                                <input required min="0" type="{{ $name == 'material' || $name == 'colour' ? 'text' : 'number' }}" step="0.01" name="{{ $name }}" id="{{ $name }}" value="{{ old($name, $filament->$name) }}" class="form-control @error($name) is-invalid @enderror">
                                @error($name)
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        @endforeach
                    </div>
                    <button type="submit" class="btn btn-primary">Save</button>
                    <a href="{{ route('filaments.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </details>

    {{-- Task 1: one card for each spool --}}
    <div class="row">
        @foreach ($filaments as $spool)
            <div class="col-md-6 spool">
                <div class="card">
                    <div class="card-body">
                        <h4>{{ $spool->colour }} {{ $spool->material }}</h4>
                        @if ($spool->isLow())
                            <p class="low">Low filament</p>
                        @else
                            <p class="in-stock">In stock</p>
                        @endif
                        <p>{{ $spool->remaining() }}g left of {{ $spool->spool_weight }}g</p>
                        <p>Price: €{{ $spool->price }}</p>
                        <p>Low warning at: {{ $spool->low_threshold }}g</p>
                        <p>Added: {{ $spool->created_at }}</p>
                        {{-- Task 3: edit button --}}
                        <a href="{{ route('filaments.edit', $spool->id) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                        {{-- Task 3: delete button --}}
                        <form action="{{ route('filaments.destroy', $spool->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure? This also deletes its print jobs.')">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection