{{-- Optional preferred visit time. Params: $idPrefix, $col. Saved at the end of the message (StoreContactRequest). --}}
<div class="{{ $col }}">
    <label for="{{ $idPrefix }}-date" class="form-label">Preferred date (optional)</label>
    <input type="date" name="preferred_date" id="{{ $idPrefix }}-date" class="form-control" min="{{ now('Asia/Kolkata')->toDateString() }}" value="{{ old('preferred_date') }}">
    @error('preferred_date')<div class="text-danger small">{{ $message }}</div>@enderror
</div>
<div class="{{ $col }}">
    <label for="{{ $idPrefix }}-time" class="form-label">Preferred time (optional)</label>
    <select name="preferred_time" id="{{ $idPrefix }}-time" class="form-select">
        <option value="">Any time</option>
        @foreach (\App\Http\Requests\StoreContactRequest::TIMES as $time)
            <option value="{{ $time }}" @selected(old('preferred_time') === $time)>{{ $time }}</option>
        @endforeach
    </select>
    @error('preferred_time')<div class="text-danger small">{{ $message }}</div>@enderror
    <div class="form-text">We confirm the time when we call you.</div>
</div>
