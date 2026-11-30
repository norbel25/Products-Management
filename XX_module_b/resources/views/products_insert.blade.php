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
        <input type="text" name="company_id" placeholder="Enter Company Id:">
        <input type="text" name="name_en" placeholder="Enter Name En">
        <br>
        <input type="text" name="name_fr" id="name_fr" placeholder="Enter Name Fr">
        <input type="text" name="gtin" placeholder="Enter GTIN 13 or 14 digits">
        <br>
        <input type="text" name="description_en" placeholder="Enter Description En">
        <input type="text" name="description_fr" placeholder="Enter Description Fr">
        <br>
        <input type="text" name="brand" placeholder="Enter Brand">
        <input type="text" name="country_of_origin" placeholder="Enter Country of Origin">
        <br>
        <input type="text" name="gross_weight" placeholder="Enter Gross Weight">
        <input type="text" name="net_content_weight" placeholder="Enter Net Content Weight">
        <br>
        <input type="text" name="weight_unit" placeholder="Enter Weight Unit">
        <input type="text" name="is_hidden" placeholder="Enter Is Hidden (0 or 1)">

        <button type="submit">Submit</button>
    </form>
</body>

</html>