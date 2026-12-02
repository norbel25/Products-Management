@extends('layouts.app')

@section('title', 'Admin - Manage Products')
@section('show_nav', true)

@section('content')
<main class="page-container">
    <section class="card">
        <div class="page-head">
            <div>
                <h1>Manage Products</h1>
                <p class="hint" style="margin: 0;">All registered Made-in-France products ({{ $products->count() }} total).</p>
            </div>
            <div class="page-actions">
                <a href="/XX_module_b/products/new" class="btn btn-primary">+ Add New Product</a>
                <a href="/XX_module_b/companies" class="btn">Manage Companies</a>
            </div>
        </div>

        @if(session('status'))
            <div class="alert alert-success" role="status">{{ session('status') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error" role="alert">{{ session('error') }}</div>
        @endif

        <div tabindex="0" role="region" aria-labelledby="products-table-caption" class="table-wrapper">
            <table class="data-table">
                <caption id="products-table-caption">Registered products catalog</caption>
                <thead>
                    <tr>
                        <th scope="col">GTIN</th>
                        <th scope="col">Name (EN)</th>
                        <th scope="col">Brand</th>
                        <th scope="col">Company</th>
                        <th scope="col">Status</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <th scope="row" class="cell-nowrap">{{ $product->gtin }}</th>
                            <td data-label="Name (EN)"><span class="cell-truncate">{{ $product->name_en }}</span></td>
                            <td data-label="Brand" class="cell-nowrap">{{ $product->brand }}</td>
                            <td data-label="Company"><span class="cell-truncate">{{ $product->company->name }}</span></td>
                            <td data-label="Status" class="cell-nowrap">
                                @if($product->is_hidden)
                                    <span class="badge badge-hidden">&#9679; Hidden</span>
                                @else
                                    <span class="badge badge-active">&#10003; Active</span>
                                @endif
                            </td>
                            <td data-label="Actions">
                                <div class="table-actions">
                                    <a href="/XX_module_b/products/{{ $product->gtin }}" class="btn btn-sm">Edit / View</a>
                                    <form action="/XX_module_b/products/{{ $product->gtin }}/toggle-hidden" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm">
                                            {{ $product->is_hidden ? 'Unhide' : 'Hide' }}
                                        </button>
                                    </form>
                                    @if($product->is_hidden)
                                        <a href="/XX_module_b/products/delete/{{ $product->id }}" class="btn btn-sm btn-danger">Delete</a>
                                    @else
                                        <span class="hint">Hide to delete</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">No products registered yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</main>
@endsection
