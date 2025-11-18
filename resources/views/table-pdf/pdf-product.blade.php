<!DOCTYPE html>
<html>
<head>
    <title>Product List PDF</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            margin: 20px;
        }
        h2 {
            text-align: center;
            text-transform: uppercase;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #444;
            padding: 6px 8px;
            text-align: left;
        }
        th {
            background-color: #f5f5f5;
        }
        .product-img {
            width: 40px;
            height: 40px;
            object-fit: cover;
        }
    </style>
</head>
<body>
    <h2>Product List</h2>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Product Image</th>
                <th>Product Name</th>
                <th>SKU</th>
                <th>Category</th>
                <th>Brand</th>
                <th>Price</th>
                <th>Unit</th>
                <th>Qty</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($product as $key => $item)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>
                        @if(!empty($item->productImages) && $item->productImages->count() > 0)
                            <img src="{{ public_path($item->productImages[0]->image) }}" class="product-img" alt="Product">
                        @else
                            <img src="{{ public_path('upload/no-image.png') }}" class="product-img" alt="No Image">
                        @endif
                    </td>
                    <td>{{ $item->pName }}</td>
                    <td>{{ $item->sku }}</td>
                    <td>{{ $item->category->category ?? 'N/A' }}</td>
                    <td>{{ $item->brand->brand_name ?? 'N/A' }}</td>
                    <td>{{ $item->price_and_stock->price ?? '0.00' }}</td>
                    <td>{{ $item->unit->shortName ?? '-' }}</td>
                    <td>{{ $item->price_and_stock->quantity ?? '0' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
