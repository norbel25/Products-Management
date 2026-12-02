@extends('layouts.app')

@section('title', 'Company - ' . $company->name)
@section('show_nav', true)

@section('content')
<main class="page-container">
    <section class="card">
        <div class="page-head">
            <div>
                <h1>{{ $company->name }}</h1>
                <p style="margin: 0;">
                    @if($company->is_deactivated)
                        <span class="badge badge-hidden">&#9679; Deactivated</span>
                    @else
                        <span class="badge badge-active">&#10003; Active</span>
                    @endif
                </p>
            </div>
            <div class="page-actions">
                <a href="/XX_module_b/companies/update/{{ $company->id }}" class="btn btn-primary">Edit Company</a>
                @if(!$company->is_deactivated)
                    <form action="/XX_module_b/companies/{{ $company->id }}/deactivate" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-danger">Deactivate Company</button>
                    </form>
                @else
                    <form action="/XX_module_b/companies/{{ $company->id }}/activate" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-primary">Activate Company</button>
                    </form>
                @endif
                <a href="/XX_module_b/companies" class="btn">Back to Companies</a>
            </div>
        </div>

        <div class="info-grid">
            <div class="info-box">
                <h3>Company Details</h3>
                <p><strong>Address:</strong> {{ $company->address }}</p>
                <p><strong>Telephone:</strong> {{ $company->telephone }}</p>
                <p><strong>Email:</strong> {{ $company->email }}</p>
            </div>

            <div class="info-box">
                <h3>Owner Information</h3>
                <p><strong>Name:</strong> {{ $company->owner_name }}</p>
                <p><strong>Mobile:</strong> {{ $company->owner_mobile }}</p>
                <p><strong>Email:</strong> {{ $company->owner_email }}</p>
            </div>

            <div class="info-box">
                <h3>Contact Information</h3>
                <p><strong>Name:</strong> {{ $company->contact_name }}</p>
                <p><strong>Mobile:</strong> {{ $company->contact_mobile }}</p>
                <p><strong>Email:</strong> {{ $company->contact_email }}</p>
            </div>
        </div>

        <h2>Associated Products ({{ $company->products->count() }})</h2>
        <div tabindex="0" role="region" aria-labelledby="company-products-caption" class="table-wrapper">
            <table class="data-table">
                <caption id="company-products-caption">Products belonging to {{ $company->name }}</caption>
                <thead>
                    <tr>
                        <th scope="col">GTIN</th>
                        <th scope="col">Name (EN)</th>
                        <th scope="col">Brand</th>
                        <th scope="col">Status</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($company->products as $product)
                        <tr>
                            <th scope="row">{{ $product->gtin }}</th>
                            <td data-label="Name (EN)">{{ $product->name_en }}</td>
                            <td data-label="Brand">{{ $product->brand }}</td>
                            <td data-label="Status">
                                @if($product->is_hidden)
                                    <span class="badge badge-hidden">&#9679; Hidden</span>
                                @else
                                    <span class="badge badge-active">&#10003; Active</span>
                                @endif
                            </td>
                            <td data-label="Action">
                                <a href="/XX_module_b/products/{{ $product->gtin }}" class="btn btn-sm">Edit / View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">No products associated with this company.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</main>
@endsection
