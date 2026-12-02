@php
    $c = $company ?? null;
@endphp

<div class="form-group">
    <label for="name">Company Name</label>
    <input type="text" name="name" id="name" value="{{ old('name', $c?->name) }}" required>
    @error('name') <p class="error">{{ $message }}</p> @enderror
</div>

<div class="form-group">
    <label for="address">Company Address</label>
    <input type="text" name="address" id="address" value="{{ old('address', $c?->address) }}" required>
    @error('address') <p class="error">{{ $message }}</p> @enderror
</div>

<div class="form-group">
    <label for="telephone">Company Telephone Number</label>
    <input type="text" name="telephone" id="telephone" value="{{ old('telephone', $c?->telephone) }}" required>
    @error('telephone') <p class="error">{{ $message }}</p> @enderror
</div>

<div class="form-group">
    <label for="email">Company Email Address</label>
    <input type="email" name="email" id="email" value="{{ old('email', $c?->email) }}" required>
    @error('email') <p class="error">{{ $message }}</p> @enderror
</div>

<h3>Owner Information</h3>
<div class="form-group">
    <label for="owner_name">Owner's Name</label>
    <input type="text" name="owner_name" id="owner_name" value="{{ old('owner_name', $c?->owner_name) }}" required>
    @error('owner_name') <p class="error">{{ $message }}</p> @enderror
</div>

<div class="form-group">
    <label for="owner_mobile">Owner's Mobile Number</label>
    <input type="text" name="owner_mobile" id="owner_mobile" value="{{ old('owner_mobile', $c?->owner_mobile) }}" required>
    @error('owner_mobile') <p class="error">{{ $message }}</p> @enderror
</div>

<div class="form-group">
    <label for="owner_email">Owner's Email Address</label>
    <input type="email" name="owner_email" id="owner_email" value="{{ old('owner_email', $c?->owner_email) }}" required>
    @error('owner_email') <p class="error">{{ $message }}</p> @enderror
</div>

<h3>Contact Information</h3>
<div class="form-group">
    <label for="contact_name">Contact's Name</label>
    <input type="text" name="contact_name" id="contact_name" value="{{ old('contact_name', $c?->contact_name) }}" required>
    @error('contact_name') <p class="error">{{ $message }}</p> @enderror
</div>

<div class="form-group">
    <label for="contact_mobile">Contact's Mobile Number</label>
    <input type="text" name="contact_mobile" id="contact_mobile" value="{{ old('contact_mobile', $c?->contact_mobile) }}" required>
    @error('contact_mobile') <p class="error">{{ $message }}</p> @enderror
</div>

<div class="form-group">
    <label for="contact_email">Contact's Email Address</label>
    <input type="email" name="contact_email" id="contact_email" value="{{ old('contact_email', $c?->contact_email) }}" required>
    @error('contact_email') <p class="error">{{ $message }}</p> @enderror
</div>
