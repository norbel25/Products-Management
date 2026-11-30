<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GTIN Validation</title>

    <style>
        .container{
            padding: 5px;
        }
        table{
            border: 1px solid black;
        }
        tr, th, td{
            padding: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>GTIN Validation</h1>
        <table>
            <thead>
                <tr>
                    <th>GTIN</th>
                    <th>Validation Result</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                    <tr>
                        <td>{{ $product->gtin }}</td>
                        <td>{{ $product->is_hidden ? 'Invalid' : 'Valid' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    </div>
</body>
</html>