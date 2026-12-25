@php
    $p = $universalPage ?? null;
    $bItems = ($p && !empty($p->bullets_items)) ? $p->bullets_items : (old('bullets_items') ?: []);
    $c1Items = ($p && !empty($p->cards1_items)) ? $p->cards1_items : (old('cards1_items') ?: []);
    $prItems = ($p && !empty($p->process_items)) ? $p->process_items : (old('process_items') ?: []);
    $c2Items = ($p && !empty($p->cards2_items)) ? $p->cards2_items : (old('cards2_items') ?: []);
    $fqItems = ($p && !empty($p->faq_items)) ? $p->faq_items : (old('faq_items') ?: []);
    $qfItems = ($p && !empty($p->quick_facts_items)) ? $p->quick_facts_items : (old('quick_facts_items') ?: []);
    $lbItems = ($p && !empty($p->link_boxes_items)) ? $p->link_boxes_items : (old('link_boxes_items') ?: []);
@endphp

<div class="row g-3 mb-4">
    <div class="col-12">
        <h6 class="text-uppercase text-muted small fw-bold border-bottom pb-2">1. Basic Information</h6>
    </div>
    <div class="col-md-6">
        <label class="form-label">Page Title <span class="text-danger">*</span></label>
        <input type="text" name="page_title" class="form-control @error('page_title') is-invalid @enderror"
            value="{{ $p?->page_title ?? old('page_title') }}" placeholder="e.g. IELTS Preparation Program" required>
        @error('page_title')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>
    <div class="col-md-3">
        <label class="form-label">URL Keyword
            <span class="text-muted small fw-normal ms-1" data-bs-toggle="tooltip"
                title="Optional prefix segment. Leave blank for /page/slug. Set 'programs' to get /programs/slug.">
                <i class="bi bi-info-circle"></i>
            </span>
        </label>
        <div class="input-group">
            <span class="input-group-text text-muted small">site.com/</span>
            <input type="text" name="url_keyword" id="url_keyword_input"
                class="form-control @error('url_keyword') is-invalid @enderror"
                value="{{ $p?->url_keyword ?? old('url_keyword') }}"
                placeholder="e.g. programs" pattern="[a-zA-Z0-9\-_]+"
                oninput="updateUrlPreview()">
            @error('url_keyword')<span class="invalid-feedback">{{ $message }}</span>@enderror
        </div>
        <div class="mt-1">
            <code class="small text-muted" id="url_preview">
                @if($p?->url_keyword)
                    /{{ $p->url_keyword }}/{{ $p->slug }}
                @else
                    /page/{{ $p?->slug ?? 'slug' }}
                @endif
            </code>
        </div>
    </div>
    <div class="col-md-3">
        <label class="form-label">Page Type <span class="text-danger">*</span></label>
        <select name="page_type" class="form-select @error('page_type') is-invalid @enderror" required>
            @foreach(['program', 'pathway', 'landing', 'unit', 'service'] as $pt)
                <option value="{{ $pt }}" {{ ($p?->page_type ?? old('page_type', 'landing')) === $pt ? 'selected' : '' }}>
                    {{ ucfirst($pt) }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3 d-flex align-items-center pt-3">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="status" id="status" value="1" {{ ($p ? $p->status : old('status', true)) ? 'checked' : '' }}>
            <label class="form-check-label" for="status">Published</label>
        </div>
    </div>
    <div class="col-md-6">
        <label class="form-label">SEO Title</label>
        <input type="text" name="seo_title" class="form-control" value="{{ $p?->seo_title ?? old('seo_title') }}"
            placeholder="Defaults to page title">
    </div>
    <div class="col-md-6">
        <label class="form-label">Featured Image</label>
        @if($p?->featured_image)
            <div class="mb-1"><img src="{{ $p->featured_image_url }}"
                    style="height:50px;object-fit:cover;border-radius:6px;"></div>
        @endif
        <input type="file" name="featured_image" class="form-control" accept="image/*">
    </div>
    <div class="col-12">
        <label class="form-label">SEO Description</label>
        <textarea name="seo_description" class="form-control" rows="2"
            placeholder="Short SEO description (max 160 chars)">{{ $p?->seo_description ?? old('seo_description') }}</textarea>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-semibold">2. Hero Section</span>
        <div class="d-flex align-items-center gap-3">
            <input type="color" name="hero_bg_color" value="{{ $p?->hero_bg_color ?: '#ffffff' }}" class="form-control-color border-0 rounded p-0" style="width:28px;height:26px;cursor:pointer;" title="Section background color">
            <div class="form-check form-switch mb-0">
                <input class="form-check-input" type="checkbox" name="hero_enabled" value="1" {{ $p?->hero_enabled ? 'checked' : '' }}>
                <label class="form-check-label">Enable</label>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4"><label class="form-label">Eyebrow</label><input type="text" name="hero_eyebrow"
                    class="form-control" value="{{ $p?->hero_eyebrow ?? old('hero_eyebrow') }}"
                    placeholder="e.g. IELTS Prep"></div>
            <div class="col-md-4"><label class="form-label">Title</label><input type="text" name="hero_title"
                    class="form-control" value="{{ $p?->hero_title ?? old('hero_title') }}"
                    placeholder="Main hero heading"></div>
            <div class="col-md-4"><label class="form-label">Subtitle</label><input type="text" name="hero_subtitle"
                    class="form-control" value="{{ $p?->hero_subtitle ?? old('hero_subtitle') }}"
                    placeholder="Sub heading"></div>
            <div class="col-12"><label class="form-label">Description</label><textarea name="hero_description"
                    class="form-control" rows="3">{{ $p?->hero_description ?? old('hero_description') }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">Hero Image</label>
                @if($p?->hero_image)
                    <div class="mb-1"><img src="{{ $p->hero_image_url }}"
                style="height:50px;object-fit:cover;border-radius:6px;"></div>@endif
                <input type="file" name="hero_image" class="form-control" accept="image/*">
            </div>
            <div class="col-md-3"><label class="form-label">Primary CTA Text</label><input type="text"
                    name="hero_primary_cta_text" class="form-control"
                    value="{{ $p?->hero_primary_cta_text ?? old('hero_primary_cta_text') }}"
                    placeholder="e.g. Apply Now"></div>
            <div class="col-md-3"><label class="form-label">Primary CTA Link</label><input type="text"
                    name="hero_primary_cta_link" class="form-control"
                    value="{{ $p?->hero_primary_cta_link ?? old('hero_primary_cta_link') }}" placeholder="/admission">
            </div>
            <div class="col-md-3"><label class="form-label">Secondary CTA Text</label><input type="text"
                    name="hero_secondary_cta_text" class="form-control"
                    value="{{ $p?->hero_secondary_cta_text ?? old('hero_secondary_cta_text') }}"
                    placeholder="e.g. Learn More"></div>
            <div class="col-md-3"><label class="form-label">Secondary CTA Link</label><input type="text"
                    name="hero_secondary_cta_link" class="form-control"
                    value="{{ $p?->hero_secondary_cta_link ?? old('hero_secondary_cta_link') }}" placeholder="/about">
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-semibold">3. Bullets Section</span>
        <div class="d-flex align-items-center gap-3">
            <input type="color" name="bullets_bg_color" value="{{ $p?->bullets_bg_color ?: '#ffffff' }}" class="form-control-color border-0 rounded p-0" style="width:28px;height:26px;cursor:pointer;" title="Section background color">
            <div class="form-check form-switch mb-0">
                <input class="form-check-input" type="checkbox" name="bullets_enabled" value="1" {{ $p?->bullets_enabled ? 'checked' : '' }}>
                <label class="form-check-label">Enable</label>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="row g-3 mb-3">
            <div class="col-md-6"><label class="form-label">Title</label><input type="text" name="bullets_title"
                    class="form-control" value="{{ $p?->bullets_title ?? old('bullets_title') }}"
                    placeholder="Section title"></div>
            <div class="col-md-6">
                <label class="form-label">Image</label>
                @if($p?->bullets_image)
                    <div class="mb-1"><img src="{{ $p->bullets_image_url }}"
                style="height:50px;object-fit:cover;border-radius:6px;"></div>@endif
                <input type="file" name="bullets_image" class="form-control" accept="image/*">
            </div>
            <div class="col-12"><label class="form-label">Intro</label><textarea name="bullets_intro"
                    class="form-control" rows="2">{{ $p?->bullets_intro ?? old('bullets_intro') }}</textarea></div>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-2">
            <label class="form-label fw-semibold mb-0">Bullet Items</label>
            <button type="button" class="btn btn-sm btn-outline-primary"
                onclick="addRow('bullets-container','bullets_items',bulletRowHtml)"><i
                    class="bi bi-plus-lg me-1"></i>Add</button>
        </div>
        <div id="bullets-container">
            @forelse($bItems as $bi => $b)
                <div class="repeater-row border rounded p-2 mb-2">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-2"><input type="text" name="bullets_items[{{ $bi }}][icon]"
                                class="form-control form-control-sm" value="{{ $b['icon'] ?? '' }}" placeholder="bi-check">
                        </div>
                        <div class="col-md-9"><input type="text" name="bullets_items[{{ $bi }}][text]"
                                class="form-control form-control-sm" value="{{ $b['text'] ?? '' }}"
                                placeholder="Bullet text"></div>
                        <div class="col-md-1"><button type="button"
                                class="btn btn-sm btn-outline-danger btn-remove-row w-100"><i
                                    class="bi bi-trash"></i></button></div>
                    </div>
                </div>
            @empty<p class="text-muted small" id="bullets-empty">No items.</p>@endforelse
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-semibold">4. Editor Block 1 (Overview)</span>
        <div class="d-flex align-items-center gap-3">
            <input type="color" name="editor1_bg_color" value="{{ $p?->editor1_bg_color ?: '#ffffff' }}" class="form-control-color border-0 rounded p-0" style="width:28px;height:26px;cursor:pointer;" title="Section background color">
            <div class="form-check form-switch mb-0">
                <input class="form-check-input" type="checkbox" name="editor1_enabled" value="1" {{ $p?->editor1_enabled ? 'checked' : '' }}>
                <label class="form-check-label">Enable</label>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="mb-3"><label class="form-label">Title</label><input type="text" name="editor1_title"
                class="form-control" value="{{ $p?->editor1_title ?? old('editor1_title') }}"
                placeholder="Section title"></div>
        <label class="form-label">Content</label>
        <textarea name="editor1_content" id="editor1_content" class="form-control"
            rows="5">{{ $p?->editor1_content ?? old('editor1_content') }}</textarea>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-semibold">5. Cards Block 1 (Why Choose / Value)</span>
        <div class="d-flex align-items-center gap-3">
            <input type="color" name="cards1_bg_color" value="{{ $p?->cards1_bg_color ?: '#ffffff' }}" class="form-control-color border-0 rounded p-0" style="width:28px;height:26px;cursor:pointer;" title="Section background color">
            <div class="form-check form-switch mb-0">
                <input class="form-check-input" type="checkbox" name="cards1_enabled" value="1" {{ $p?->cards1_enabled ? 'checked' : '' }}>
                <label class="form-check-label">Enable</label>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="row g-3 mb-3">
            <div class="col-md-6"><label class="form-label">Title</label><input type="text" name="cards1_title"
                    class="form-control" value="{{ $p?->cards1_title ?? old('cards1_title') }}"
                    placeholder="Section title"></div>
            <div class="col-12"><label class="form-label">Intro</label><textarea name="cards1_intro"
                    class="form-control" rows="2">{{ $p?->cards1_intro ?? old('cards1_intro') }}</textarea></div>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-2">
            <label class="form-label fw-semibold mb-0">Cards</label>
            <button type="button" class="btn btn-sm btn-outline-primary"
                onclick="addRow('cards1-container','cards1_items',cards1RowHtml)"><i class="bi bi-plus-lg me-1"></i>Add
                Card</button>
        </div>
        <div id="cards1-container">
            @forelse($c1Items as $ci => $c)
                <div class="repeater-row border rounded p-3 mb-2">
                    <div class="row g-2">
                        <div class="col-md-2"><label class="form-label small">Icon</label><input type="text"
                                name="cards1_items[{{ $ci }}][icon]" class="form-control form-control-sm"
                                value="{{ $c['icon'] ?? '' }}" placeholder="bi-star"></div>
                        <div class="col-md-4"><label class="form-label small">Title</label><input type="text"
                                name="cards1_items[{{ $ci }}][title]" class="form-control form-control-sm"
                                value="{{ $c['title'] ?? '' }}" placeholder="Card title"></div>
                        <div class="col-md-3"><label class="form-label small">Link Text</label><input type="text"
                                name="cards1_items[{{ $ci }}][link_text]" class="form-control form-control-sm"
                                value="{{ $c['link_text'] ?? '' }}" placeholder="Learn More"></div>
                        <div class="col-md-2"><label class="form-label small">Link URL</label><input type="text"
                                name="cards1_items[{{ $ci }}][link_url]" class="form-control form-control-sm"
                                value="{{ $c['link_url'] ?? '' }}" placeholder="/page"></div>
                        <div class="col-md-1 d-flex align-items-end"><button type="button"
                                class="btn btn-sm btn-outline-danger btn-remove-row w-100"><i
                                    class="bi bi-trash"></i></button></div>
                        <div class="col-12"><label class="form-label small">Description</label><textarea
                                name="cards1_items[{{ $ci }}][description]" class="form-control form-control-sm"
                                rows="2">{{ $c['description'] ?? '' }}</textarea></div>
                    </div>
                </div>
            @empty<p class="text-muted small" id="cards1-empty">No cards added.</p>@endforelse
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-semibold">6. Process Section</span>
        <div class="d-flex align-items-center gap-3">
            <input type="color" name="process_bg_color" value="{{ $p?->process_bg_color ?: '#ffffff' }}" class="form-control-color border-0 rounded p-0" style="width:28px;height:26px;cursor:pointer;" title="Section background color">
            <div class="form-check form-switch mb-0">
                <input class="form-check-input" type="checkbox" name="process_enabled" value="1" {{ $p?->process_enabled ? 'checked' : '' }}>
                <label class="form-check-label">Enable</label>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="row g-3 mb-3">
            <div class="col-md-6"><label class="form-label">Title</label><input type="text" name="process_title"
                    class="form-control" value="{{ $p?->process_title ?? old('process_title') }}"
                    placeholder="Section title"></div>
            <div class="col-12"><label class="form-label">Intro</label><textarea name="process_intro"
                    class="form-control" rows="2">{{ $p?->process_intro ?? old('process_intro') }}</textarea></div>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-2">
            <label class="form-label fw-semibold mb-0">Steps</label>
            <button type="button" class="btn btn-sm btn-outline-primary"
                onclick="addRow('process-container','process_items',processRowHtml)"><i
                    class="bi bi-plus-lg me-1"></i>Add Step</button>
        </div>
        <div id="process-container">
            @forelse($prItems as $pi => $pr)
                <div class="repeater-row border rounded p-2 mb-2">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-1"><input type="text" name="process_items[{{ $pi }}][step_number]"
                                class="form-control form-control-sm" value="{{ $pr['step_number'] ?? ($pi + 1) }}"
                                placeholder="#"></div>
                        <div class="col-md-3"><input type="text" name="process_items[{{ $pi }}][step_title]"
                                class="form-control form-control-sm" value="{{ $pr['step_title'] ?? '' }}"
                                placeholder="Step title"></div>
                        <div class="col-md-7"><input type="text" name="process_items[{{ $pi }}][step_description]"
                                class="form-control form-control-sm" value="{{ $pr['step_description'] ?? '' }}"
                                placeholder="Step description"></div>
                        <div class="col-md-1"><button type="button"
                                class="btn btn-sm btn-outline-danger btn-remove-row w-100"><i
                                    class="bi bi-trash"></i></button></div>
                    </div>
                </div>
            @empty<p class="text-muted small" id="process-empty">No steps added.</p>@endforelse
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-semibold">7. Cards Block 2 (Offerings / Outcomes)</span>
        <div class="d-flex align-items-center gap-3">
            <input type="color" name="cards2_bg_color" value="{{ $p?->cards2_bg_color ?: '#ffffff' }}" class="form-control-color border-0 rounded p-0" style="width:28px;height:26px;cursor:pointer;" title="Section background color">
            <div class="form-check form-switch mb-0">
                <input class="form-check-input" type="checkbox" name="cards2_enabled" value="1" {{ $p?->cards2_enabled ? 'checked' : '' }}>
                <label class="form-check-label">Enable</label>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="row g-3 mb-3">
            <div class="col-md-6"><label class="form-label">Title</label><input type="text" name="cards2_title"
                    class="form-control" value="{{ $p?->cards2_title ?? old('cards2_title') }}"
                    placeholder="Section title"></div>
            <div class="col-12"><label class="form-label">Intro</label><textarea name="cards2_intro"
                    class="form-control" rows="2">{{ $p?->cards2_intro ?? old('cards2_intro') }}</textarea></div>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-2">
            <label class="form-label fw-semibold mb-0">Cards</label>
            <button type="button" class="btn btn-sm btn-outline-primary"
                onclick="addRow('cards2-container','cards2_items',cards2RowHtml)"><i class="bi bi-plus-lg me-1"></i>Add
                Card</button>
        </div>
        <div id="cards2-container">
            @forelse($c2Items as $c2i => $c2)
                <div class="repeater-row border rounded p-3 mb-2">
                    <div class="row g-2">
                        <div class="col-md-4"><label class="form-label small">Title</label><input type="text"
                                name="cards2_items[{{ $c2i }}][title]" class="form-control form-control-sm"
                                value="{{ $c2['title'] ?? '' }}" placeholder="Card title"></div>
                        <div class="col-md-2"><label class="form-label small">Label Badge</label><input type="text"
                                name="cards2_items[{{ $c2i }}][label]" class="form-control form-control-sm"
                                value="{{ $c2['label'] ?? '' }}" placeholder="Beginner"></div>
                        <div class="col-md-2"><label class="form-label small">Link Text</label><input type="text"
                                name="cards2_items[{{ $c2i }}][link_text]" class="form-control form-control-sm"
                                value="{{ $c2['link_text'] ?? '' }}" placeholder="Learn More"></div>
                        <div class="col-md-3"><label class="form-label small">Link URL</label><input type="text"
                                name="cards2_items[{{ $c2i }}][link_url]" class="form-control form-control-sm"
                                value="{{ $c2['link_url'] ?? '' }}" placeholder="/page"></div>
                        <div class="col-md-1 d-flex align-items-end"><button type="button"
                                class="btn btn-sm btn-outline-danger btn-remove-row w-100"><i
                                    class="bi bi-trash"></i></button></div>
                        <div class="col-md-8"><label class="form-label small">Description</label><textarea
                                name="cards2_items[{{ $c2i }}][description]" class="form-control form-control-sm"
                                rows="2">{{ $c2['description'] ?? '' }}</textarea></div>
                        <div class="col-md-4">
                            <label class="form-label small">Image</label>
                            @if(!empty($c2['image']))
                                <div class="mb-1"><img src="{{ asset('storage/' . $c2['image']) }}"
                                        style="height:40px;object-fit:cover;border-radius:4px;"></div><input type="hidden"
                            name="cards2_items[{{ $c2i }}][image]" value="{{ $c2['image'] }}">@endif
                            <input type="file" name="cards2_items[{{ $c2i }}][image_file]"
                                class="form-control form-control-sm" accept="image/*">
                        </div>
                    </div>
                </div>
            @empty<p class="text-muted small" id="cards2-empty">No cards added.</p>@endforelse
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-semibold">8. Editor Block 2 (Detailed Content)</span>
        <div class="d-flex align-items-center gap-3">
            <input type="color" name="editor2_bg_color" value="{{ $p?->editor2_bg_color ?: '#ffffff' }}" class="form-control-color border-0 rounded p-0" style="width:28px;height:26px;cursor:pointer;" title="Section background color">
            <div class="form-check form-switch mb-0">
                <input class="form-check-input" type="checkbox" name="editor2_enabled" value="1" {{ $p?->editor2_enabled ? 'checked' : '' }}>
                <label class="form-check-label">Enable</label>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="mb-3"><label class="form-label">Title</label><input type="text" name="editor2_title"
                class="form-control" value="{{ $p?->editor2_title ?? old('editor2_title') }}"
                placeholder="Section title"></div>
        <label class="form-label">Content</label>
        <textarea name="editor2_content" id="editor2_content" class="form-control"
            rows="5">{{ $p?->editor2_content ?? old('editor2_content') }}</textarea>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-semibold">9. CTA Block 1 (Mid-page)</span>
        <div class="d-flex align-items-center gap-3">
            <input type="color" name="cta1_bg_color" value="{{ $p?->cta1_bg_color ?: '#ffffff' }}" class="form-control-color border-0 rounded p-0" style="width:28px;height:26px;cursor:pointer;" title="Section background color">
            <div class="form-check form-switch mb-0">
                <input class="form-check-input" type="checkbox" name="cta1_enabled" value="1" {{ $p?->cta1_enabled ? 'checked' : '' }}>
                <label class="form-check-label">Enable</label>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Title</label><input type="text" name="cta1_title"
                    class="form-control" value="{{ $p?->cta1_title ?? old('cta1_title') }}"></div>
            <div class="col-12"><label class="form-label">Description</label><textarea name="cta1_description"
                    class="form-control" rows="2">{{ $p?->cta1_description ?? old('cta1_description') }}</textarea>
            </div>
            <div class="col-md-3"><label class="form-label">Primary Text</label><input type="text"
                    name="cta1_primary_text" class="form-control"
                    value="{{ $p?->cta1_primary_text ?? old('cta1_primary_text') }}" placeholder="Apply Now"></div>
            <div class="col-md-3"><label class="form-label">Primary Link</label><input type="text"
                    name="cta1_primary_link" class="form-control"
                    value="{{ $p?->cta1_primary_link ?? old('cta1_primary_link') }}" placeholder="/admission"></div>
            <div class="col-md-3"><label class="form-label">Secondary Text</label><input type="text"
                    name="cta1_secondary_text" class="form-control"
                    value="{{ $p?->cta1_secondary_text ?? old('cta1_secondary_text') }}" placeholder="Contact Us"></div>
            <div class="col-md-3"><label class="form-label">Secondary Link</label><input type="text"
                    name="cta1_secondary_link" class="form-control"
                    value="{{ $p?->cta1_secondary_link ?? old('cta1_secondary_link') }}" placeholder="/contact"></div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-semibold">10. FAQ Section</span>
        <div class="d-flex align-items-center gap-3">
            <input type="color" name="faq_bg_color" value="{{ $p?->faq_bg_color ?: '#ffffff' }}" class="form-control-color border-0 rounded p-0" style="width:28px;height:26px;cursor:pointer;" title="Section background color">
            <div class="form-check form-switch mb-0">
                <input class="form-check-input" type="checkbox" name="faq_enabled" value="1" {{ $p?->faq_enabled ? 'checked' : '' }}>
                <label class="form-check-label">Enable</label>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="row g-3 mb-3">
            <div class="col-md-6"><label class="form-label">Title</label><input type="text" name="faq_title"
                    class="form-control" value="{{ $p?->faq_title ?? old('faq_title') }}"
                    placeholder="Frequently Asked Questions"></div>
            <div class="col-12"><label class="form-label">Intro</label><textarea name="faq_intro" class="form-control"
                    rows="2">{{ $p?->faq_intro ?? old('faq_intro') }}</textarea></div>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-2">
            <label class="form-label fw-semibold mb-0">FAQ Items</label>
            <button type="button" class="btn btn-sm btn-outline-primary"
                onclick="addRow('faq-container','faq_items',faqRowHtml)"><i class="bi bi-plus-lg me-1"></i>Add
                FAQ</button>
        </div>
        <div id="faq-container">
            @forelse($fqItems as $fi => $fq)
                <div class="repeater-row border rounded p-3 mb-2">
                    <div class="row g-2">
                        <div class="col-md-5"><input type="text" name="faq_items[{{ $fi }}][question]"
                                class="form-control form-control-sm" value="{{ $fq['question'] ?? '' }}"
                                placeholder="Question"></div>
                        <div class="col-md-6"><input type="text" name="faq_items[{{ $fi }}][answer]"
                                class="form-control form-control-sm" value="{{ $fq['answer'] ?? '' }}" placeholder="Answer">
                        </div>
                        <div class="col-md-1"><button type="button"
                                class="btn btn-sm btn-outline-danger btn-remove-row w-100"><i
                                    class="bi bi-trash"></i></button></div>
                    </div>
                </div>
            @empty<p class="text-muted small" id="faq-empty">No FAQs.</p>@endforelse
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-semibold">11. CTA Block 2 (Final CTA)</span>
        <div class="d-flex align-items-center gap-3">
            <input type="color" name="cta2_bg_color" value="{{ $p?->cta2_bg_color ?: '#ffffff' }}" class="form-control-color border-0 rounded p-0" style="width:28px;height:26px;cursor:pointer;" title="Section background color">
            <div class="form-check form-switch mb-0">
                <input class="form-check-input" type="checkbox" name="cta2_enabled" value="1" {{ $p?->cta2_enabled ? 'checked' : '' }}>
                <label class="form-check-label">Enable</label>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Title</label><input type="text" name="cta2_title"
                    class="form-control" value="{{ $p?->cta2_title ?? old('cta2_title') }}"></div>
            <div class="col-12"><label class="form-label">Description</label><textarea name="cta2_description"
                    class="form-control" rows="2">{{ $p?->cta2_description ?? old('cta2_description') }}</textarea>
            </div>
            <div class="col-md-3"><label class="form-label">Primary Text</label><input type="text"
                    name="cta2_primary_text" class="form-control"
                    value="{{ $p?->cta2_primary_text ?? old('cta2_primary_text') }}" placeholder="Get Started"></div>
            <div class="col-md-3"><label class="form-label">Primary Link</label><input type="text"
                    name="cta2_primary_link" class="form-control"
                    value="{{ $p?->cta2_primary_link ?? old('cta2_primary_link') }}" placeholder="/admission"></div>
            <div class="col-md-3"><label class="form-label">Secondary Text</label><input type="text"
                    name="cta2_secondary_text" class="form-control"
                    value="{{ $p?->cta2_secondary_text ?? old('cta2_secondary_text') }}" placeholder="Contact Us"></div>
            <div class="col-md-3"><label class="form-label">Secondary Link</label><input type="text"
                    name="cta2_secondary_link" class="form-control"
                    value="{{ $p?->cta2_secondary_link ?? old('cta2_secondary_link') }}" placeholder="/contact"></div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-semibold">12. Quick Facts Section</span>
        <div class="d-flex align-items-center gap-3">
            <input type="color" name="quick_facts_bg_color" value="{{ $p?->quick_facts_bg_color ?: '#ffffff' }}" class="form-control-color border-0 rounded p-0" style="width:28px;height:26px;cursor:pointer;" title="Section background color">
            <div class="form-check form-switch mb-0">
                <input class="form-check-input" type="checkbox" name="quick_facts_enabled" value="1" {{ $p?->quick_facts_enabled ? 'checked' : '' }}>
                <label class="form-check-label">Enable</label>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="row g-3 mb-3">
            <div class="col-md-6"><label class="form-label">Section Title</label><input type="text" name="quick_facts_title"
                    class="form-control" value="{{ $p?->quick_facts_title ?? old('quick_facts_title') }}"
                    placeholder="e.g. Quick Facts"></div>
            <div class="col-12"><label class="form-label">Section Description</label><textarea name="quick_facts_description"
                    class="form-control" rows="2"
                    placeholder="Brief intro text for the Quick Facts section">{{ $p?->quick_facts_description ?? old('quick_facts_description') }}</textarea></div>
            <div class="col-md-3"><label class="form-label">Button 1 Text</label><input type="text"
                    name="quick_facts_btn1_text" class="form-control"
                    value="{{ $p?->quick_facts_btn1_text ?? old('quick_facts_btn1_text') }}" placeholder="e.g. Apply Now"></div>
            <div class="col-md-3"><label class="form-label">Button 1 Link</label><input type="text"
                    name="quick_facts_btn1_link" class="form-control"
                    value="{{ $p?->quick_facts_btn1_link ?? old('quick_facts_btn1_link') }}" placeholder="/admission"></div>
            <div class="col-md-3"><label class="form-label">Button 2 Text</label><input type="text"
                    name="quick_facts_btn2_text" class="form-control"
                    value="{{ $p?->quick_facts_btn2_text ?? old('quick_facts_btn2_text') }}" placeholder="e.g. Brochure"></div>
            <div class="col-md-3"><label class="form-label">Button 2 Link</label><input type="text"
                    name="quick_facts_btn2_link" class="form-control"
                    value="{{ $p?->quick_facts_btn2_link ?? old('quick_facts_btn2_link') }}" placeholder="/brochure"></div>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-2">
            <label class="form-label fw-semibold mb-0">Fact Items</label>
            <button type="button" class="btn btn-sm btn-outline-primary"
                onclick="addRow('quick-facts-container','quick_facts_items',quickFactsRowHtml)"><i
                    class="bi bi-plus-lg me-1"></i>Add Fact</button>
        </div>
        <div id="quick-facts-container">
            @forelse($qfItems as $qfi => $qf)
                <div class="repeater-row border rounded p-2 mb-2">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-5"><input type="text"
                                name="quick_facts_items[{{ $qfi }}][fact_title]" class="form-control form-control-sm"
                                value="{{ $qf['fact_title'] ?? '' }}" placeholder="Fact Title (e.g. Degree Level)"></div>
                        <div class="col-md-6"><input type="text"
                                name="quick_facts_items[{{ $qfi }}][fact_description]" class="form-control form-control-sm"
                                value="{{ $qf['fact_description'] ?? '' }}" placeholder="Fact Value (e.g. Bachelors (16 years))"></div>
                        <div class="col-md-1"><button type="button"
                                class="btn btn-sm btn-outline-danger btn-remove-row w-100"><i class="bi bi-trash"></i></button></div>
                    </div>
                </div>
            @empty<p class="text-muted small" id="quick-facts-empty">No facts added.</p>@endforelse
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-semibold">13. Link Boxes Section</span>
        <div class="d-flex align-items-center gap-3">
            <input type="color" name="link_boxes_bg_color" value="{{ $p?->link_boxes_bg_color ?: '#ffffff' }}" class="form-control-color border-0 rounded p-0" style="width:28px;height:26px;cursor:pointer;" title="Section background color">
            <div class="form-check form-switch mb-0">
                <input class="form-check-input" type="checkbox" name="link_boxes_enabled" value="1" {{ $p?->link_boxes_enabled ? 'checked' : '' }}>
                <label class="form-check-label">Enable</label>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="row g-3 mb-3">
            <div class="col-md-6"><label class="form-label">Section Title</label><input type="text" name="link_boxes_title"
                    class="form-control" value="{{ $p?->link_boxes_title ?? old('link_boxes_title') }}"
                    placeholder="e.g. Official Sources & Links"></div>
            <div class="col-12"><label class="form-label">Section Description</label><textarea name="link_boxes_description"
                    class="form-control" rows="2"
                    placeholder="Brief intro for this section">{{ $p?->link_boxes_description ?? old('link_boxes_description') }}</textarea></div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <label class="form-label fw-semibold mb-0">Link Boxes</label>
            <button type="button" class="btn btn-sm btn-outline-primary" onclick="addLinkBoxRow()">
                <i class="bi bi-plus-lg me-1"></i>Add Box
            </button>
        </div>

        <div id="link-boxes-container">
            @forelse($lbItems as $bi => $box)
                <div class="repeater-row border rounded p-3 mb-3 bg-light" data-box-index="{{ $bi }}">
                    <div class="row g-2 mb-2 align-items-center">
                        <div class="col-md-11">
                            <input type="text" name="link_boxes_items[{{ $bi }}][box_title]"
                                class="form-control form-control-sm fw-semibold"
                                value="{{ $box['box_title'] ?? '' }}" placeholder="Box Title (e.g. Immigration & Visas)">
                        </div>
                        <div class="col-md-1">
                            <button type="button" class="btn btn-sm btn-outline-danger btn-remove-row w-100">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                    <div class="ps-2">
                        <label class="form-label small fw-semibold text-muted mb-1">Links</label>
                        <div id="links-for-box-{{ $bi }}" class="links-container mb-2">
                            @foreach($box['links'] ?? [] as $li => $link)
                                <div class="repeater-row">
                                    <div class="row g-2 align-items-center mb-1">
                                        <div class="col-md-5">
                                            <input type="text" name="link_boxes_items[{{ $bi }}][links][{{ $li }}][link_text]"
                                                class="form-control form-control-sm" value="{{ $link['link_text'] ?? '' }}"
                                                placeholder="Link Text">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" name="link_boxes_items[{{ $bi }}][links][{{ $li }}][link_url]"
                                                class="form-control form-control-sm" value="{{ $link['link_url'] ?? '' }}"
                                                placeholder="https://">
                                        </div>
                                        <div class="col-md-1">
                                            <button type="button" class="btn btn-sm btn-outline-danger btn-remove-row w-100">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-secondary"
                            onclick="addLinkToBox({{ $bi }})">
                            <i class="bi bi-plus me-1"></i>Add Link
                        </button>
                    </div>
                </div>
            @empty
                <p class="text-muted small" id="link-boxes-empty">No boxes added.</p>
            @endforelse
        </div>
    </div>
</div>

<script src="https://cdn.tiny.cloud/1/mz3bz9i3ivb0r48r12nocp558z9b0dmhcc389c0yd64yw7j9/tinymce/6/tinymce.min.js"
    referrerpolicy="origin"></script>
<script>
    tinymce.init({
        selector: '#editor1_content, #editor2_content',
        height: 300,
        menubar: true,
        branding: false,
        promotion: false,
        plugins: [
            'advlist', 'autolink', 'lists', 'link', 'image', 'charmap',
            'preview', 'searchreplace', 'visualblocks', 'code',
            'fullscreen', 'insertdatetime', 'media', 'table', 'help', 'wordcount'
        ],
        toolbar:
            'undo redo | styles | bold italic underline | forecolor backcolor | ' +
            'alignleft aligncenter alignright | bullist numlist | ' +
            'link image media table | removeformat code fullscreen | help',

        relative_urls: false,
        remove_script_host: false,
        document_base_url: '{{ url("/") }}/',

        images_upload_url: '{{ route("universal-pages.upload-image") }}',
        images_upload_handler: function (blobInfo, progress) {
            return new Promise(function (resolve, reject) {
                var formData = new FormData();
                formData.append('file', blobInfo.blob(), blobInfo.filename());
                formData.append('_token', '{{ csrf_token() }}');

                var xhr = new XMLHttpRequest();
                xhr.open('POST', '{{ route("universal-pages.upload-image") }}');

                xhr.upload.onprogress = function (e) {
                    progress(e.loaded / e.total * 100);
                };

                xhr.onload = function () {
                    if (xhr.status !== 200) { reject('HTTP Error: ' + xhr.status); return; }
                    var json = JSON.parse(xhr.responseText);
                    if (!json || typeof json.location !== 'string') { reject('Invalid JSON'); return; }
                    resolve(json.location);
                };

                xhr.onerror = function () { reject('Upload failed'); };
                xhr.send(formData);
            });
        },

        object_resizing: true,
        resize_img_proportional: true,
        table_responsive_width: true,
        content_style: 'body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; font-size: 14px; line-height: 1.7; color: #2d3748; padding: 12px; } img { max-width: 100%; height: auto; }',

        setup: function (ed) {
            ed.on('change input keyup', function () { ed.save(); });
        }
    });

    document.addEventListener('click', function (e) {
        if (e.target.closest('.btn-remove-row')) e.target.closest('.repeater-row').remove();
    });

    /* URL Keyword live preview */
    (function () {
        var pageSlug = '{{ $p?->slug ?? '' }}';
        window.updateUrlPreview = function () {
            var kw = document.getElementById('url_keyword_input');
            var preview = document.getElementById('url_preview');
            if (!kw || !preview) return;
            preview.textContent = kw.value.trim()
                ? '/' + kw.value.trim() + '/' + (pageSlug || 'slug')
                : '/page/' + (pageSlug || 'slug');
        };
    })();

    var rowCounts = {
        bullets_items:     {{ count($bItems) }},
        cards1_items:      {{ count($c1Items) }},
        process_items:     {{ count($prItems) }},
        cards2_items:      {{ count($c2Items) }},
        faq_items:         {{ count($fqItems) }},
        quick_facts_items: {{ count($qfItems) }},
    };

    function addRow(containerId, field, makeRow) {
        var empty = document.getElementById(containerId.replace('-container', '') + '-empty');
        if (empty) empty.remove();
        var i = rowCounts[field]++;
        var row = document.createElement('div');
        row.className = 'repeater-row';
        row.innerHTML = makeRow(i);
        document.getElementById(containerId).appendChild(row);
        row.querySelector('input,textarea') && row.querySelector('input,textarea').focus();
    }

    function bulletRowHtml(i) {
        return '<div class="border rounded p-2 mb-2"><div class="row g-2 align-items-center">'
            + '<div class="col-md-2"><input type="text" name="bullets_items[' + i + '][icon]" class="form-control form-control-sm" placeholder="bi-check"></div>'
            + '<div class="col-md-9"><input type="text" name="bullets_items[' + i + '][text]" class="form-control form-control-sm" placeholder="Bullet text"></div>'
            + '<div class="col-md-1"><button type="button" class="btn btn-sm btn-outline-danger btn-remove-row w-100"><i class="bi bi-trash"></i></button></div>'
            + '</div></div>';
    }
    function cards1RowHtml(i) {
        return '<div class="border rounded p-3 mb-2"><div class="row g-2">'
            + '<div class="col-md-2"><label class="form-label small">Icon</label><input type="text" name="cards1_items[' + i + '][icon]" class="form-control form-control-sm" placeholder="bi-star"></div>'
            + '<div class="col-md-4"><label class="form-label small">Title</label><input type="text" name="cards1_items[' + i + '][title]" class="form-control form-control-sm" placeholder="Card title"></div>'
            + '<div class="col-md-3"><label class="form-label small">Link Text</label><input type="text" name="cards1_items[' + i + '][link_text]" class="form-control form-control-sm"></div>'
            + '<div class="col-md-2"><label class="form-label small">Link URL</label><input type="text" name="cards1_items[' + i + '][link_url]" class="form-control form-control-sm"></div>'
            + '<div class="col-md-1 d-flex align-items-end"><button type="button" class="btn btn-sm btn-outline-danger btn-remove-row w-100"><i class="bi bi-trash"></i></button></div>'
            + '<div class="col-12"><label class="form-label small">Description</label><textarea name="cards1_items[' + i + '][description]" class="form-control form-control-sm" rows="2"></textarea></div>'
            + '</div></div>';
    }
    function processRowHtml(i) {
        return '<div class="border rounded p-2 mb-2"><div class="row g-2 align-items-center">'
            + '<div class="col-md-1"><input type="text" name="process_items[' + i + '][step_number]" class="form-control form-control-sm" value="' + (i + 1) + '" placeholder="#"></div>'
            + '<div class="col-md-3"><input type="text" name="process_items[' + i + '][step_title]" class="form-control form-control-sm" placeholder="Step title"></div>'
            + '<div class="col-md-7"><input type="text" name="process_items[' + i + '][step_description]" class="form-control form-control-sm" placeholder="Step description"></div>'
            + '<div class="col-md-1"><button type="button" class="btn btn-sm btn-outline-danger btn-remove-row w-100"><i class="bi bi-trash"></i></button></div>'
            + '</div></div>';
    }
    function cards2RowHtml(i) {
        return '<div class="border rounded p-3 mb-2"><div class="row g-2">'
            + '<div class="col-md-4"><label class="form-label small">Title</label><input type="text" name="cards2_items[' + i + '][title]" class="form-control form-control-sm" placeholder="Card title"></div>'
            + '<div class="col-md-2"><label class="form-label small">Label</label><input type="text" name="cards2_items[' + i + '][label]" class="form-control form-control-sm" placeholder="Beginner"></div>'
            + '<div class="col-md-2"><label class="form-label small">Link Text</label><input type="text" name="cards2_items[' + i + '][link_text]" class="form-control form-control-sm"></div>'
            + '<div class="col-md-3"><label class="form-label small">Link URL</label><input type="text" name="cards2_items[' + i + '][link_url]" class="form-control form-control-sm"></div>'
            + '<div class="col-md-1 d-flex align-items-end"><button type="button" class="btn btn-sm btn-outline-danger btn-remove-row w-100"><i class="bi bi-trash"></i></button></div>'
            + '<div class="col-md-8"><label class="form-label small">Description</label><textarea name="cards2_items[' + i + '][description]" class="form-control form-control-sm" rows="2"></textarea></div>'
            + '<div class="col-md-4"><label class="form-label small">Image</label><input type="file" name="cards2_items[' + i + '][image_file]" class="form-control form-control-sm" accept="image/*"></div>'
            + '</div></div>';
    }
    function faqRowHtml(i) {
        return '<div class="border rounded p-3 mb-2"><div class="row g-2">'
            + '<div class="col-md-5"><input type="text" name="faq_items[' + i + '][question]" class="form-control form-control-sm" placeholder="Question"></div>'
            + '<div class="col-md-6"><input type="text" name="faq_items[' + i + '][answer]" class="form-control form-control-sm" placeholder="Answer"></div>'
            + '<div class="col-md-1"><button type="button" class="btn btn-sm btn-outline-danger btn-remove-row w-100"><i class="bi bi-trash"></i></button></div>'
            + '</div></div>';
    }
    function quickFactsRowHtml(i) {
        return '<div class="border rounded p-2 mb-2"><div class="row g-2 align-items-center">'
            + '<div class="col-md-5"><input type="text" name="quick_facts_items[' + i + '][fact_title]" class="form-control form-control-sm" placeholder="Fact Title (e.g. Degree Level)"></div>'
            + '<div class="col-md-6"><input type="text" name="quick_facts_items[' + i + '][fact_description]" class="form-control form-control-sm" placeholder="Fact Value (e.g. Bachelors (16 years))"></div>'
            + '<div class="col-md-1"><button type="button" class="btn btn-sm btn-outline-danger btn-remove-row w-100"><i class="bi bi-trash"></i></button></div>'
            + '</div></div>';
    }

    /* ── Link Boxes nested repeater ─────────────────────────── */
    var linkBoxCount = {{ count($lbItems) }};
    var linkCounts = {
        @foreach($lbItems as $bi => $box){{ $bi }}: {{ count($box['links'] ?? []) }},@endforeach
    };

    function addLinkBoxRow() {
        var empty = document.getElementById('link-boxes-empty');
        if (empty) empty.remove();
        var bi = linkBoxCount++;
        linkCounts[bi] = 0;
        var div = document.createElement('div');
        div.className = 'repeater-row border rounded p-3 mb-3 bg-light';
        div.dataset.boxIndex = bi;
        div.innerHTML = '<div class="row g-2 mb-2 align-items-center">'
            + '<div class="col-md-11"><input type="text" name="link_boxes_items[' + bi + '][box_title]" class="form-control form-control-sm fw-semibold" placeholder="Box Title (e.g. Immigration & Visas)"></div>'
            + '<div class="col-md-1"><button type="button" class="btn btn-sm btn-outline-danger btn-remove-row w-100"><i class="bi bi-trash"></i></button></div>'
            + '</div>'
            + '<div class="ps-2">'
            + '<label class="form-label small fw-semibold text-muted mb-1">Links</label>'
            + '<div id="links-for-box-' + bi + '" class="links-container mb-2"></div>'
            + '<button type="button" class="btn btn-sm btn-outline-secondary" onclick="addLinkToBox(' + bi + ')"><i class="bi bi-plus me-1"></i>Add Link</button>'
            + '</div>';
        document.getElementById('link-boxes-container').appendChild(div);
        div.querySelector('input').focus();
    }

    function addLinkToBox(bi) {
        if (linkCounts[bi] === undefined) linkCounts[bi] = 0;
        var li = linkCounts[bi]++;
        var row = document.createElement('div');
        row.className = 'repeater-row';
        row.innerHTML = '<div class="row g-2 align-items-center mb-1">'
            + '<div class="col-md-5"><input type="text" name="link_boxes_items[' + bi + '][links][' + li + '][link_text]" class="form-control form-control-sm" placeholder="Link Text"></div>'
            + '<div class="col-md-6"><input type="text" name="link_boxes_items[' + bi + '][links][' + li + '][link_url]" class="form-control form-control-sm" placeholder="https://"></div>'
            + '<div class="col-md-1"><button type="button" class="btn btn-sm btn-outline-danger btn-remove-row w-100"><i class="bi bi-trash"></i></button></div>'
            + '</div>';
        document.getElementById('links-for-box-' + bi).appendChild(row);
        row.querySelector('input').focus();
    }
</script>