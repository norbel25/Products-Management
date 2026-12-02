@extends('layouts.app')

@section('title', 'Create Company')
@section('show_nav', true)

@section('content')
<main class="page-container page-container--narrow">
    <section class="card">
        <div class="page-head">
            <div>
                <h1>Create New Company</h1>
                <p class="hint" style="margin: 0;">Register a French producer company with owner and contact details.</p>
            </div>
            <a href="/XX_module_b/companies" class="btn">Back to Companies</a>
        </div>

        <form action="/XX_module_b/companies/new" method="POST">
            @csrf
            @include('partials.company_form_fields')
            <div class="page-actions">
                <button type="submit" class="btn btn-primary">Create Company</button>
                <a href="/XX_module_b/companies" class="btn">Cancel</a>
            </div>
        </form>
    </section>
</main>
@endsection
