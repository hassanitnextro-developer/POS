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
    <h2>Customer Details</h2>

    <div class="card p-3">
        <table class="table table-bordered">
            <tbody>
                <tr>
                    <th>Customer Image</th>
                    <td><img src="{{asset($customer->image)}}" alt="Customer Image" height="80" width="80"></td>
                </tr>
                <tr>
                    <th>Customer Name</th>
                    <td>{{ $customer->customer_name }}</td>
                </tr>
                <tr>
                    <th>Customer Contact</th>
                    <td>{{ $customer->phone }}</td>
                </tr>
                <tr>
                    <th>Customer Email</th>
                    <td>{{ $customer->email}}</td>
                </tr>
                <tr>
                    <th> Customer City</th>
                    <td>{{ $customer->city }}</td>
                </tr>
                <tr>
                    <th>Customer Address</th>
                    <td>{{ $customer->address}}</td>
                </tr>
                <tr>
                    <th>Customer Under</th>
                    <td>{{ $customer->user->email }}</td>
                </tr>
                <tr>
                    <th>Customer Description</th>
                    <td>{{ $customer->description }}</td>
                </tr>
            </tbody>
        </table>
        <a href="{{route('customer')}}" class="btn btn-secondary mt-3">Back</a>
    </div>
</div>
@endsection
