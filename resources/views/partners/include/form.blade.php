{{-- resources/views/partners/include/form.blade.php --}}

<div class="row g-3">

    {{-- ── Category ──────────────────────────────────────────────── --}}
    <div class="col-md-6">
        <label class="form-label">{{ __('Display Category') }} <span class="text-danger">*</span></label>
        <select name="category" id="partner_category"
            class="form-select @error('category') is-invalid @enderror"
            onchange="toggleDescription(this.value)" required>
            <option value="logo_only"
                {{ (isset($partner) && $partner->category === 'logo_only') || old('category', 'logo_only') === 'logo_only' ? 'selected' : '' }}>
                Logo Only
            </option>
            <option value="logo_with_description"
                {{ (isset($partner) && $partner->category === 'logo_with_description') || old('category') === 'logo_with_description' ? 'selected' : '' }}>
                Logo with Description
            </option>
        </select>
        @error('category')<span class="invalid-feedback">{{ $message }}</span>@enderror
        <div class="form-text">Choose how this partner appears on the frontend.</div>
    </div>

    {{-- ── Status & Sort ─────────────────────────────────────────── --}}
    <div class="col-md-3">
        <label class="form-label">{{ __('Sort Order') }}</label>
        <input type="number" name="sort_order" class="form-control" min="0"
            value="{{ isset($partner) ? $partner->sort_order : old('sort_order', 0) }}">
    </div>

    <div class="col-md-3 d-flex align-items-center pt-3">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="status" id="status" value="1"
                {{ (isset($partner) && $partner->status) || (!isset($partner) && old('status', true)) ? 'checked' : '' }}>
            <label class="form-check-label" for="status">{{ __('Active') }}</label>
        </div>
    </div>

    {{-- ── Title ──────────────────────────────────────────────────── --}}
    <div class="col-md-8">
        <label class="form-label">{{ __('Partner Name / Title') }} <span class="text-danger">*</span></label>
        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
            value="{{ isset($partner) ? $partner->title : old('title') }}"
            placeholder="e.g. Shifa International Hospital" required>
        @error('title')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>

    {{-- ── Logo ───────────────────────────────────────────────────── --}}
    <div class="col-md-4">
        <label class="form-label">{{ __('Logo') }}</label>
        @if(isset($partner) && $partner->logo)
            <div class="mb-2">
                <img src="{{ $partner->logo_url }}" alt="{{ $partner->title }}"
                    style="height:50px;object-fit:contain;border:1px solid #e2e8f0;border-radius:6px;padding:4px;">
            </div>
        @endif
        <input type="file" name="logo" class="form-control @error('logo') is-invalid @enderror"
            accept="image/webp,image/png,image/jpeg,image/svg+xml">
        <div class="form-text">Accepted: webp, png, jpg, svg — max 2MB</div>
        @error('logo')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>

    {{-- ── Description (TinyMCE — only for logo_with_description) ── --}}
    <div class="col-12" id="description-section"
        style="{{ (isset($partner) && $partner->category === 'logo_with_description') || old('category') === 'logo_with_description' ? '' : 'display:none' }}">
        <label class="form-label">{{ __('Description') }}</label>
        <textarea name="description" id="partner_description" class="form-control @error('description') is-invalid @enderror"
            rows="5">{{ isset($partner) ? $partner->description : old('description') }}</textarea>
        @error('description')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>

</div>

{{-- ── TinyMCE ────────────────────────────────────────────────────── --}}
<script src="https://cdn.tiny.cloud/1/mz3bz9i3ivb0r48r12nocp558z9b0dmhcc389c0yd64yw7j9/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
<script>
(function () {
    'use strict';

    var editorInitialized = false;

    function initEditor() {
        if (editorInitialized) return;
        tinymce.init({
            selector: '#partner_description',
            height: 300,
            menubar: false,
            branding: false,
            promotion: false,
            plugins: ['advlist','autolink','lists','link','image','charmap','preview','searchreplace','visualblocks','code','fullscreen','table','help','wordcount'],
            toolbar: 'undo redo | styles | bold italic underline | forecolor backcolor | alignleft aligncenter alignright | bullist numlist | link image | removeformat code',
            relative_urls: false,
            remove_script_host: false,
            document_base_url: '{{ url("/") }}/',
            setup: function (editor) {
                editor.on('change input keyup', function () { editor.save(); });
            },
        });
        editorInitialized = true;
    }

    window.toggleDescription = function (value) {
        var section = document.getElementById('description-section');
        if (value === 'logo_with_description') {
            section.style.display = '';
            initEditor();
        } else {
            section.style.display = 'none';
        }
    };

    // Init on page load if category is already logo_with_description
    var catSelect = document.getElementById('partner_category');
    if (catSelect && catSelect.value === 'logo_with_description') {
        initEditor();
    }

    // Sync TinyMCE on submit
    document.querySelectorAll('button[type="submit"], input[type="submit"]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (editorInitialized) tinymce.triggerSave();
        });
    });
})();
</script>