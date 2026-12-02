@extends('layouts.app')

@section('lang', $lang)
@section('title', $lang === 'fr' ? $product->name_fr : $product->name_en)

@section('content')
<main class="page-container--centered">
    <article class="public-passport">
        <div class="lang-switch" aria-label="Language switcher">
            <a href="/XX_module_b/01/{{ $product->gtin }}?lang=en" lang="en" class="{{ $lang === 'en' ? 'active' : '' }}" @if($lang === 'en') aria-current="true" @endif>EN</a>
            <a href="/XX_module_b/01/{{ $product->gtin }}?lang=fr" lang="fr" class="{{ $lang === 'fr' ? 'active' : '' }}" @if($lang === 'fr') aria-current="true" @endif>FR</a>
        </div>

        <div style="text-align: center;">
            <p class="hint" style="margin: 0.25rem auto; font-weight: 700;">{{ $product->company->name }}</p>
            <h1 lang="{{ $lang }}" style="margin-block: 0.25rem 0.75rem;">
                {{ $lang === 'fr' ? $product->name_fr : $product->name_en }}
            </h1>

            <img
                class="public-image"
                src="{{ asset('storage/' . ($product->image_path ?: 'products/placeholder.jpg')) }}"
                alt="{{ $lang === 'fr' ? $product->name_fr : $product->name_en }}"
            >

            <p style="font-weight: 700; letter-spacing: 0.04em; margin: 0.5rem auto 1rem;">
                GTIN: {{ $product->gtin }}
            </p>
        </div>

        <p lang="{{ $lang }}" style="margin-block: 0 1rem;">
            {!! nl2br(e($lang === 'fr' ? $product->description_fr : $product->description_en)) !!}
        </p>

        <div class="info-box" lang="{{ $lang }}" style="margin: 0;">
            @if ($lang === 'fr')
                <p><strong>Poids brut :</strong> {{ $product->gross_weight + 0 }}{{ $product->weight_unit }}</p>
                <p><strong>Poids net :</strong> {{ $product->net_content_weight + 0 }}{{ $product->weight_unit }}</p>
            @else
                <p><strong>Weight:</strong> {{ $product->gross_weight + 0 }}{{ $product->weight_unit }}</p>
                <p><strong>Net content weight:</strong> {{ $product->net_content_weight + 0 }}{{ $product->weight_unit }}</p>
            @endif
        </div>
    </article>
</main>
@endsection
