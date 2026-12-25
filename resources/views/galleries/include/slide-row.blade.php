{{-- resources/views/galleries/include/slide-row.blade.php --}}
{{-- Used by form.blade.php for existing slide images --}}

<div class="row g-2 align-items-center">

    {{-- Preview --}}
    @if(!empty($img['src']))
        <div class="col-auto">
            <img src="{{ asset('storage/' . $img['src']) }}" alt="{{ $img['alt'] ?? '' }}"
                style="width:56px;height:56px;object-fit:cover;border-radius:6px;border:1px solid #e2e8f0;">
        </div>
    @endif

    <div class="col-md-4">
        <label class="form-label small fw-semibold">{{ __('Replace Image') }}</label>
        <input type="file" name="{{ $slide }}[{{ $i }}][image_file]" class="form-control form-control-sm"
            accept="image/*">
        {{-- Keep existing path --}}
        @if(!empty($img['src']))
            <input type="hidden" name="{{ $slide }}[{{ $i }}][src]" value="{{ $img['src'] }}">
        @endif
    </div>

    <div class="col-md-4">
        <label class="form-label small fw-semibold">{{ __('Alt Text') }}</label>
        <input type="text" name="{{ $slide }}[{{ $i }}][alt]" class="form-control form-control-sm"
            value="{{ $img['alt'] ?? '' }}" placeholder="e.g. Classroom session">
    </div>

    <div class="col-md-2">
        <label class="form-label small fw-semibold">{{ __('Sort') }}</label>
        <input type="number" name="{{ $slide }}[{{ $i }}][sort_order]" class="form-control form-control-sm"
            value="{{ $img['sort_order'] ?? $i }}" min="0">
    </div>

    <div class="col-md-1 d-flex align-items-end">
        <button type="button" class="btn btn-sm btn-outline-danger btn-remove-row w-100">
            <i class="bi bi-trash"></i>
        </button>
    </div>

</div>