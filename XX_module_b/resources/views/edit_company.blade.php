<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit Company</title>
</head>

<body>
    <h1>Edit Company</h1>
    <p>Current Name: {{ $company->name }}</p>
    <p>Current Email: {{ $company->email }}</p>
    <p>Current Address: {{ $company->address }}</p>

    <form action="/XX_module_b/companies/update/{{ $company->id }}" method="POST">
        @csrf
        @method('PUT')

        <input name="name" value="{{ old('name', $company->name) }}" required>
        <input name="email" type="email" value="{{ old('email', $company->email) }}" required>
        <input name="address" value="{{ old('address', $company->address) }}" required>

        <button type="submit">Update Company</button>
    </form>

    <p><a href="/XX_module_b/companies">Back to Companies</a></p>
</body>

</html>
