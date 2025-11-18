@extends('layouts.main')
@section('content')
<style>
    .styling {
        margin-left: 283px;
        width: 1039px;
        margin-top: 5rem !important;
    }
</style>

<div class="container mt-5 styling">
    <h2>Warehouse Details</h2>

    <div class="card p-3">
        <table class="table table-bordered">
            <tbody>
                <tr>
                    <th>Warehouse Name</th>
                    <td>{{ $warehouse->warehouse_name }}</td>
                </tr>
                <tr>
                    <th>Warehouse Manager Name</th>
                    <td>{{ $warehouse->manager_name }}</td>
                </tr>
                <tr>
                    <th>Contact Phone</th>
                    <td>{{ $warehouse->phone }}</td>
                </tr>
                <tr>
                    <th>Owner</th>
                    <td>{{ $warehouse->user->fname }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>{{ $warehouse->user->email }}</td>
                </tr>
                <tr>
                    <th>Address</th>
                    <td>{{ $warehouse->address }}</td>
                </tr>
                <tr>
                    <th>City</th>
                    <td>{{ $warehouse->city }}</td>
                </tr>
                <tr>
                    <th>State</th>
                    <td>{{ $warehouse->state }}</td>
                </tr>
                <tr>
                    <th>Country</th>
                    <td>{{ $warehouse->country }}</td>
                </tr>
                <tr>
                    <th>Description</th>
                    <td>{{ $warehouse->description }}</td>
                </tr>
            </tbody>
        </table>
        <a href="{{ route('warehouse') }}" class="btn btn-secondary mt-3">Back</a>
    </div>
</div>
@endsection
