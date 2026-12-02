@extends('layouts.app')

@section('title', 'Admin - Home')
@section('show_nav', true)

@section('content')
<main class="page-container">
    <section class="card">
        <div class="page-head">
            <div>
                <h1>Admin Management</h1>
                <p class="hint" style="margin: 0;">Manage French product records, companies, and public verification.</p>
            </div>
        </div>

        <div class="hub-grid">
            <a href="/XX_module_b/companies" class="hub-card">
                <div>
                    <h2>Managing Companies</h2>
                    <p class="hint">View active and deactivated companies, edit details, and inspect associated products.</p>
                </div>
                <span class="btn btn-primary">Open Companies</span>
            </a>

            <a href="/XX_module_b/products" class="hub-card">
                <div>
                    <h2>Managing Products</h2>
                    <p class="hint">Create, edit, upload images, toggle visibility, and manage GTIN product entries.</p>
                </div>
                <span class="btn btn-primary">Open Products</span>
            </a>

            <a href="/XX_module_b/validation" class="hub-card">
                <div>
                    <h2>Public GTIN Verification</h2>
                    <p class="hint">Open the public bulk GTIN checker or inspect the JSON API output.</p>
                </div>
                <span class="btn">Open Bulk Verifier</span>
            </a>
        </div>
    </section>
</main>
@endsection
