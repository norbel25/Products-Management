<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Public Product Page</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: sans-serif;
            font-weight: 600;
            margin: 16px;
        }

        .box-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }

        .box {
            border: 3px solid black;
            width: 100%;
            max-width: 340px;
            padding: 16px;
        }

        .content {
            text-align: center;
        }

        .content .image {
            width: 100%;
            max-height: 240px;
            object-fit: contain;
            display: block;
            margin: 12px 0;
            border: 3px solid black;
        }

        .p-lang {
            text-align: right;
            margin: 0 0 8px 0;
        }

        .desc {
            text-align: left;
            padding: 8px 0;
        }
    </style>
</head>

<body>
    <div class="box-container">
        @foreach ($products as $product)
            <div class="box">
                <div class="content">

                    <p class="p-lang">EN/FR</p>
                    <p>{{ $product->name_en }}</p>
                    <img class="image"
                        src="{{ asset('storage/' . ($product->image_path ?: 'products/placeholder.jpg')) }}"
                        alt="Product Image">
                    <br>
                    <p>{{ $product->gtin }}</p>
                    <p class="desc">{{ $product->description_en }}</p>
                    <br>
                    <p>{{ $product->weight_unit }}</p>
                    <p>{{ $product->net_content_weight }}</p>
                </div>
            </div>
        @endforeach
    </div>

</body>

</html>
