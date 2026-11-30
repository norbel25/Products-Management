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
        <select name="company_id" required>
            <option value="">Select Company</option>
            @foreach ($companies as $company)
                <option value="{{ $company->id }}">{{ $company->name }}</option>
            @endforeach
        </select>
        <input type="text" name="name_en" placeholder="Enter Name En">
        <br>
        @error('name_en')
            <p style="color: red;"> {{ $message }}</p>
        @enderror 
        <input type="text" name="name_fr" id="name_fr" placeholder="Enter Name Fr">
        @error('name_fr')
            <p style="color: red;"> {{ $message }}</p>
        @enderror 
        <input type="text" name="gtin" placeholder="Enter GTIN 13 or 14 digits">
        @error('gtin')
            <p style="color: red;"> {{ $message }}</p>
        @enderror 
        <br>
        <textarea name="description_en" placeholder="Enter Description En"></textarea>
        @error('description_en')
            <p style="color: red;"> {{ $message }}</p>
        @enderror 
        <br>
        <textarea name="description_fr" placeholder="Enter Description Fr"></textarea>
        @error('description_fr')
            <p style="color: red;"> {{ $message }}</p>
        @enderror
        <br>
        <input type="text" name="brand" placeholder="Enter Brand">
        @error('brand')
            <p style="color: red;"> {{ $message }}</p>
        @enderror
        <input type="text" name="country_of_origin" placeholder="Enter Country of Origin">
        @error('country_of_origin')
            <p style="color: red;"> {{ $message }}</p>
        @enderror
        <br>
        <input type="text" name="gross_weight" placeholder="Enter Gross Weight">
        @error('gross_weight')
            <p style="color: red;"> {{ $message }}</p>
        @enderror 
        <input type="text" name="net_content_weight" placeholder="Enter Net Content Weight">
        @error('net_content_weight')
            <p style="color: red;"> {{ $message }}</p>
        @enderror 
        <br>
        <input type="text" name="weight_unit" placeholder="Enter Weight Unit">
        @error('weight_unit')
            <p style="color: red;"> {{ $message }}</p>
        @enderror 
        <label>
            <input type="checkbox" name="is_hidden" value="1"> Is Hidden
        </label>

        <button type="submit">Submit</button>
    </form>
    
</body>

</html>
