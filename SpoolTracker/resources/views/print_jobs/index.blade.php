@extends('layouts.main')
@section('content')
    <h1>Print Jobs</h1>
    <p>See all your prints and what they cost.</p>
    @if ($message = session('message'))
        <div class="alert alert-success">{{ $message }}</div>
    @endif
    {{-- Task 3: the button opens the form, used for add and edit --}}
    <details @if ($errors->any() || $printJob->id) open @endif>
        <summary class="btn btn-success mb-3">{{ $printJob->id ? 'Edit print' : 'Log a print' }}</summary>
        <form action="{{ $printJob->id ? route('print_jobs.update', $printJob->id) : route('print_jobs.store') }}" method="POST" class="card card-body mb-3">
            @csrf
            @if ($printJob->id)
                @method('PUT')
            @endif
            <div class="form-group">
                <label for="design_id">Design</label>
                 <select name="design_id" id="design_id" required class="form-control @error('design_id') is-invalid @enderror">
                    <option value="">Select a design</option>
                    @foreach ($designs as $design)
                        <option value="{{ $design->id }}" {{ $design->id == old('design_id', $printJob->design_id) ? 'selected' : '' }}>{{ $design->name }}</option>
                    @endforeach
                </select>
                @error('design_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="filament_id">Filament</label>
                 <select name="filament_id" id="filament_id" required class="form-control @error('filament_id') is-invalid @enderror">
                    <option value="">Select a filament</option>
                    @foreach ($filaments as $spool)
                        <option value="{{ $spool->id }}" {{ $spool->id == old('filament_id', $printJob->filament_id) ? 'selected' : '' }}>{{ $spool->colour }} {{ $spool->material }} ({{ $spool->remaining() }}g left)</option>
                    @endforeach
                </select>
                @error('filament_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="grams_used">Filament used (g)</label>
                <input type="number" name="grams_used" id="grams_used" required min="1" value="{{ old('grams_used', $printJob->grams_used) }}" class="form-control @error('grams_used') is-invalid @enderror">
                @error('grams_used') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="print_date">Print date</label>
                                <input type="date" name="print_date" id="print_date" required max="{{ date('Y-m-d') }}" value="{{ old('print_date', $printJob->print_date) }}" class="form-control @error('print_date') is-invalid @enderror">
                @error('print_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div>
                <button class="btn btn-primary">Save</button>
                <a href="{{ route('print_jobs.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </details>
    {{-- Task 3: filter and sort --}}
    <form action="{{ route('print_jobs.index') }}" method="GET" class="form-inline mb-3">
        <select name="filament" class="form-control mr-2">
            <option value="">All spools</option>
            @foreach ($filaments as $spool)
                <option value="{{ $spool->id }}" {{ $spool->id == request('filament') ? 'selected' : '' }}>{{ $spool->colour }} {{ $spool->material }}</option>
            @endforeach
        </select>
        <select name="sort" class="form-control mr-2">
            <option value="print_date">Newest first</option>
            <option value="grams_used" {{ request('sort') == 'grams_used' ? 'selected' : '' }}>Most filament used</option>
        </select>
        <button class="btn btn-outline-secondary">Apply</button>
    </form>

    @include('print_jobs._table')
@endsection