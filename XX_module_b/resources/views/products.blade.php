<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Manage Products</title>
    <style>
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>Manage Products</h1>
    <div style="display:flex; justify-content: space-between;">
        <a href="/XX_module_b/products/new">Add New Product</a>
        <a href="/XX_module_b/companies">Manage Companies</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>GTIN</th>
                <th>Name (EN)</th>
                <th>Brand</th>
                <th>Company</th>
                <th>Status</th>
                <th>Action</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <td>{{ $product->gtin }}</td>
                <td>{{ $product->name_en }}</td>
                <td>{{ $product->brand }}</td>
                <td>{{ $product->company->name }}</td>
                <td>
                    @if($product->is_hidden)
                        <span style="color: red;">Hidden</span>
                    @else
                        <span style="color: green;">Active</span>
                    @endif
                </td>
                <td>
                    <a href="/XX_module_b/products/{{ $product->gtin }}">Edit / View</a>
                </td>
                <td>
                    <a href="/XX_module_b/products/delete/{{ $product->id }}">Delete</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>