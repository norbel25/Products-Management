<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Product - {{ $product->gtin }}</title>
    <style>
        body {
            font-family: sans-serif;
            padding: 20px;
            max-width: 720px;
        }
        .form-group {
            margin-bottom: 14px;
        }
        label {
            display: block;
            font-weight: bold;
            margin-bottom: 4px;
        }
        input[type="text"],
        input[type="number"],
        select,
        textarea {
            width: 100%;
            padding: 6px;
            box-sizing: border-box;
        }
        textarea {
            min-height: 80px;
        }
        .error {
            color: red;
            margin: 4px 0 0;
            font-size: 0.9em;
        }
        .preview {
            max-width: 240px;
            max-height: 240px;
            display: block;
            border: 1px solid #ccc;
            margin-bottom: 8px;
        }
        .actions {
            display: flex;
            gap: 12px;
            align-items: center;
            margin-top: 16px;
        }
    </style>
</head>

<body>
    <p><a href="/XX_module_b/products">Back to Products</a></p>
    <h1>Manage Product: {{ $product->name_en }}</h1>
    <p>
        Status:
        @if($product->is_hidden)
            <strong style="color: red;">Hidden</strong>
        @else
            <strong style="color: green;">Active</strong>
        @endif
    </p>

    <form action="/XX_module_b/products/{{ $product->gtin }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Product Image</label>
            <img class="preview"
                src="{{ asset('storage/' . ($product->image_path ?: 'products/placeholder.jpg')) }}"
                alt="{{ $product->name_en }}">
            <input type="file" name="image" accept="image/*">
            @error('image')
                <p class="error">{{ $message }}</p>
            @enderror
            @if($product->image_path)
                <label style="font-weight: normal; margin-top: 6px;">
                    <input type="checkbox" name="remove_image" value="1"> Remove uploaded image (use placeholder)
                </label>
            @endif
        </div>

        <div class="form-group">
            <label for="company_id">Company</label>
            <select name="company_id" id="company_id" required>
                @foreach ($companies as $company)
                    <option value="{{ $company->id }}"
                        {{ (string) old('company_id', $product->company_id) === (string) $company->id ? 'selected' : '' }}>
                        {{ $company->name }}
                    </option>
                @endforeach
            </select>
            @error('company_id')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="gtin">GTIN (13 or 14 digits)</label>
            <input type="text" name="gtin" id="gtin" value="{{ old('gtin', $product->gtin) }}" required>
            @error('gtin')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="name_en">Name (English)</label>
            <input type="text" name="name_en" id="name_en" value="{{ old('name_en', $product->name_en) }}" required>
            @error('name_en')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="name_fr">Name (French)</label>
            <input type="text" name="name_fr" id="name_fr" value="{{ old('name_fr', $product->name_fr) }}" required>
            @error('name_fr')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="description_en">Description (English)</label>
            <textarea name="description_en" id="description_en" required>{{ old('description_en', $product->description_en) }}</textarea>
            @error('description_en')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="description_fr">Description (French)</label>
            <textarea name="description_fr" id="description_fr" required>{{ old('description_fr', $product->description_fr) }}</textarea>
            @error('description_fr')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="brand">Brand Name</label>
            <input type="text" name="brand" id="brand" value="{{ old('brand', $product->brand) }}" required>
            @error('brand')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="country_of_origin">Country of Origin</label>
            <input type="text" name="country_of_origin" id="country_of_origin" value="{{ old('country_of_origin', $product->country_of_origin) }}" required>
            @error('country_of_origin')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="gross_weight">Gross Weight (with packaging)</label>
            <input type="text" name="gross_weight" id="gross_weight" value="{{ old('gross_weight', $product->gross_weight) }}" required>
            @error('gross_weight')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="net_content_weight">Net Content Weight</label>
            <input type="text" name="net_content_weight" id="net_content_weight" value="{{ old('net_content_weight', $product->net_content_weight) }}" required>
            @error('net_content_weight')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="weight_unit">Weight Unit</label>
            <input type="text" name="weight_unit" id="weight_unit" value="{{ old('weight_unit', $product->weight_unit) }}" required>
            @error('weight_unit')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label style="font-weight: normal;">
                <input type="checkbox" name="is_hidden" value="1" {{ old('is_hidden', $product->is_hidden) ? 'checked' : '' }}>
                Mark product as hidden
            </label>
        </div>

        <div class="actions">
            <button type="submit">Save Changes</button>
            @if($product->is_hidden)
                <a href="/XX_module_b/products/delete/{{ $product->id }}" style="color: red;">Permanently Delete Hidden Product</a>
            @endif
        </div>
    </form>
</body>

</html>
