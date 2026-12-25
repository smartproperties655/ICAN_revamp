{{-- ============================================================
     resources/views/blogs/include/form.blade.php
     Uses Quill.js for the detail editor (CDN, no npm needed)
     ============================================================ --}}

@php
    $tagItems = (isset($blog) && !empty($blog->tags)) ? $blog->tags : (old('tags') ?: []);
@endphp

{{-- ── SECTION 1: Basic Info ───────────────────────────────────── --}}
<div class="card mb-4">
    <div class="card-header fw-semibold">
        <i class="bi bi-pencil-square me-1"></i> {{ __('Basic Information') }}
    </div>
    <div class="card-body">
        <div class="row g-3">

            <div class="col-md-8">
                <label for="title" class="form-label">{{ __('Title') }} <span class="text-danger">*</span></label>
                <input type="text" name="title" id="title"
                    class="form-control @error('title') is-invalid @enderror"
                    value="{{ isset($blog) ? $blog->title : old('title') }}"
                    placeholder="{{ __('Blog post title') }}" required />
                @error('title')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="col-md-4">
                <label for="blog_category_id" class="form-label">{{ __('Category') }}</label>
                <select name="blog_category_id" id="blog_category_id"
                    class="form-select @error('blog_category_id') is-invalid @enderror">
                    <option value="">-- {{ __('Select Category') }} --</option>
                    @foreach($blogCategories as $cat)
                        <option value="{{ $cat->id }}"
                            {{ (isset($blog) && $blog->blog_category_id == $cat->id) || old('blog_category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->title }}
                        </option>
                    @endforeach
                </select>
                @error('blog_category_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="col-md-6">
                <label for="author" class="form-label">{{ __('Author') }}</label>
                <input type="text" name="author" id="author"
                    class="form-control @error('author') is-invalid @enderror"
                    value="{{ isset($blog) ? $blog->author : old('author') }}"
                    placeholder="{{ __('Author name') }}" />
                @error('author')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="col-md-3">
                <label for="read_time" class="form-label">{{ __('Read Time') }}</label>
                <input type="text" name="read_time" id="read_time"
                    class="form-control @error('read_time') is-invalid @enderror"
                    value="{{ isset($blog) ? $blog->read_time : old('read_time') }}"
                    placeholder="e.g. 5 min read" />
                @error('read_time')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="col-md-3">
                <label for="sort_order" class="form-label">{{ __('Sort Order') }}</label>
                <input type="number" name="sort_order" id="sort_order" min="0"
                    class="form-control @error('sort_order') is-invalid @enderror"
                    value="{{ isset($blog) ? $blog->sort_order : old('sort_order', 0) }}" />
                @error('sort_order')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="col-12">
                <label for="short_desp" class="form-label">{{ __('Short Description') }} <span class="text-danger">*</span></label>
                <textarea name="short_desp" id="short_desp" rows="3"
                    class="form-control @error('short_desp') is-invalid @enderror"
                    placeholder="{{ __('Brief summary shown on blog listing...') }}" required>{{ isset($blog) ? $blog->short_desp : old('short_desp') }}</textarea>
                @error('short_desp')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

        </div>
    </div>
</div>

{{-- ── SECTION 2: Feature Image ────────────────────────────────── --}}
<div class="card mb-4">
    <div class="card-header fw-semibold">
        <i class="bi bi-image me-1"></i> {{ __('Feature Image') }}
    </div>
    <div class="card-body">
        @if(isset($blog) && $blog->feature_image)
            <div class="mb-3">
                <img src="{{ $blog->feature_image_url }}" alt="Current"
                    class="img-thumbnail" style="height:120px; object-fit:cover;">
                <small class="d-block text-muted mt-1">{{ __('Upload a new image to replace') }}</small>
            </div>
        @endif
        <input type="file" name="feature_image" id="feature_image"
            class="form-control @error('feature_image') is-invalid @enderror"
            accept="image/webp,image/jpeg,image/png" />
        <div class="form-text">{{ __('Accepted: webp, jpg, png — max 2MB') }}</div>
        @error('feature_image')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>
</div>

<div class="card mb-4">
    <div class="card-header fw-semibold">
        <i class="bi bi-file-richtext me-1"></i> {{ __('Blog Content') }} <span class="text-danger">*</span>
    </div>
    <div class="card-body p-2">
        <textarea name="detail" id="detail"
            class="@error('detail') is-invalid @enderror">{{ isset($blog) ? $blog->detail : old('detail') }}</textarea>
        @error('detail')<span class="text-danger small">{{ $message }}</span>@enderror
    </div>
</div>

{{-- ── SECTION 4: Tags ─────────────────────────────────────────── --}}
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-semibold"><i class="bi bi-tags me-1"></i> {{ __('Tags') }}</span>
        <button type="button" class="btn btn-sm btn-outline-primary" id="btn-add-tag">
            <i class="bi bi-plus-lg me-1"></i> {{ __('Add Tag') }}
        </button>
    </div>
    <div class="card-body">
        <div id="tags-container">
            @forelse($tagItems as $i => $tag)
                <div class="repeater-tag-row d-flex gap-2 mb-2">
                    <input type="text" name="tags[{{ $i }}]"
                        class="form-control form-control-sm"
                        value="{{ $tag }}"
                        placeholder="e.g. Language Learning" />
                    <button type="button" class="btn btn-sm btn-outline-danger btn-remove-row">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            @empty
                <p class="text-muted small mb-0" id="tags-empty">{{ __('No tags added yet.') }}</p>
            @endforelse
        </div>
    </div>
</div>

{{-- ── SECTION 5: SEO ──────────────────────────────────────────── --}}
<div class="card mb-4">
    <div class="card-header fw-semibold">
        <i class="bi bi-search me-1"></i> {{ __('SEO & Publishing') }}
    </div>
    <div class="card-body">
        <div class="row g-3">

            <div class="col-md-6">
                <label for="meta_title" class="form-label">{{ __('Meta Title') }}</label>
                <input type="text" name="meta_title" id="meta_title"
                    class="form-control @error('meta_title') is-invalid @enderror"
                    value="{{ isset($blog) ? $blog->meta_title : old('meta_title') }}"
                    placeholder="{{ __('Defaults to title if empty') }}" />
                @error('meta_title')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="col-md-6">
                <label for="meta_keywords" class="form-label">{{ __('Meta Keywords') }}</label>
                <input type="text" name="meta_keywords" id="meta_keywords"
                    class="form-control @error('meta_keywords') is-invalid @enderror"
                    value="{{ isset($blog) ? $blog->meta_keywords : old('meta_keywords') }}"
                    placeholder="keyword1, keyword2, keyword3" />
                @error('meta_keywords')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="col-12">
                <label for="meta_description" class="form-label">{{ __('Meta Description') }}</label>
                <textarea name="meta_description" id="meta_description" rows="2"
                    class="form-control @error('meta_description') is-invalid @enderror"
                    placeholder="{{ __('Defaults to short description if empty') }}">{{ isset($blog) ? $blog->meta_description : old('meta_description') }}</textarea>
                @error('meta_description')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="col-md-6">
                <label for="published_at" class="form-label">{{ __('Publish Date') }}</label>
                <input type="datetime-local" name="published_at" id="published_at"
                    class="form-control @error('published_at') is-invalid @enderror"
                    value="{{ isset($blog) && $blog->published_at ? $blog->published_at->format('Y-m-d\TH:i') : old('published_at') }}" />
                <div class="form-text">{{ __('Leave empty to auto-set on publish') }}</div>
                @error('published_at')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="col-md-6 d-flex align-items-center">
                <div class="form-check form-switch mt-3">
                    <input class="form-check-input" type="checkbox" name="is_published"
                        id="is_published" value="1"
                        {{ (isset($blog) && $blog->is_published) || old('is_published') ? 'checked' : '' }} />
                    <label class="form-check-label" for="is_published">
                        {{ __('Published') }}
                        <small class="text-muted ms-1">{{ __('(visible on website)') }}</small>
                    </label>
                </div>
            </div>

        </div>
    </div>
</div>

{{-- ================================================================
     Replace the entire <script> block at the bottom of
     resources/views/blogs/include/form.blade.php with this
     ================================================================ --}}
{{-- ── TinyMCE CDN ─────────────────────────────────────────────── --}}

<link href="https://cdnjs.cloudflare.com/ajax/libs/quill/1.3.7/quill.snow.min.css" rel="stylesheet">
<script src="https://cdn.tiny.cloud/1/mz3bz9i3ivb0r48r12nocp558z9b0dmhcc389c0yd64yw7j9/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
 
<script>
(function () {
    'use strict';
 
    tinymce.init({
        selector: '#detail',
        height: 500,
        menubar: true,
        branding: false,
        promotion: false,
        plugins: [
            'advlist', 'autolink', 'lists', 'link', 'image', 'charmap',
            'preview', 'anchor', 'searchreplace', 'visualblocks', 'code',
            'fullscreen', 'insertdatetime', 'media', 'table', 'help',
            'wordcount', 'emoticons', 'codesample'
        ],
        toolbar:
            'undo redo | styles | ' +
            'bold italic underline strikethrough | ' +
            'forecolor backcolor | ' +
            'alignleft aligncenter alignright alignjustify | ' +
            'bullist numlist outdent indent | ' +
            'link image media table | ' +
            'blockquote codesample | ' +
            'removeformat code fullscreen | help',
 
        // ── Server-side image upload ──────────────────────────────
        // Images are uploaded to storage/blogs/content/ and stored as URLs
        images_upload_url: '{{ route("blogs.upload-image") }}',
        images_upload_handler: function (blobInfo, progress) {
            return new Promise(function (resolve, reject) {
                var formData = new FormData();
                formData.append('file', blobInfo.blob(), blobInfo.filename());
                formData.append('_token', '{{ csrf_token() }}');
 
                var xhr = new XMLHttpRequest();
                xhr.open('POST', '{{ route("blogs.upload-image") }}');
 
                xhr.upload.onprogress = function (e) {
                    progress(e.loaded / e.total * 100);
                };
 
                xhr.onload = function () {
                    if (xhr.status !== 200) {
                        reject('HTTP Error: ' + xhr.status);
                        return;
                    }
                    var json = JSON.parse(xhr.responseText);
                    if (!json || typeof json.location !== 'string') {
                        reject('Invalid JSON: ' + xhr.responseText);
                        return;
                    }
                    resolve(json.location); // TinyMCE inserts this URL as <img src="...">
                };
 
                xhr.onerror = function () { reject('Image upload failed'); };
                xhr.send(formData);
            });
        },
 
        // Image resizing
        object_resizing: true,
        resize_img_proportional: true,
 
        // Table
        table_responsive_width: true,
 
        content_style:
            'body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; font-size: 14px; line-height: 1.7; color: #2d3748; padding: 12px; }' +
            'img { max-width: 100%; height: auto; }' +
            'table { width: 100%; border-collapse: collapse; }' +
            'td, th { border: 1px solid #e2e8f0; padding: 8px 12px; }',
 
        setup: function (editor) {
            editor.on('change input keyup', function () {
                editor.save();
            });
        },
    });
 
    // Force sync on submit
    document.querySelectorAll('button[type="submit"], input[type="submit"]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            tinymce.triggerSave();
        });
    });
 
    // ── Tags Repeater ─────────────────────────────────────────────
    var tagIdx = {{ count($tagItems) }};
 
    document.addEventListener('click', function (e) {
        if (e.target.closest('.btn-remove-row')) {
            e.target.closest('.repeater-tag-row')?.remove();
        }
    });
 
    var addTagBtn = document.getElementById('btn-add-tag');
    if (addTagBtn) {
        addTagBtn.addEventListener('click', function () {
            var empty = document.getElementById('tags-empty');
            if (empty) empty.remove();
            var i   = tagIdx++;
            var row = document.createElement('div');
            row.className = 'repeater-tag-row d-flex gap-2 mb-2';
            row.innerHTML =
                '<input type="text" name="tags[' + i + ']" class="form-control form-control-sm" placeholder="e.g. Language Learning" />' +
                '<button type="button" class="btn btn-sm btn-outline-danger btn-remove-row"><i class="bi bi-trash"></i></button>';
            document.getElementById('tags-container').appendChild(row);
            row.querySelector('input').focus();
        });
    }
 
})();
</script>