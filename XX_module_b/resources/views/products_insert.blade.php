@extends('layouts.app')

@section('title', 'Create New Product')
@section('show_nav', true)

@section('content')
<main class="page-container page-container--narrow">
    <section class="card">
        <div class="page-head">
            <div>
                <h1>Create New Product</h1>
                <p class="hint" style="margin: 0;">Register a bilingual Made-in-France product with its GTIN.</p>
            </div>
            <a href="/XX_module_b/products" class="btn">Back to Products</a>
        </div>

        <form action="/XX_module_b/products/new" method="POST" enctype="multipart/form-data">
            @csrf
            @include('partials.product_form_fields', ['companies' => $companies])
            <div class="page-actions">
                <button type="submit" class="btn btn-primary">Create Product</button>
                <a href="/XX_module_b/products" class="btn">Cancel</a>
            </div>
        </form>
    </section>
</main>
@endsection
