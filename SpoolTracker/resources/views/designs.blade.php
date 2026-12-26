@extends('layouts.main')
@section('content')
<h1>Designs</h1>
<p>Manage your designs here</p>
{{--Task 1:one roe for each designs--}}
<div class="card">
    <div class="card-body">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>
                        Name
                    </th>
                    <th>
                        Description
                    </th>
                    <th>
                        Times Printed
                    </th>
                </tr>
            </thead>
            <tbody>
                @foreach ($designs as $design)
                <tr>
                     <td>{{ $design->name }}</td>
                            <td>{{ $design->description }}</td>
                            <td>{{ $design->printJobs->count() }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection