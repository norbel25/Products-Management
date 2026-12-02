@php
    $c = $company ?? null;
@endphp

<div class="form-grid">
    <div class="form-group">
        <label for="name">Company Name <span aria-hidden="true">*</span></label>
        <input
            type="text"
            name="name"
            id="name"
            autocomplete="organization"
            value="{{ old('name', $c?->name) }}"
            required
            @error('name') aria-invalid="true" aria-describedby="name-error" @enderror
        >
        @error('name') <p id="name-error" class="error-text" role="alert">{{ $message }}</p> @enderror
    </div>

    <div class="form-group">
        <label for="telephone">Company Telephone Number <span aria-hidden="true">*</span></label>
        <input
            type="text"
            name="telephone"
            id="telephone"
            inputmode="tel"
            autocomplete="tel"
            value="{{ old('telephone', $c?->telephone) }}"
            required
            @error('telephone') aria-invalid="true" aria-describedby="telephone-error" @enderror
        >
        @error('telephone') <p id="telephone-error" class="error-text" role="alert">{{ $message }}</p> @enderror
    </div>

    <div class="form-group">
        <label for="email">Company Email Address <span aria-hidden="true">*</span></label>
        <input
            type="email"
            name="email"
            id="email"
            autocomplete="email"
            autocorrect="off"
            autocapitalize="none"
            spellcheck="false"
            value="{{ old('email', $c?->email) }}"
            required
            @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
        >
        @error('email') <p id="email-error" class="error-text" role="alert">{{ $message }}</p> @enderror
    </div>

    <div class="form-group">
        <label for="address">Company Address <span aria-hidden="true">*</span></label>
        <input
            type="text"
            name="address"
            id="address"
            autocomplete="street-address"
            value="{{ old('address', $c?->address) }}"
            required
            @error('address') aria-invalid="true" aria-describedby="address-error" @enderror
        >
        @error('address') <p id="address-error" class="error-text" role="alert">{{ $message }}</p> @enderror
    </div>
</div>

<h3>Owner Information</h3>
<div class="form-grid">
    <div class="form-group">
        <label for="owner_name">Owner's Name <span aria-hidden="true">*</span></label>
        <input
            type="text"
            name="owner_name"
            id="owner_name"
            value="{{ old('owner_name', $c?->owner_name) }}"
            required
            @error('owner_name') aria-invalid="true" aria-describedby="owner-name-error" @enderror
        >
        @error('owner_name') <p id="owner-name-error" class="error-text" role="alert">{{ $message }}</p> @enderror
    </div>

    <div class="form-group">
        <label for="owner_mobile">Owner's Mobile Number <span aria-hidden="true">*</span></label>
        <input
            type="text"
            name="owner_mobile"
            id="owner_mobile"
            inputmode="tel"
            value="{{ old('owner_mobile', $c?->owner_mobile) }}"
            required
            @error('owner_mobile') aria-invalid="true" aria-describedby="owner-mobile-error" @enderror
        >
        @error('owner_mobile') <p id="owner-mobile-error" class="error-text" role="alert">{{ $message }}</p> @enderror
    </div>

    <div class="form-group form-group--full">
        <label for="owner_email">Owner's Email Address <span aria-hidden="true">*</span></label>
        <input
            type="email"
            name="owner_email"
            id="owner_email"
            autocorrect="off"
            autocapitalize="none"
            spellcheck="false"
            value="{{ old('owner_email', $c?->owner_email) }}"
            required
            @error('owner_email') aria-invalid="true" aria-describedby="owner-email-error" @enderror
        >
        @error('owner_email') <p id="owner-email-error" class="error-text" role="alert">{{ $message }}</p> @enderror
    </div>
</div>

<h3>Contact Information</h3>
<div class="form-grid">
    <div class="form-group">
        <label for="contact_name">Contact's Name <span aria-hidden="true">*</span></label>
        <input
            type="text"
            name="contact_name"
            id="contact_name"
            value="{{ old('contact_name', $c?->contact_name) }}"
            required
            @error('contact_name') aria-invalid="true" aria-describedby="contact-name-error" @enderror
        >
        @error('contact_name') <p id="contact-name-error" class="error-text" role="alert">{{ $message }}</p> @enderror
    </div>

    <div class="form-group">
        <label for="contact_mobile">Contact's Mobile Number <span aria-hidden="true">*</span></label>
        <input
            type="text"
            name="contact_mobile"
            id="contact_mobile"
            inputmode="tel"
            value="{{ old('contact_mobile', $c?->contact_mobile) }}"
            required
            @error('contact_mobile') aria-invalid="true" aria-describedby="contact-mobile-error" @enderror
        >
        @error('contact_mobile') <p id="contact-mobile-error" class="error-text" role="alert">{{ $message }}</p> @enderror
    </div>

    <div class="form-group form-group--full">
        <label for="contact_email">Contact's Email Address <span aria-hidden="true">*</span></label>
        <input
            type="email"
            name="contact_email"
            id="contact_email"
            autocorrect="off"
            autocapitalize="none"
            spellcheck="false"
            value="{{ old('contact_email', $c?->contact_email) }}"
            required
            @error('contact_email') aria-invalid="true" aria-describedby="contact-email-error" @enderror
        >
        @error('contact_email') <p id="contact-email-error" class="error-text" role="alert">{{ $message }}</p> @enderror
    </div>
</div>
