@extends('layouts.app')

@section('title', 'GTIN Bulk Verification')

@section('content')
<main class="page-container page-container--narrow">
    <section class="card">
        <div class="page-head">
            <div>
                <div style="display:flex; align-items:center; gap:0.5rem; margin-block-end:0.35rem;">
                    <span class="brand-flag" aria-hidden="true"><span></span><span></span><span></span></span>
                    <span class="hint">Public Verification Portal</span>
                </div>
                <h1>GTIN Bulk Verification</h1>
            </div>
        </div>

        <form action="/XX_module_b/validation" method="POST">
            @csrf
            <div class="form-group">
                <label for="gtins">Enter GTIN numbers (one per line)</label>
                <textarea
                    name="gtins"
                    id="gtins"
                    rows="6"
                    autocorrect="off"
                    autocapitalize="none"
                    spellcheck="false"
                    aria-describedby="gtins-help"
                    placeholder="37900123458228&#10;03000123456789"
                >{{ $rawInput }}</textarea>
                <span id="gtins-help" class="hint">Separate multiple GTIN codes with line breaks. Active registered GTINs are valid.</span>
            </div>
            <button type="submit" class="btn btn-primary">Verify GTINs</button>
        </form>

        @if ($results !== null)
            <div style="margin-block-start: 1.5rem;" role="region" aria-live="polite" aria-label="Verification Results">
                @if ($allValid)
                    <div class="all-valid-banner">
                        <span class="tick-circle" aria-hidden="true">&#10004;</span>
                        <span>All valid</span>
                    </div>
                @endif

                @if (count($results) === 0)
                    <p class="hint">No GTIN numbers entered.</p>
                @else
                    <div tabindex="0" role="region" aria-labelledby="validation-table-caption" class="table-wrapper">
                        <table class="data-table">
                            <caption id="validation-table-caption">GTIN verification results</caption>
                            <thead>
                                <tr>
                                    <th scope="col">GTIN</th>
                                    <th scope="col">Result</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($results as $row)
                                    <tr>
                                        <th scope="row">
                                            @if ($row['valid'])
                                                <a href="/XX_module_b/01/{{ $row['gtin'] }}">{{ $row['gtin'] }}</a>
                                            @else
                                                {{ $row['gtin'] }}
                                            @endif
                                        </th>
                                        <td data-label="Result">
                                            @if ($row['valid'])
                                                <span class="badge badge-active">&#10003; Valid</span>
                                            @else
                                                <span class="badge badge-hidden">&#10007; Invalid</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        @endif
    </section>
</main>
@endsection
