{{-- resources/views/galleries/include/form.blade.php --}}

@php
    $s1 = (isset($gallery) && !empty($gallery->slide1)) ? $gallery->slide1 : (old('slide1') ?: []);
    $s2 = (isset($gallery) && !empty($gallery->slide2)) ? $gallery->slide2 : (old('slide2') ?: []);
    $s3 = (isset($gallery) && !empty($gallery->slide3)) ? $gallery->slide3 : (old('slide3') ?: []);
@endphp

{{-- Title & Status --}}
<div class="card mb-4">
    <div class="card-header fw-semibold"><i class="bi bi-collection me-1"></i> {{ __('Gallery Info') }}</div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label">{{ __('Gallery Title') }}</label>
                <input type="text" name="title" class="form-control"
                    value="{{ isset($gallery) ? $gallery->title : old('title') }}"
                    placeholder="e.g. Main Gallery / LIA Section">
            </div>
            <div class="col-md-4 d-flex align-items-center pt-3">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1"
                        {{ (isset($gallery) && $gallery->is_active) || (!isset($gallery) && old('is_active', true)) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">{{ __('Active') }}</label>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Slide 1 --}}
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-semibold"><i class="bi bi-images me-1"></i> {{ __('Slide 1') }}</span>
        <button type="button" class="btn btn-sm btn-outline-primary" onclick="addSlideRow('slide1-container', 'slide1')">
            <i class="bi bi-plus-lg me-1"></i> Add Image
        </button>
    </div>
    <div class="card-body">
        <div id="slide1-container">
            @forelse($s1 as $i => $img)
            <div class="repeater-row border rounded p-3 mb-2">
                @include('galleries.include.slide-row', ['slide' => 'slide1', 'i' => $i, 'img' => $img])
            </div>
            @empty
            <p class="text-muted small" id="slide1-empty">No images added.</p>
            @endforelse
        </div>
    </div>
</div>

{{-- Slide 2 --}}
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-semibold"><i class="bi bi-images me-1"></i> {{ __('Slide 2') }}</span>
        <button type="button" class="btn btn-sm btn-outline-primary" onclick="addSlideRow('slide2-container', 'slide2')">
            <i class="bi bi-plus-lg me-1"></i> Add Image
        </button>
    </div>
    <div class="card-body">
        <div id="slide2-container">
            @forelse($s2 as $i => $img)
            <div class="repeater-row border rounded p-3 mb-2">
                @include('galleries.include.slide-row', ['slide' => 'slide2', 'i' => $i, 'img' => $img])
            </div>
            @empty
            <p class="text-muted small" id="slide2-empty">No images added.</p>
            @endforelse
        </div>
    </div>
</div>

{{-- Slide 3 --}}
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-semibold"><i class="bi bi-images me-1"></i> {{ __('Slide 3') }}</span>
        <button type="button" class="btn btn-sm btn-outline-primary" onclick="addSlideRow('slide3-container', 'slide3')">
            <i class="bi bi-plus-lg me-1"></i> Add Image
        </button>
    </div>
    <div class="card-body">
        <div id="slide3-container">
            @forelse($s3 as $i => $img)
            <div class="repeater-row border rounded p-3 mb-2">
                @include('galleries.include.slide-row', ['slide' => 'slide3', 'i' => $i, 'img' => $img])
            </div>
            @empty
            <p class="text-muted small" id="slide3-empty">No images added.</p>
            @endforelse
        </div>
    </div>
</div>

<script>
// Track indexes per slide
var slideIdx = {
    slide1: {{ count($s1) }},
    slide2: {{ count($s2) }},
    slide3: {{ count($s3) }},
};

// Remove row
document.addEventListener('click', function(e) {
    if (e.target.closest('.btn-remove-row')) {
        e.target.closest('.repeater-row').remove();
    }
});

function addSlideRow(containerId, slide) {
    var emptyEl = document.getElementById(slide + '-empty');
    if (emptyEl) emptyEl.remove();
    var i = slideIdx[slide]++;
    var row = document.createElement('div');
    row.className = 'repeater-row border rounded p-3 mb-2';
    row.innerHTML =
        '<div class="row g-2 align-items-center">' +
            '<div class="col-md-5">' +
                '<label class="form-label small fw-semibold">Image</label>' +
                '<input type="file" name="'+slide+'['+i+'][image_file]" class="form-control form-control-sm" accept="image/*">' +
            '</div>' +
            '<div class="col-md-4">' +
                '<label class="form-label small fw-semibold">Alt Text</label>' +
                '<input type="text" name="'+slide+'['+i+'][alt]" class="form-control form-control-sm" placeholder="e.g. Classroom session">' +
            '</div>' +
            '<div class="col-md-2">' +
                '<label class="form-label small fw-semibold">Sort</label>' +
                '<input type="number" name="'+slide+'['+i+'][sort_order]" class="form-control form-control-sm" value="'+i+'" min="0">' +
            '</div>' +
            '<div class="col-md-1 d-flex align-items-end">' +
                '<button type="button" class="btn btn-sm btn-outline-danger btn-remove-row w-100"><i class="bi bi-trash"></i></button>' +
            '</div>' +
        '</div>';
    document.getElementById(containerId).appendChild(row);
    row.querySelector('input').focus();
}
</script>