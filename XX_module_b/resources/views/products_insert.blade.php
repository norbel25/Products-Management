<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Create New Product</title>
    <style>
        body {
            font-family: sans-serif;
            padding: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }
    </style>
</head>

<body>
    <h1>Create New Product</h1>

    <form action="/XX_module_b/products/new" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="file" name="image" accept="image/*" placeholder="Upload Image">
        @error('image')
            <p style="color: red;"> {{ $message }}</p>
        @enderror
        <select name="company_id" required>
            <option value="">Select Company</option>
            @foreach ($companies as $company)
                <option value="{{ $company->id }}" {{ (string) old('company_id') === (string) $company->id ? 'selected' : '' }}>
                    {{ $company->name }}
                </option>
            @endforeach
        </select>
        @error('company_id')
            <p style="color: red;"> {{ $message }}</p>
        @enderror
        <input type="text" name="name_en" value="{{ old('name_en') }}" placeholder="Enter Name En">
        <br>
        @error('name_en')
            <p style="color: red;"> {{ $message }}</p>
        @enderror 
        <input type="text" name="name_fr" id="name_fr" value="{{ old('name_fr') }}" placeholder="Enter Name Fr">
        @error('name_fr')
            <p style="color: red;"> {{ $message }}</p>
        @enderror 
        <input type="text" name="gtin" value="{{ old('gtin') }}" placeholder="Enter GTIN 13 or 14 digits">
        @error('gtin')
            <p style="color: red;"> {{ $message }}</p>
        @enderror 
        <br>
        <textarea name="description_en" placeholder="Enter Description En">{{ old('description_en') }}</textarea>
        @error('description_en')
            <p style="color: red;"> {{ $message }}</p>
        @enderror 
        <br>
        <textarea name="description_fr" placeholder="Enter Description Fr">{{ old('description_fr') }}</textarea>
        @error('description_fr')
            <p style="color: red;"> {{ $message }}</p>
        @enderror
        <br>
        <input type="text" name="brand" value="{{ old('brand') }}" placeholder="Enter Brand">
        @error('brand')
            <p style="color: red;"> {{ $message }}</p>
        @enderror
        <input type="text" name="country_of_origin" value="{{ old('country_of_origin') }}" placeholder="Enter Country of Origin">
        @error('country_of_origin')
            <p style="color: red;"> {{ $message }}</p>
        @enderror
        <br>
        <input type="text" name="gross_weight" value="{{ old('gross_weight') }}" placeholder="Enter Gross Weight">
        @error('gross_weight')
            <p style="color: red;"> {{ $message }}</p>
        @enderror 
        <input type="text" name="net_content_weight" value="{{ old('net_content_weight') }}" placeholder="Enter Net Content Weight">
        @error('net_content_weight')
            <p style="color: red;"> {{ $message }}</p>
        @enderror 
        <br>
        <input type="text" name="weight_unit" value="{{ old('weight_unit') }}" placeholder="Enter Weight Unit">
        @error('weight_unit')
            <p style="color: red;"> {{ $message }}</p>
        @enderror 
        <label>
            <input type="checkbox" name="is_hidden" value="1" {{ old('is_hidden') ? 'checked' : '' }}> Is Hidden
        </label>

        <button type="submit">Submit</button>
    </form>
    
</body>

</html>
