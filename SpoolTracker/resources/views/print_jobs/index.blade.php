@extends('layouts.main')
@section('content')
    <h1>Print Jobs</h1>
    <p>See all your prints and what they cost.</p>
    {{-- Task 1: one row for each print job --}}
    <div class="card">
        <div class="card-body">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Design</th>
                        <th>Filament</th>
                        <th>Used</th>
                        <th>Cost</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($printJobs as $printJob)
                        <tr>
                            <td>{{ $printJob->print_date }}</td>
                            <td>{{ $printJob->design->name }}</td>
                            <td>{{ $printJob->filament->colour }} {{ $printJob->filament->material }}</td>
                            <td>{{ $printJob->grams_used }}g</td>
                            <td>€{{ number_format($printJob->cost(), 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection