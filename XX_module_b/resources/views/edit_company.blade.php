<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit Company</title>
    <style>
        body { font-family: sans-serif; padding: 20px; max-width: 640px; }
        .form-group { margin-bottom: 12px; }
        label { display: block; font-weight: bold; margin-bottom: 4px; }
        input { width: 100%; padding: 6px; box-sizing: border-box; }
        .error { color: red; margin: 4px 0 0; font-size: 0.9em; }
    </style>
</head>
<body>
    <p><a href="/XX_module_b/companies">Back to Companies</a></p>
    <h1>Edit Company: {{ $company->name }}</h1>

    <form action="/XX_module_b/companies/update/{{ $company->id }}" method="POST">
        @csrf
        @method('PUT')
        @include('partials.company_form_fields', ['company' => $company])
        <button type="submit">Update Company</button>
    </form>
</body>
</html>
