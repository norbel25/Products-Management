@extends('layouts.app')

@section('title', 'Edit Company - ' . $company->name)
@section('show_nav', true)

@section('content')
<main class="page-container page-container--narrow">
    <section class="card">
        <div class="page-head">
            <div>
                <h1>Edit Company: {{ $company->name }}</h1>
                <p class="hint" style="margin: 0;">Update company, owner, and primary contact records.</p>
            </div>
            <a href="/XX_module_b/companies" class="btn">Back to Companies</a>
        </div>

        <form action="/XX_module_b/companies/update/{{ $company->id }}" method="POST">
            @csrf
            @method('PUT')
            @include('partials.company_form_fields', ['company' => $company])
            <div class="page-actions">
                <button type="submit" class="btn btn-primary">Save Changes</button>
                <a href="/XX_module_b/companies/{{ $company->id }}" class="btn">Cancel</a>
            </div>
        </form>
    </section>
</main>
@endsection
