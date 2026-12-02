<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company - {{ $company->name }}</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <p>
        <a href="/XX_module_b/companies">Active Companies</a> |
        <a href="/XX_module_b/companies/deactivated">Deactivated Companies</a>
    </p>

    <h1>{{ $company->name }}</h1>
    <p>
        Status:
        @if($company->is_deactivated)
            <strong style="color: red;">Deactivated</strong>
        @else
            <strong style="color: green;">Active</strong>
        @endif
    </p>

    <h3>Company Information</h3>
    <p><strong>Address:</strong> {{ $company->address }}</p>
    <p><strong>Telephone:</strong> {{ $company->telephone }}</p>
    <p><strong>Email:</strong> {{ $company->email }}</p>

    <h3>Owner Information</h3>
    <p><strong>Name:</strong> {{ $company->owner_name }}</p>
    <p><strong>Mobile:</strong> {{ $company->owner_mobile }}</p>
    <p><strong>Email:</strong> {{ $company->owner_email }}</p>

    <h3>Contact Information</h3>
    <p><strong>Name:</strong> {{ $company->contact_name }}</p>
    <p><strong>Mobile:</strong> {{ $company->contact_mobile }}</p>
    <p><strong>Email:</strong> {{ $company->contact_email }}</p>

    <div style="display: flex; gap: 12px; align-items: center; margin: 16px 0;">
        <a href="/XX_module_b/companies/update/{{ $company->id }}">Edit Company</a>
        @if(!$company->is_deactivated)
            <form action="/XX_module_b/companies/{{ $company->id }}/deactivate" method="POST" style="display:inline;">
                @csrf
                <button type="submit">Deactivate Company</button>
            </form>
        @else
            <form action="/XX_module_b/companies/{{ $company->id }}/activate" method="POST" style="display:inline;">
                @csrf
                <button type="submit">Activate Company</button>
            </form>
        @endif
    </div>

    <h2>Associated Products ({{ $company->products->count() }})</h2>
    <table>
        <thead>
            <tr>
                <th>GTIN</th>
                <th>Name (EN)</th>
                <th>Brand</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($company->products as $product)
                <tr>
                    <td>{{ $product->gtin }}</td>
                    <td>{{ $product->name_en }}</td>
                    <td>{{ $product->brand }}</td>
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
                </tr>
            @empty
                <tr>
                    <td colspan="5">No products associated with this company.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
