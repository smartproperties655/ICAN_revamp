{{-- resources/views/announcements/include/form.blade.php --}}

<div class="row g-3">

    {{-- Title --}}
    <div class="col-md-8">
        <label class="form-label">{{ __('Title') }} <span class="text-danger">*</span></label>
        <input type="text" name="title"
            class="form-control @error('title') is-invalid @enderror"
            value="{{ isset($announcement) ? $announcement->title : old('title') }}"
            placeholder="Announcement title" required>
        @error('title')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>

    {{-- Category --}}
    <div class="col-md-4">
        <label class="form-label">{{ __('Category') }} <span class="text-danger">*</span></label>
        <select name="announcement_category_id"
            class="form-select @error('announcement_category_id') is-invalid @enderror" required>
            <option value="">-- {{ __('Select Category') }} --</option>
            @foreach($announcementCategories as $cat)
            <option value="{{ $cat->id }}"
                {{ (isset($announcement) && $announcement->announcement_category_id == $cat->id) || old('announcement_category_id') == $cat->id ? 'selected' : '' }}>
                {{ $cat->title }}
            </option>
            @endforeach
        </select>
        @error('announcement_category_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>

    {{-- Description --}}
    <div class="col-12">
        <label class="form-label">{{ __('Description') }} <span class="text-danger">*</span></label>
        <textarea name="description" rows="4"
            class="form-control @error('description') is-invalid @enderror"
            placeholder="Enter announcement details..." required>{{ isset($announcement) ? $announcement->description : old('description') }}</textarea>
        @error('description')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>

    {{-- Date --}}
    <div class="col-md-4">
        <label class="form-label">{{ __('Announcement Date') }}</label>
        <input type="date" name="announcement_date"
            class="form-control @error('announcement_date') is-invalid @enderror"
            value="{{ isset($announcement) && $announcement->announcement_date ? $announcement->announcement_date->format('Y-m-d') : old('announcement_date') }}">
        @error('announcement_date')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>

    {{-- CTA Text --}}
    <div class="col-md-4">
        <label class="form-label">{{ __('CTA Button Text') }}</label>
        <input type="text" name="cta_text"
            class="form-control @error('cta_text') is-invalid @enderror"
            value="{{ isset($announcement) ? $announcement->cta_text : old('cta_text') }}"
            placeholder="e.g. Download PDF, Learn More">
        @error('cta_text')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>

    {{-- Status --}}
    <div class="col-md-4 d-flex align-items-center pt-3">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="status" id="status" value="1"
                {{ (isset($announcement) && $announcement->status) || (!isset($announcement) && old('status', true)) ? 'checked' : '' }}>
            <label class="form-check-label" for="status">{{ __('Active') }}</label>
        </div>
    </div>

    {{-- CTA Type --}}
    <div class="col-md-4">
        <label class="form-label">{{ __('CTA Type') }}</label>
        <select name="cta_type" id="cta_type"
            class="form-select @error('cta_type') is-invalid @enderror"
            onchange="toggleCtaType(this.value)">
            <option value="">-- {{ __('Select Type') }} --</option>
            <option value="url"
                {{ (isset($announcement) && $announcement->cta_type === 'url') || old('cta_type') === 'url' ? 'selected' : '' }}>
                URL / Link
            </option>
            <option value="file"
                {{ (isset($announcement) && $announcement->cta_type === 'file') || old('cta_type') === 'file' ? 'selected' : '' }}>
                File Upload
            </option>
        </select>
        @error('cta_type')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>

    {{-- CTA URL --}}
    <div class="col-md-8" id="cta-url-section"
        style="{{ (isset($announcement) && $announcement->cta_type === 'file') || old('cta_type') === 'file' ? 'display:none' : '' }}">
        <label class="form-label">{{ __('CTA URL') }}</label>
        <input type="url" name="cta_url"
            class="form-control @error('cta_url') is-invalid @enderror"
            value="{{ isset($announcement) ? $announcement->cta_url : old('cta_url') }}"
            placeholder="https://...">
        @error('cta_url')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>

    {{-- CTA File --}}
    <div class="col-md-8" id="cta-file-section"
        style="{{ (isset($announcement) && $announcement->cta_type === 'file') || old('cta_type') === 'file' ? '' : 'display:none' }}">
        <label class="form-label">{{ __('CTA File') }}</label>
        @if(isset($announcement) && $announcement->cta_file)
            <div class="mb-2">
                <a href="{{ $announcement->cta_file_url }}" target="_blank"
                    class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-file-earmark me-1"></i> Current File
                </a>
            </div>
        @endif
        <input type="file" name="cta_file"
            class="form-control @error('cta_file') is-invalid @enderror">
        <div class="form-text">Accepted: PDF, DOC, DOCX, XLS, XLSX— max 10MB</div>
        @error('cta_file')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>

</div>

<script>
function toggleCtaType(val) {
    document.getElementById('cta-url-section').style.display  = val === 'file' ? 'none' : '';
    document.getElementById('cta-file-section').style.display = val === 'file' ? '' : 'none';
}

// Init on page load
(function() {
    var sel = document.getElementById('cta_type');
    if (sel && sel.value) toggleCtaType(sel.value);
})();
</script>