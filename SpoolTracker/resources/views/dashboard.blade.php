@extends ('layouts.main')
@section('content')
<h1>Dashboard</h1>
<p>Track your Spools, designs and print jobs in one place</p>
{{--Task1:totals--}}
  <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h2>{{ $filaments->count() }}</h2>
                    <p>Spools</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h2>{{ $designs->count() }}</h2>
                    <p>Designs</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h2>{{ $printCount }}</h2>
                    <p>Print jobs</p>
                </div>
            </div>
        </div>
    </div>

    {{--task 1 :warning for each low spool --}}
     @foreach ($filaments as $spool)
        @if ($spool->isLow())
            <div class="alert alert-danger mt-4">
                {{ $spool->colour }} {{ $spool->material }} is low: {{ $spool->remaining() }}g left
            </div>
        @endif
    @endforeach

    {{-- Task 1: the latest 5 prints --}}
    <h4 class="mt-4">Latest prints</h4>
    @include('print_jobs._table')
    @endsection