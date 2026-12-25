{{-- resources/views/events/include/form.blade.php --}}

@php
    $whoItems     = (isset($event) && !empty($event->who_should_attend)) ? $event->who_should_attend : (old('who_should_attend') ?: []);
    $learnItems   = (isset($event) && !empty($event->what_you_learn))    ? $event->what_you_learn    : (old('what_you_learn') ?: []);
    $expectItems  = (isset($event) && !empty($event->what_to_expect))    ? $event->what_to_expect    : (old('what_to_expect') ?: []);
    $agendaItems  = (isset($event) && !empty($event->agenda))            ? $event->agenda            : (old('agenda') ?: []);
    $faqItems     = (isset($event) && !empty($event->faqs))              ? $event->faqs              : (old('faqs') ?: []);
@endphp

{{-- ── 1. Basic Info ────────────────────────────────────────────── --}}
<div class="card mb-4">
    <div class="card-header fw-semibold"><i class="bi bi-info-circle me-1"></i> {{ __('Basic Information') }}</div>
    <div class="card-body">
        <div class="row g-3">

            <div class="col-md-8">
                <label class="form-label">{{ __('Event Title') }} <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                    value="{{ isset($event) ? $event->title : old('title') }}" placeholder="e.g. IELTS Preparation Workshop" required>
                @error('title')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">{{ __('Event Category') }}</label>
                <select name="event_category_id" class="form-select @error('event_category_id') is-invalid @enderror">
                    <option value="">-- {{ __('Select Category') }} --</option>
                    @foreach($eventCategories as $cat)
                        <option value="{{ $cat->id }}"
                            {{ (isset($event) && $event->event_category_id == $cat->id) || old('event_category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->title }}
                        </option>
                    @endforeach
                </select>
                @error('event_category_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="col-12">
                <label class="form-label">{{ __('Event Tagline') }}</label>
                <input type="text" name="tagline" class="form-control @error('tagline') is-invalid @enderror"
                    value="{{ isset($event) ? $event->tagline : old('tagline') }}" placeholder="A short compelling tagline for the event">
                @error('tagline')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">{{ __('Event Date') }}</label>
                <input type="date" name="event_date" class="form-control @error('event_date') is-invalid @enderror"
                    value="{{ isset($event) && $event->event_date ? $event->event_date->format('Y-m-d') : old('event_date') }}">
                @error('event_date')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">{{ __('Event Time') }}</label>
                <input type="text" name="event_time" class="form-control @error('event_time') is-invalid @enderror"
                    value="{{ isset($event) ? $event->event_time : old('event_time') }}" placeholder="e.g. 10:00 AM – 2:00 PM">
                @error('event_time')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">{{ __('Venue') }}</label>
                <input type="text" name="venue" class="form-control @error('venue') is-invalid @enderror"
                    value="{{ isset($event) ? $event->venue : old('venue') }}" placeholder="Address or Online">
                @error('venue')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">{{ __('Delivery Mode') }}</label>
                <select name="delivery_mode" class="form-select @error('delivery_mode') is-invalid @enderror">
                    <option value="">-- {{ __('Select') }} --</option>
                    @foreach(['In-Person','Online','Hybrid'] as $m)
                        <option value="{{ $m }}" {{ (isset($event) && $event->delivery_mode == $m) || old('delivery_mode') == $m ? 'selected' : '' }}>{{ $m }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">{{ __('Duration') }}</label>
                <input type="text" name="duration" class="form-control"
                    value="{{ isset($event) ? $event->duration : old('duration') }}" placeholder="e.g. 1 Day / 3 Hours">
            </div>

            <div class="col-md-4">
                <label class="form-label">{{ __('Language') }}</label>
                <input type="text" name="language" class="form-control"
                    value="{{ isset($event) ? $event->language : old('language') }}" placeholder="e.g. English, Urdu">
            </div>

            <div class="col-md-6">
                <label class="form-label">{{ __('Register Now Link') }}</label>
                <input type="url" name="register_link" class="form-control @error('register_link') is-invalid @enderror"
                    value="{{ isset($event) ? $event->register_link : old('register_link') }}" placeholder="https://...">
                @error('register_link')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">{{ __('Certificate') }}</label>
                <input type="text" name="certificate" class="form-control"
                    value="{{ isset($event) ? $event->certificate : old('certificate') }}" placeholder="e.g. Certificate of Completion">
            </div>

            <div class="col-md-4">
                <label class="form-label">{{ __('Sort Order') }}</label>
                <input type="number" name="sort_order" class="form-control" min="0"
                    value="{{ isset($event) ? $event->sort_order : old('sort_order', 0) }}">
            </div>

            <div class="col-md-4 d-flex align-items-center pt-3">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_free" id="is_free" value="1"
                        {{ (isset($event) && $event->is_free) || old('is_free') ? 'checked' : '' }}
                        onchange="toggleFeeFields(this.checked)">
                    <label class="form-check-label" for="is_free">{{ __('This event is FREE') }}</label>
                </div>
            </div>

            <div class="col-md-4 d-flex align-items-center pt-3">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_published" id="is_published" value="1"
                        {{ (isset($event) && $event->is_published) || old('is_published') ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_published">{{ __('Published') }}</label>
                </div>
            </div>

        </div>
    </div>
</div>

{{-- ── 2. Fee ────────────────────────────────────────────────────── --}}
<div class="card mb-4" id="fee-section" style="{{ (isset($event) && $event->is_free) || old('is_free') ? 'display:none' : '' }}">
    <div class="card-header fw-semibold"><i class="bi bi-cash-stack me-1"></i> {{ __('Fee') }}</div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">{{ __('Currency') }}</label>
                <input type="text" name="currency" class="form-control"
                    value="{{ isset($event) ? $event->currency : old('currency', 'PKR') }}" placeholder="PKR">
            </div>
            <div class="col-md-4">
                <label class="form-label">{{ __('Price') }}</label>
                <input type="number" name="price" class="form-control" min="0" step="0.01"
                    value="{{ isset($event) ? $event->price : old('price') }}" placeholder="35000">
            </div>
            <div class="col-md-4">
                <label class="form-label">{{ __('Original Price') }} <small class="text-muted">(for strikethrough)</small></label>
                <input type="number" name="original_price" class="form-control" min="0" step="0.01"
                    value="{{ isset($event) ? $event->original_price : old('original_price') }}" placeholder="40000">
            </div>
        </div>
    </div>
</div>

{{-- ── 3. Images ─────────────────────────────────────────────────── --}}
<div class="card mb-4">
    <div class="card-header fw-semibold"><i class="bi bi-image me-1"></i> {{ __('Hero Image & Brochure') }}</div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">{{ __('Hero Image') }}</label>
                @if(isset($event) && $event->hero_image)
                    <div class="mb-2"><img src="{{ $event->hero_image_url }}" class="img-thumbnail" style="height:80px; object-fit:cover;"></div>
                @endif
                <input type="file" name="hero_image" class="form-control" accept="image/*">
            </div>
            <div class="col-md-6">
                <label class="form-label">{{ __('Brochure (PDF)') }}</label>
                @if(isset($event) && $event->brochure)
                    <div class="mb-2"><a href="{{ $event->brochure_url }}" target="_blank" class="btn btn-sm btn-outline-primary"><i class="bi bi-file-pdf me-1"></i>Current Brochure</a></div>
                @endif
                <input type="file" name="brochure" class="form-control" accept="application/pdf">
            </div>
        </div>
    </div>
</div>

{{-- ── 4. Overview Tab Fields ────────────────────────────────────── --}}
<div class="card mb-4">
    <div class="card-header fw-semibold"><i class="bi bi-layout-text-window-reverse me-1"></i> {{ __('Overview Tab') }}</div>
    <div class="card-body">

        {{-- About Event --}}
        <div class="mb-4">
            <label class="form-label fw-semibold">{{ __('About Event') }}</label>
            <textarea name="about_event" class="form-control" rows="4" placeholder="Describe the event...">{{ isset($event) ? $event->about_event : old('about_event') }}</textarea>
        </div>

        {{-- Who Should Attend --}}
        <div class="mb-4">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <label class="form-label fw-semibold mb-0">{{ __('Who Should Attend') }}</label>
                <button type="button" class="btn btn-sm btn-outline-primary" id="btn-add-who">
                    <i class="bi bi-plus-lg me-1"></i> Add
                </button>
            </div>
            <div id="who-container">
                @forelse($whoItems as $wi => $who)
                <div class="repeater-row border rounded p-3 mb-2">
                    <div class="row g-2">
                        <div class="col-md-3">
                            <input type="text" name="who_should_attend[{{ $wi }}][icon]" class="form-control form-control-sm"
                                value="{{ $who['icon'] ?? '' }}" placeholder="bi-person-fill">
                        </div>
                        <div class="col-md-4">
                            <input type="text" name="who_should_attend[{{ $wi }}][title]" class="form-control form-control-sm"
                                value="{{ $who['title'] ?? '' }}" placeholder="Title">
                        </div>
                        <div class="col-md-4">
                            <input type="text" name="who_should_attend[{{ $wi }}][description]" class="form-control form-control-sm"
                                value="{{ $who['description'] ?? '' }}" placeholder="Description">
                        </div>
                        <div class="col-md-1">
                            <button type="button" class="btn btn-sm btn-outline-danger btn-remove-row w-100"><i class="bi bi-trash"></i></button>
                        </div>
                    </div>
                </div>
                @empty
                    <p class="text-muted small" id="who-empty">No entries added.</p>
                @endforelse
            </div>
        </div>

        {{-- What You'll Learn --}}
        <div class="mb-4">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <label class="form-label fw-semibold mb-0">{{ __("What You'll Learn") }}</label>
                <button type="button" class="btn btn-sm btn-outline-primary" id="btn-add-learn">
                    <i class="bi bi-plus-lg me-1"></i> Add
                </button>
            </div>
            <div id="learn-container">
                @forelse($learnItems as $li => $item)
                <div class="repeater-row d-flex gap-2 mb-2">
                    <input type="text" name="what_you_learn[{{ $li }}]" class="form-control form-control-sm" value="{{ $item }}" placeholder="Learning point">
                    <button type="button" class="btn btn-sm btn-outline-danger btn-remove-row"><i class="bi bi-trash"></i></button>
                </div>
                @empty
                    <p class="text-muted small" id="learn-empty">No entries added.</p>
                @endforelse
            </div>
        </div>

        {{-- What to Expect --}}
        <div class="mb-2">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <label class="form-label fw-semibold mb-0">{{ __('What to Expect') }}</label>
                <button type="button" class="btn btn-sm btn-outline-primary" id="btn-add-expect">
                    <i class="bi bi-plus-lg me-1"></i> Add
                </button>
            </div>
            <div id="expect-container">
                @forelse($expectItems as $ei => $item)
                <div class="repeater-row d-flex gap-2 mb-2">
                    <input type="text" name="what_to_expect[{{ $ei }}]" class="form-control form-control-sm" value="{{ $item }}" placeholder="Expectation point">
                    <button type="button" class="btn btn-sm btn-outline-danger btn-remove-row"><i class="bi bi-trash"></i></button>
                </div>
                @empty
                    <p class="text-muted small" id="expect-empty">No entries added.</p>
                @endforelse
            </div>
        </div>

    </div>
</div>

{{-- ── 5. Agenda Tab ─────────────────────────────────────────────── --}}
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-semibold"><i class="bi bi-calendar2-week me-1"></i> {{ __('Agenda') }}</span>
        <button type="button" class="btn btn-sm btn-outline-primary" id="btn-add-agenda">
            <i class="bi bi-plus-lg me-1"></i> Add Session
        </button>
    </div>
    <div class="card-body">
        <div id="agenda-container">
            @forelse($agendaItems as $ai => $ag)
            <div class="repeater-row border rounded p-3 mb-2">
                <div class="row g-2 align-items-center">
                    <div class="col-md-3">
                        <input type="text" name="agenda[{{ $ai }}][session]" class="form-control form-control-sm"
                            value="{{ $ag['session'] ?? '' }}" placeholder="Session Title">
                    </div>
                    <div class="col-md-2">
                        <input type="text" name="agenda[{{ $ai }}][time]" class="form-control form-control-sm"
                            value="{{ $ag['time'] ?? '' }}" placeholder="10:00 AM">
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="agenda[{{ $ai }}][detail]" class="form-control form-control-sm"
                            value="{{ $ag['detail'] ?? '' }}" placeholder="Session detail">
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-sm btn-outline-danger btn-remove-row w-100"><i class="bi bi-trash"></i></button>
                    </div>
                </div>
            </div>
            @empty
                <p class="text-muted small" id="agenda-empty">No sessions added.</p>
            @endforelse
        </div>
    </div>
</div>

{{-- ── 6. FAQs ───────────────────────────────────────────────────── --}}
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-semibold"><i class="bi bi-patch-question me-1"></i> {{ __('FAQs') }}</span>
        <button type="button" class="btn btn-sm btn-outline-primary" id="btn-add-faq">
            <i class="bi bi-plus-lg me-1"></i> Add FAQ
        </button>
    </div>
    <div class="card-body">
        <div id="faq-container">
            @forelse($faqItems as $fi => $faq)
            <div class="repeater-row border rounded p-3 mb-2">
                <div class="row g-2">
                    <div class="col-md-5">
                        <input type="text" name="faqs[{{ $fi }}][question]" class="form-control form-control-sm"
                            value="{{ $faq['question'] ?? '' }}" placeholder="Question">
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="faqs[{{ $fi }}][answer]" class="form-control form-control-sm"
                            value="{{ $faq['answer'] ?? '' }}" placeholder="Answer">
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-sm btn-outline-danger btn-remove-row w-100"><i class="bi bi-trash"></i></button>
                    </div>
                </div>
            </div>
            @empty
                <p class="text-muted small" id="faq-empty">No FAQs added.</p>
            @endforelse
        </div>
    </div>
</div>

{{-- ── 7. Speakers ─────────────────────────────────────────────── --}}
@php
    $speakerItems = (isset($event) && !empty($event->speakers)) ? $event->speakers : (old('speakers') ?: []);
@endphp
 
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-semibold"><i class="bi bi-person-badge me-1"></i> {{ __('Speakers') }}</span>
        <button type="button" class="btn btn-sm btn-outline-primary" id="btn-add-speaker">
            <i class="bi bi-plus-lg me-1"></i> Add Speaker
        </button>
    </div>
    <div class="card-body">
        <div id="speakers-container">
            @forelse($speakerItems as $si => $speaker)
            <div class="repeater-row border rounded p-3 mb-3">
                <div class="row g-3">
                    <div class="col-md-5">
                        <label class="form-label small fw-semibold">{{ __('Name') }}</label>
                        <input type="text" name="speakers[{{ $si }}][name]"
                            class="form-control form-control-sm"
                            value="{{ $speaker['name'] ?? '' }}"
                            placeholder="Full name">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label small fw-semibold">{{ __('LinkedIn URL') }}</label>
                        <input type="url" name="speakers[{{ $si }}][linkedin]"
                            class="form-control form-control-sm"
                            value="{{ $speaker['linkedin'] ?? '' }}"
                            placeholder="https://linkedin.com/in/...">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="button" class="btn btn-sm btn-outline-danger btn-remove-row w-100">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label small fw-semibold">{{ __('Bio / Detail') }}</label>
                        <textarea name="speakers[{{ $si }}][detail]"
                            class="form-control form-control-sm" rows="2"
                            placeholder="Short bio">{{ $speaker['detail'] ?? '' }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">{{ __('Photo') }}</label>
                        @if(!empty($speaker['image']))
                            <div class="mb-1">
                                <img src="{{ asset('storage/' . $speaker['image']) }}"
                                    class="rounded-circle"
                                    style="width:40px;height:40px;object-fit:cover;border:2px solid #e2e8f0;">
                            </div>
                        @endif
                        <input type="file" name="speakers[{{ $si }}][image_file]"
                            class="form-control form-control-sm" accept="image/*">
                        {{-- Keep existing image path --}}
                        @if(!empty($speaker['image']))
                            <input type="hidden" name="speakers[{{ $si }}][image]" value="{{ $speaker['image'] }}">
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <p class="text-muted small" id="speakers-empty">No speakers added yet.</p>
            @endforelse
        </div>
    </div>
</div>

{{-- ── 8. SEO ────────────────────────────────────────────────────── --}}
<div class="card mb-4">
    <div class="card-header fw-semibold"><i class="bi bi-search me-1"></i> {{ __('SEO') }}</div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">{{ __('Meta Title') }}</label>
                <input type="text" name="meta_title" class="form-control"
                    value="{{ isset($event) ? $event->meta_title : old('meta_title') }}" placeholder="Defaults to title">
            </div>
            <div class="col-12">
                <label class="form-label">{{ __('Meta Description') }}</label>
                <textarea name="meta_description" class="form-control" rows="2"
                    placeholder="Short SEO description">{{ isset($event) ? $event->meta_description : old('meta_description') }}</textarea>
            </div>
        </div>
    </div>
</div>

{{-- ── Inline JS ─────────────────────────────────────────────────── --}}
<script>
(function() {
    // Fee toggle
    window.toggleFeeFields = function(isFree) {
        document.getElementById('fee-section').style.display = isFree ? 'none' : '';
    };

    // Remove row
    document.addEventListener('click', function(e) {
        if (e.target.closest('.btn-remove-row')) {
            e.target.closest('.repeater-row').remove();
        }
    });

    // Generic repeater factory
    function makeRepeater(btnId, containerId, emptyId, makeRow) {
        var idx = document.querySelectorAll('#' + containerId + ' .repeater-row').length;
        document.getElementById(btnId).addEventListener('click', function() {
            var empty = document.getElementById(emptyId);
            if (empty) empty.remove();
            var row = document.createElement('div');
            row.className = 'repeater-row';
            row.innerHTML = makeRow(idx++);
            document.getElementById(containerId).appendChild(row);
            row.querySelector('input,textarea') && row.querySelector('input,textarea').focus();
        });
    }

    makeRepeater('btn-add-who', 'who-container', 'who-empty', function(i) {
        return '<div class="border rounded p-3 mb-2"><div class="row g-2">' +
            '<div class="col-md-3"><input type="text" name="who_should_attend['+i+'][icon]" class="form-control form-control-sm" placeholder="bi-person-fill"></div>' +
            '<div class="col-md-4"><input type="text" name="who_should_attend['+i+'][title]" class="form-control form-control-sm" placeholder="Title"></div>' +
            '<div class="col-md-4"><input type="text" name="who_should_attend['+i+'][description]" class="form-control form-control-sm" placeholder="Description"></div>' +
            '<div class="col-md-1"><button type="button" class="btn btn-sm btn-outline-danger btn-remove-row w-100"><i class="bi bi-trash"></i></button></div>' +
            '</div></div>';
    });

    makeRepeater('btn-add-learn', 'learn-container', 'learn-empty', function(i) {
        return '<div class="d-flex gap-2 mb-2">' +
            '<input type="text" name="what_you_learn['+i+']" class="form-control form-control-sm" placeholder="Learning point">' +
            '<button type="button" class="btn btn-sm btn-outline-danger btn-remove-row"><i class="bi bi-trash"></i></button></div>';
    });

    makeRepeater('btn-add-expect', 'expect-container', 'expect-empty', function(i) {
        return '<div class="d-flex gap-2 mb-2">' +
            '<input type="text" name="what_to_expect['+i+']" class="form-control form-control-sm" placeholder="Expectation point">' +
            '<button type="button" class="btn btn-sm btn-outline-danger btn-remove-row"><i class="bi bi-trash"></i></button></div>';
    });

    makeRepeater('btn-add-agenda', 'agenda-container', 'agenda-empty', function(i) {
        return '<div class="border rounded p-3 mb-2"><div class="row g-2 align-items-center">' +
            '<div class="col-md-3"><input type="text" name="agenda['+i+'][session]" class="form-control form-control-sm" placeholder="Session Title"></div>' +
            '<div class="col-md-2"><input type="text" name="agenda['+i+'][time]" class="form-control form-control-sm" placeholder="10:00 AM"></div>' +
            '<div class="col-md-6"><input type="text" name="agenda['+i+'][detail]" class="form-control form-control-sm" placeholder="Session detail"></div>' +
            '<div class="col-md-1"><button type="button" class="btn btn-sm btn-outline-danger btn-remove-row w-100"><i class="bi bi-trash"></i></button></div>' +
            '</div></div>';
    });

    makeRepeater('btn-add-faq', 'faq-container', 'faq-empty', function(i) {
        return '<div class="border rounded p-3 mb-2"><div class="row g-2">' +
            '<div class="col-md-5"><input type="text" name="faqs['+i+'][question]" class="form-control form-control-sm" placeholder="Question"></div>' +
            '<div class="col-md-6"><input type="text" name="faqs['+i+'][answer]" class="form-control form-control-sm" placeholder="Answer"></div>' +
            '<div class="col-md-1"><button type="button" class="btn btn-sm btn-outline-danger btn-remove-row w-100"><i class="bi bi-trash"></i></button></div>' +
            '</div></div>';
    });

    // Speakers repeater
var speakerIdx = document.querySelectorAll('#speakers-container .repeater-row').length;
document.getElementById('btn-add-speaker').addEventListener('click', function () {
    var empty = document.getElementById('speakers-empty');
    if (empty) empty.remove();
    var i = speakerIdx++;
    var row = document.createElement('div');
    row.className = 'repeater-row border rounded p-3 mb-3';
    row.innerHTML =
        '<div class="row g-3">' +
            '<div class="col-md-5">' +
                '<label class="form-label small fw-semibold">Name</label>' +
                '<input type="text" name="speakers['+i+'][name]" class="form-control form-control-sm" placeholder="Full name">' +
            '</div>' +
            '<div class="col-md-5">' +
                '<label class="form-label small fw-semibold">LinkedIn URL</label>' +
                '<input type="url" name="speakers['+i+'][linkedin]" class="form-control form-control-sm" placeholder="https://linkedin.com/in/...">' +
            '</div>' +
            '<div class="col-md-2 d-flex align-items-end">' +
                '<button type="button" class="btn btn-sm btn-outline-danger btn-remove-row w-100"><i class="bi bi-trash"></i></button>' +
            '</div>' +
            '<div class="col-md-8">' +
                '<label class="form-label small fw-semibold">Bio / Detail</label>' +
                '<textarea name="speakers['+i+'][detail]" class="form-control form-control-sm" rows="2" placeholder="Short bio"></textarea>' +
            '</div>' +
            '<div class="col-md-4">' +
                '<label class="form-label small fw-semibold">Photo</label>' +
                '<input type="file" name="speakers['+i+'][image_file]" class="form-control form-control-sm" accept="image/*">' +
            '</div>' +
        '</div>';
    document.getElementById('speakers-container').appendChild(row);
    row.querySelector('input').focus();
});
 

})();
</script>