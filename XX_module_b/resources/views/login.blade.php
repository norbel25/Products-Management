@extends('layouts.app')

@section('title', 'Admin Login')

@section('content')
<main class="page-container--centered">
    <section class="card card--compact" aria-labelledby="login-heading">
        <div style="display:flex; align-items:center; gap:0.6rem; margin-block-end:0.5rem;">
            <span class="brand-flag" aria-hidden="true"><span></span><span></span><span></span></span>
            <span class="hint">Made-in-France Products Management</span>
        </div>

        <h1 id="login-heading">Admin Login</h1>
        <p class="hint" style="margin-block-end: 1.25rem;">Enter the administrator passphrase to manage companies and products.</p>

        <form action="/XX_module_b/login" method="POST">
            @csrf

            <div class="form-group">
                <label for="passphrase">Passphrase <span aria-hidden="true">*</span></label>
                <div class="input-with-toggle">
                    <input
                        type="password"
                        name="passphrase"
                        id="passphrase"
                        autocomplete="current-password"
                        required
                        @error('passphrase') aria-invalid="true" aria-describedby="passphrase-error" @enderror
                    >
                    <button
                        type="button"
                        id="toggle-passphrase"
                        class="btn"
                        aria-pressed="false"
                        aria-label="Show passphrase"
                    >
                        Show
                    </button>
                </div>
                @error('passphrase')
                    <p id="passphrase-error" class="error-text" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary" style="inline-size: 100%;">Sign in</button>
        </form>

        <p style="margin-block: 1.25rem 0; font-size: 0.9rem;">
            Public tools: <a href="/XX_module_b/validation">Bulk GTIN Verification</a>
        </p>
    </section>
</main>

<script>
    const passphraseInput = document.getElementById('passphrase');
    const toggleBtn = document.getElementById('toggle-passphrase');
    toggleBtn?.addEventListener('click', () => {
        const isHidden = passphraseInput.type === 'password';
        passphraseInput.type = isHidden ? 'text' : 'password';
        toggleBtn.setAttribute('aria-pressed', String(isHidden));
        toggleBtn.setAttribute('aria-label', isHidden ? 'Hide passphrase' : 'Show passphrase');
        toggleBtn.textContent = isHidden ? 'Hide' : 'Show';
    });
</script>
@endsection
