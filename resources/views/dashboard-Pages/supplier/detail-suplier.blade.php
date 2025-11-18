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
    <h2>Supplier Details</h2>

    <div class="card p-3">
        <table class="table table-bordered">
            <tbody>
                <tr>
                    <th>Supplier Name</th>
                    <td>{{ $supplier->name }}</td>
                </tr>
                <tr>
                    <th>Warehouse Name</th>
                    <td>{{ $supplier->warehouse->warehouse_name }}</td>
                </tr>
                <tr>
                    <th>Supplier Contact</th>
                    <td>{{ $supplier->phone }}</td>
                </tr>
                <tr>
                    <th>Supplier Email</th>
                    <td>{{ $supplier->email}}</td>
                </tr>
                <tr>
                    <th>City</th>
                    <td>{{ $supplier->city }}</td>
                </tr>
                <tr>
                    <th>Country</th>
                    <td>{{ $supplier->country }}</td>
                </tr>
                <tr>
                    <th>Supplier Address</th>
                    <td>{{ $supplier->address}}</td>
                </tr>
                <tr>
                    <th>Supplier Boss</th>
                    <td>{{ $supplier->user->fname }}</td>
                </tr>
                <tr>
                    <th>Supplier Boss Email</th>
                    <td>{{ $supplier->user->email }}</td>
                </tr>
                <tr>
                    <th>Description</th>
                    <td>{{ $supplier->description }}</td>
                </tr>
            </tbody>
        </table>
        <a href="{{route('listSupply')}}" class="btn btn-secondary mt-3">Back</a>
    </div>
</div>
@endsection
