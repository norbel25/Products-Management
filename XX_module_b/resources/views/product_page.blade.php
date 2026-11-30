<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Public Product Page</title>
    <style>
        body {
            font-family: sans-serif;
            font-weight: 600;
        }
        .box-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }
        .box{
            border: 3px solid black;
            width: 300px;
            padding: 10px;
        }
        .content {
            text-align: center;

            .image {
                padding: 50px;
                margin: 30px;
                display: block;
                border: 3px solid black;
            
        }
        }
        .p-lang {
            text-align: right;
        }
        .desc {
            text-align: justify;
            padding: 25px;
        }
        
    </style>
</head>
<body>
    <div class="box-container">
        @foreach($products as $product)
        <div class="box">
            <div class="content">
            
                    <p class="p-lang">EN/FR</p>
                    <p>{{ $product->name_en }}</p>
                    <img class="image" src="{{ $product->image_url }}" alt="Product Image">
                    <br>
                    <p>{{ $product->gtin }}</p>
                    <p class="desc">{{ $product->description_en }}</p>
                    <br>
                    <p>{{ $product->weight_unit}}</p>
                    <p>{{ $product->net_content_weight}}</p>
            </div>
        </div>
        @endforeach
    </div>
    
</body>
</html>