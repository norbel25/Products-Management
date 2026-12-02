@extends('layouts.app')

@section('title', $showingDeactivated ? 'Deactivated Companies' : 'Managing Companies')
@section('show_nav', true)

@section('content')
<main class="page-container">
    <section class="card">
        <div class="page-head">
            <div>
                <h1>{{ $showingDeactivated ? 'Deactivated Companies' : 'Manage Active Companies' }}</h1>
                <p class="hint" style="margin: 0;">
                    {{ $showingDeactivated ? 'Companies marked as deactivated (their products are hidden).' : 'Active French partner companies.' }}
                </p>
            </div>
            <div class="page-actions">
                <a href="/XX_module_b/companies/new" class="btn btn-primary">+ Add New Company</a>
                @if($showingDeactivated)
                    <a href="/XX_module_b/companies" class="btn">View Active Companies</a>
                @else
                    <a href="/XX_module_b/companies/deactivated" class="btn">View Deactivated Companies</a>
                @endif
            </div>
        </div>

        @if(session('status'))
            <div class="alert alert-success" role="status">{{ session('status') }}</div>
        @endif

        <div tabindex="0" role="region" aria-labelledby="companies-table-caption" class="table-wrapper">
            <table class="data-table">
                <caption id="companies-table-caption">
                    {{ $showingDeactivated ? 'Deactivated companies directory' : 'Active companies directory' }}
                </caption>
                <thead>
                    <tr>
                        <th scope="col">Company Name</th>
                        <th scope="col">Telephone</th>
                        <th scope="col">Email</th>
                        <th scope="col">Address</th>
                        <th scope="col">Owner</th>
                        <th scope="col">Contact</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($companies as $company)
                        <tr>
                            <th scope="row" class="cell-nowrap">
                                <a href="/XX_module_b/companies/{{ $company->id }}">{{ $company->name }}</a>
                            </th>
                            <td data-label="Telephone" class="cell-nowrap">{{ $company->telephone }}</td>
                            <td data-label="Email"><span class="cell-truncate">{{ $company->email }}</span></td>
                            <td data-label="Address" class="cell-address">{{ $company->address }}</td>
                            <td data-label="Owner" class="cell-nowrap">{{ $company->owner_name }}</td>
                            <td data-label="Contact" class="cell-nowrap">{{ $company->contact_name }}</td>
                            <td data-label="Actions">
                                <div class="table-actions">
                                    <a href="/XX_module_b/companies/{{ $company->id }}" class="btn btn-sm">View</a>
                                    <a href="/XX_module_b/companies/update/{{ $company->id }}" class="btn btn-sm">Edit</a>
                                    @if(!$company->is_deactivated)
                                        <form action="/XX_module_b/companies/{{ $company->id }}/deactivate" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-danger">Deactivate</button>
                                        </form>
                                    @else
                                        <form action="/XX_module_b/companies/{{ $company->id }}/activate" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-primary">Activate</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">No companies found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</main>
@endsection
