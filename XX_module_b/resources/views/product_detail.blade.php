@extends('layouts.app')

@section('title', 'Manage Product - ' . $product->gtin)
@section('show_nav', true)

@section('content')
<main class="page-container page-container--narrow">
    <section class="card">
        <div class="page-head">
            <div>
                <h1>{{ $product->name_en }}</h1>
                <p style="margin: 0;">
                    @if($product->is_hidden)
                        <span class="badge badge-hidden">&#9679; Hidden</span>
                    @else
                        <span class="badge badge-active">&#10003; Active</span>
                    @endif
                    <span class="hint" style="margin-inline-start: 0.5rem;">GTIN: {{ $product->gtin }}</span>
                </p>
            </div>
            <div class="page-actions">
                @if(!$product->is_hidden)
                    <a href="/XX_module_b/01/{{ $product->gtin }}" class="btn">View Public Page</a>
                @endif
                <a href="/XX_module_b/products" class="btn">Back to Products</a>
            </div>
        </div>

        <form action="/XX_module_b/products/{{ $product->gtin }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('partials.product_form_fields', ['product' => $product, 'companies' => $companies])

            <div class="page-actions">
                <button type="submit" class="btn btn-primary">Save Changes</button>
                @if($product->is_hidden)
                    <a href="/XX_module_b/products/delete/{{ $product->id }}" class="btn btn-danger">
                        Permanently Delete Hidden Product
                    </a>
                @endif
            </div>
        </form>
    </section>
</main>
@endsection
