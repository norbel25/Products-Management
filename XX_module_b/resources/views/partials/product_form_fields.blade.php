@php
    $p = $product ?? null;
@endphp

@if($p)
    <div class="form-group form-group--full">
        <label>Current Product Image</label>
        <img
            class="preview-image"
            src="{{ asset('storage/' . ($p->image_path ?: 'products/placeholder.jpg')) }}"
            alt="{{ $p->name_en }}"
        >
        @if($p->image_path)
            <label class="checkbox-row">
                <input type="checkbox" name="remove_image" value="1">
                <span>Remove uploaded image (use default placeholder)</span>
            </label>
        @endif
    </div>
@endif

<div class="form-grid">
    <div class="form-group">
        <label for="image">Product Image</label>
        <input
            type="file"
            name="image"
            id="image"
            accept="image/*"
            @error('image') aria-invalid="true" aria-describedby="image-error" @enderror
        >
        <span class="hint">Optional. Leave blank to keep existing or use placeholder.</span>
        @error('image')
            <p id="image-error" class="error-text" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group">
        <label for="company_id">Company <span aria-hidden="true">*</span></label>
        <select
            name="company_id"
            id="company_id"
            required
            @error('company_id') aria-invalid="true" aria-describedby="company-error" @enderror
        >
            <option value="">Select Company</option>
            @foreach ($companies as $company)
                <option
                    value="{{ $company->id }}"
                    {{ (string) old('company_id', $p?->company_id) === (string) $company->id ? 'selected' : '' }}
                >
                    {{ $company->name }}
                </option>
            @endforeach
        </select>
        @error('company_id')
            <p id="company-error" class="error-text" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group">
        <label for="gtin">GTIN (13 or 14 digits) <span aria-hidden="true">*</span></label>
        <input
            type="text"
            name="gtin"
            id="gtin"
            value="{{ old('gtin', $p?->gtin) }}"
            inputmode="numeric"
            pattern="\d{13,14}"
            autocorrect="off"
            autocapitalize="none"
            spellcheck="false"
            aria-describedby="gtin-help"
            required
            @error('gtin') aria-invalid="true" aria-describedby="gtin-error" @enderror
        >
        <span id="gtin-help" class="hint">Unique 13 or 14 numeric digits.</span>
        @error('gtin')
            <p id="gtin-error" class="error-text" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group">
        <label for="brand">Brand Name <span aria-hidden="true">*</span></label>
        <input
            type="text"
            name="brand"
            id="brand"
            value="{{ old('brand', $p?->brand) }}"
            required
            @error('brand') aria-invalid="true" aria-describedby="brand-error" @enderror
        >
        @error('brand')
            <p id="brand-error" class="error-text" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group">
        <label for="name_en">Name (English) <span aria-hidden="true">*</span></label>
        <input
            type="text"
            name="name_en"
            id="name_en"
            value="{{ old('name_en', $p?->name_en) }}"
            required
            @error('name_en') aria-invalid="true" aria-describedby="name-en-error" @enderror
        >
        @error('name_en')
            <p id="name-en-error" class="error-text" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group">
        <label for="name_fr">Name (French) <span aria-hidden="true">*</span></label>
        <input
            type="text"
            name="name_fr"
            id="name_fr"
            value="{{ old('name_fr', $p?->name_fr) }}"
            required
            @error('name_fr') aria-invalid="true" aria-describedby="name-fr-error" @enderror
        >
        @error('name_fr')
            <p id="name-fr-error" class="error-text" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group form-group--full">
        <label for="description_en">Description (English) <span aria-hidden="true">*</span></label>
        <textarea
            name="description_en"
            id="description_en"
            required
            @error('description_en') aria-invalid="true" aria-describedby="desc-en-error" @enderror
        >{{ old('description_en', $p?->description_en) }}</textarea>
        @error('description_en')
            <p id="desc-en-error" class="error-text" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group form-group--full">
        <label for="description_fr">Description (French) <span aria-hidden="true">*</span></label>
        <textarea
            name="description_fr"
            id="description_fr"
            required
            @error('description_fr') aria-invalid="true" aria-describedby="desc-fr-error" @enderror
        >{{ old('description_fr', $p?->description_fr) }}</textarea>
        @error('description_fr')
            <p id="desc-fr-error" class="error-text" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group">
        <label for="country_of_origin">Country of Origin <span aria-hidden="true">*</span></label>
        <input
            type="text"
            name="country_of_origin"
            id="country_of_origin"
            value="{{ old('country_of_origin', $p?->country_of_origin) }}"
            required
            @error('country_of_origin') aria-invalid="true" aria-describedby="country-error" @enderror
        >
        @error('country_of_origin')
            <p id="country-error" class="error-text" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group">
        <label for="weight_unit">Weight Unit <span aria-hidden="true">*</span></label>
        <input
            type="text"
            name="weight_unit"
            id="weight_unit"
            value="{{ old('weight_unit', $p?->weight_unit) }}"
            placeholder="e.g. g, kg, L"
            required
            @error('weight_unit') aria-invalid="true" aria-describedby="unit-error" @enderror
        >
        @error('weight_unit')
            <p id="unit-error" class="error-text" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group">
        <label for="gross_weight">Gross Weight (with packaging) <span aria-hidden="true">*</span></label>
        <input
            type="text"
            name="gross_weight"
            id="gross_weight"
            inputmode="decimal"
            value="{{ old('gross_weight', $p?->gross_weight) }}"
            required
            @error('gross_weight') aria-invalid="true" aria-describedby="gross-error" @enderror
        >
        @error('gross_weight')
            <p id="gross-error" class="error-text" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group">
        <label for="net_content_weight">Net Content Weight <span aria-hidden="true">*</span></label>
        <input
            type="text"
            name="net_content_weight"
            id="net_content_weight"
            inputmode="decimal"
            value="{{ old('net_content_weight', $p?->net_content_weight) }}"
            required
            @error('net_content_weight') aria-invalid="true" aria-describedby="net-error" @enderror
        >
        @error('net_content_weight')
            <p id="net-error" class="error-text" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group form-group--full">
        <label class="checkbox-row">
            <input type="checkbox" name="is_hidden" value="1" {{ old('is_hidden', $p?->is_hidden) ? 'checked' : '' }}>
            <span>Mark product as hidden</span>
        </label>
    </div>
</div>
