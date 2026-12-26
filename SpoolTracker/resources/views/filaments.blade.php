@extends('layouts.main')
@section('content')
    <h1>Spools</h1>
    <p>Manage your filament spools here.</p>
    <!-- Task1:one card for each spool -->
     <div class = "row">
     @foreach ($filaments as $spool)
        <div class="col-md-6 spool">
            <div class="card">
                <div class="card-body">
                    <h4>{{$spool->colour}} {{$spool->material}}</h4>
                    @if ($spool->isLow())
                    <p class="low">Low filament</p>
                    @endif
                    @if (! $spool->isLow())
                    <p class="in-stock">In stock</p>
                    @endif
                    <p>{{ $spool->remaining() }}g left of {{ $spool->spool_weight }}g</p>
                    <p>Price: €{{ $spool->price }}</p>
                    <p>Low warning at: {{ $spool->low_threshold }}g</p>
                    <p>Added: {{ $spool->created_at }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection