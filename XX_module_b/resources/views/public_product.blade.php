<!DOCTYPE html>
<html lang="{{ $lang }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $lang === 'fr' ? $product->name_fr : $product->name_en }}</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: sans-serif;
            margin: 0;
            padding: 16px;
            display: flex;
            justify-content: center;
            background: #f9fafb;
        }

        .card {
            width: 100%;
            max-width: 420px;
            background: #fff;
            border: 2px solid #111;
            padding: 16px;
        }

        .lang-switch {
            text-align: right;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .lang-switch a {
            text-decoration: none;
            color: #444;
            padding: 2px 4px;
        }

        .lang-switch a.active {
            color: #000;
            text-decoration: underline;
        }

        .center {
            text-align: center;
        }

        .company-name {
            font-size: 1.05rem;
            font-weight: 700;
            margin: 4px 0;
        }

        .product-name {
            font-size: 1.2rem;
            font-weight: 700;
            margin: 6px 0 12px;
        }

        .product-image {
            width: 100%;
            max-height: 260px;
            object-fit: contain;
            display: block;
            border: 2px solid #111;
            margin-bottom: 10px;
        }

        .gtin {
            font-weight: 700;
            letter-spacing: 0.5px;
            margin: 8px 0 14px;
        }

        .description {
            line-height: 1.5;
            margin: 0 0 16px;
        }

        .weights p {
            margin: 4px 0;
            font-weight: 600;
        }
    </style>
</head>

<body>
    <main class="card">
        <div class="lang-switch">
            <a href="/XX_module_b/01/{{ $product->gtin }}?lang=en" lang="en" class="{{ $lang === 'en' ? 'active' : '' }}">EN</a>
            /
            <a href="/XX_module_b/01/{{ $product->gtin }}?lang=fr" lang="fr" class="{{ $lang === 'fr' ? 'active' : '' }}">FR</a>
        </div>

        <div class="center">
            <p class="company-name">{{ $product->company->name }}</p>
            <h1 class="product-name" lang="{{ $lang }}">
                {{ $lang === 'fr' ? $product->name_fr : $product->name_en }}
            </h1>

            <img class="product-image"
                src="{{ asset('storage/' . ($product->image_path ?: 'products/placeholder.jpg')) }}"
                alt="{{ $lang === 'fr' ? $product->name_fr : $product->name_en }}">

            <p class="gtin">{{ $product->gtin }}</p>
        </div>

        <p class="description" lang="{{ $lang }}">
            {!! nl2br(e($lang === 'fr' ? $product->description_fr : $product->description_en)) !!}
        </p>

        <div class="weights" lang="{{ $lang }}">
            @if ($lang === 'fr')
                <p>poids brut : {{ $product->gross_weight + 0 }}{{ $product->weight_unit }}</p>
                <p>poids net : {{ $product->net_content_weight + 0 }}{{ $product->weight_unit }}</p>
            @else
                <p>weight: {{ $product->gross_weight + 0 }}{{ $product->weight_unit }}</p>
                <p>net content weight: {{ $product->net_content_weight + 0 }}{{ $product->weight_unit }}</p>
            @endif
        </div>
    </main>
</body>

</html>
