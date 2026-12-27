{{--
    Booking form for service and area pages. Saves to the same place as the /contact form.
    Params: $service (string, sent as the subject), $formTitle (string), $messageLabel (optional)
--}}
<section id="book" class="py-5 bg-white border-top" aria-labelledby="booking-form-heading">
    <div class="container py-3" style="max-width: 800px;">
        <h2 id="booking-form-heading" class="h2 fw-bold mb-2">{{ $formTitle }}</h2>
        <p class="text-muted mb-4">Send your details and we will call you back during opening hours. For a faster reply, call or WhatsApp {{ config('seo.business.phone') }}.</p>
        <form action="{{ route('contact.store') }}" method="POST">
            @csrf
            <input type="hidden" name="subject" value="{{ $service }}">
            <input type="hidden" name="page" value="{{ $service }} page">
            <div class="row g-3">
                @foreach (['name' => ['Name', 'text', 'name'], 'mobile' => ['Mobile number', 'tel', 'tel'], 'email' => ['Email', 'email', 'email']] as $field => [$label, $type, $autocomplete])
                    <div class="col-md-4">
                        <label for="booking-{{ $field }}" class="form-label">{{ $label }}</label>
                        <input type="{{ $type }}" name="{{ $field }}" id="booking-{{ $field }}" class="form-control" autocomplete="{{ $autocomplete }}" value="{{ old($field) }}" required>
                        @error($field)<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                @endforeach
                @include('common.preferred-time', ['idPrefix' => 'booking', 'col' => 'col-md-6'])
                <div class="col-12">
                    <label for="booking-message" class="form-label">{{ $messageLabel ?? 'Brand, problem and your area' }}</label>
                    <textarea name="message" id="booking-message" class="form-control" rows="4" required>{{ old('message') }}</textarea>
                    @error('message')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <button id="submitBtn" class="btn btn-primary py-3 px-5" type="submit">Request a Visit</button>
                    <button id="loadingBtn" class="btn btn-primary py-3 px-5 d-none" type="button" disabled>Sending...</button>
                </div>
            </div>
        </form>
    </div>
</section>
