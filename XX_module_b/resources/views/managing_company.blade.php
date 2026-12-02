<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $showingDeactivated ? 'Deactivated Companies' : 'Managing Companies' }}</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .nav { display: flex; gap: 16px; flex-wrap: wrap; margin-bottom: 12px; }
    </style>
</head>
<body>
    <h1>{{ $showingDeactivated ? 'Deactivated Companies' : 'Manage Active Companies' }}</h1>

    @if(session('status'))
        <p style="color: green;">{{ session('status') }}</p>
    @endif

    <div class="nav">
        <a href="/XX_module_b/companies/new">Add New Company</a>
        @if($showingDeactivated)
            <a href="/XX_module_b/companies">View Active Companies</a>
        @else
            <a href="/XX_module_b/companies/deactivated">View Deactivated Companies</a>
        @endif
        <a href="/XX_module_b/products">Managing Products</a>
        <a href="/XX_module_b/management">Admin Home</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Company Name</th>
                <th>Telephone</th>
                <th>Email</th>
                <th>Address</th>
                <th>Owner</th>
                <th>Contact</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($companies as $company)
                <tr>
                    <td>
                        <a href="/XX_module_b/companies/{{ $company->id }}">{{ $company->name }}</a>
                    </td>
                    <td>{{ $company->telephone }}</td>
                    <td>{{ $company->email }}</td>
                    <td>{{ $company->address }}</td>
                    <td>{{ $company->owner_name }}</td>
                    <td>{{ $company->contact_name }}</td>
                    <td style="display: flex; gap: 8px; align-items: center;">
                        <a href="/XX_module_b/companies/{{ $company->id }}">View</a>
                        <a href="/XX_module_b/companies/update/{{ $company->id }}">Edit</a>
                        @if(!$company->is_deactivated)
                            <form action="/XX_module_b/companies/{{ $company->id }}/deactivate" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit">Deactivate</button>
                            </form>
                        @else
                            <form action="/XX_module_b/companies/{{ $company->id }}/activate" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit">Activate</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No companies found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
