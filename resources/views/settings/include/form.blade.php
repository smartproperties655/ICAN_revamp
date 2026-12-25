<div class="row mb-2">
    <!-- Menu Type -->
    <div class="col-md-6">
        <div class="form-group">
            <label for="menu-type">{{ __('Menu Type') }}</label>
            <select class="form-select @error('menu_type') is-invalid @enderror" 
                    name="menu_type" id="menu-type" required>
                <option value="" selected disabled>-- {{ __('Select which type of menu') }} --</option>
                <option value="main-menu" 
                    {{ isset($menu) && $menu?->menu_type == 'main-menu' ? 'selected' : (old('menu_type') == 'main-menu' ? 'selected' : '') }}>
                    {{ __('Main Menu') }}
                </option>
                <option value="sub-menu" 
                    {{ isset($menu) && $menu?->menu_type == 'sub-menu' ? 'selected' : (old('menu_type') == 'sub-menu' ? 'selected' : '') }}>
                    {{ __('Sub Menu') }}
                </option>
            </select>
            @error('menu_type')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <!-- Name -->
    <div class="col-md-6">
        <div class="form-group">
            <label for="name">{{ __('Name') }}</label>
            <input type="text" name="name" id="name"
                class="form-control @error('name') is-invalid @enderror"
                value="{{ isset($menu) ? $menu->name : old('name') }}"
                placeholder="{{ __('Name') }}" required>
            @error('name')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <!-- Icon -->
    <div class="col-md-6">
        <div class="form-group">
            <label for="icon">Icon</label>
            <input type="text" id="icon" name="icon" class="form-control"
                value="{{ isset($menu) && $menu?->icon ? $menu?->icon : old('icon') }}"
                placeholder="New Icon" required>
            <small>
                We recommend you to use 
                <a href="https://icons.getbootstrap.com/" target="_blank">bootstrap icon</a>, 
                e.g.: &lt;i class="bi bi-people"&gt;&lt;/i&gt;
            </small>
            @error('icon')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <!-- Sort -->
    <div class="col-md-6">
        <div class="form-group">
            <label for="sort">{{ __('Sort') }}</label>
            <input type="number" name="sort" id="sort"
                class="form-control @error('sort') is-invalid @enderror"
                value="{{ isset($menu) && $menu?->sort ? $menu?->sort : old('sort') }}"
                placeholder="{{ __('Sort in list') }}" required>
            @error('sort')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <!-- URL (shown only for main menu) -->
    <div class="col-md-6 url-slug-section" id="url-section">
        <div class="form-group">
            <label for="submit-to">{{ __('URL') }}</label>
            <input type="text" id="route-search" class="form-control mb-2" placeholder="Search route...">
            <input type="hidden" name="method" id="method" value="{{ old('method') }}">

            <div class="border rounded p-2" style="max-height: 200px; overflow-y: auto;" id="route-list">
                @foreach ($uris as $uri)
                    @php
                        $method = strtoupper(explode(',', $uri->method)[0]);
                        $badgeClass = match($method) {
                            'GET' => 'bg-success',
                            'POST' => 'bg-danger',
                            'PUT', 'PATCH' => 'bg-warning text-dark',
                            'DELETE' => 'bg-dark',
                            default => 'bg-secondary',
                        };
                        $isChecked = (isset($menu) && $menu?->uri == $uri->uri && strtoupper($menu?->method) == $method) 
                            || (old('uri') == $uri->uri && old('method') == $method);
                    @endphp
                    <div class="custom-control custom-radio mb-2 route-item">
                        <input type="radio" class="custom-control-input"
                            id="route-{{ md5($uri->uri) }}" name="uri"
                            value="{{ $uri->uri }}" data-method="{{ $method }}"
                            {{ $isChecked ? 'checked' : '' }}>
                        <label class="custom-control-label d-inline-flex justify-content-between align-items-center"
                            for="route-{{ md5($uri->uri) }}">
                            <span>{{ $uri->uri }}</span>
                            <span class="badge {{ $badgeClass }} ms-2">{{ $method }}</span>
                        </label>
                    </div>
                @endforeach
            </div>
            @error('uri')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <!-- Slug (shown only for main menu) -->
    <div class="col-md-6 url-slug-section" id="slug-section">
        <div class="form-group">
            <label for="slug">{{ __('Slug') }}</label>
            <input type="text" name="slug" id="slug"
                class="form-control @error('slug') is-invalid @enderror"
                value="{{ isset($menu) && $menu?->slug ? $menu?->slug : old('slug') }}"
                placeholder="{{ __('Slug: #, /, edit, update, delete, create') }}">
            @error('slug')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <!-- Visibility -->
    <div class="col-md-6">
        <div class="form-group">
            <label for="visibility">{{ __('Visibility') }}</label>
            <div>
                @php $selectedVisibility = old('visibility', 'yes'); @endphp
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="visibility"
                        id="visibility_yes" value="yes"
                        {{ $selectedVisibility === 'yes' ? 'checked' : '' }}>
                    <label class="form-check-label" for="visibility_yes">{{ __('Yes') }}</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="visibility"
                        id="visibility_no" value="no"
                        {{ $selectedVisibility === 'no' ? 'checked' : '' }}>
                    <label class="form-check-label" for="visibility_no">{{ __('No') }}</label>
                </div>
            </div>
            @error('visibility')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <!-- Status -->
    <div class="col-md-6">
        <div class="form-group">
            <label for="status">{{ __('Status') }}</label>
            <select class="form-select @error('status') is-invalid @enderror"
                    name="status" id="status" required>
                <option value="" selected disabled>-- {{ __('Select status') }} --</option>
                <option value="1" {{ isset($menu) && $menu?->status == '1' ? 'selected' : (old('status') == '1' ? 'selected' : '') }}>
                    {{ __('Active') }}
                </option>
                <option value="0" {{ isset($menu) && $menu?->status == '0' ? 'selected' : (old('status') == '0' ? 'selected' : '') }}>
                    {{ __('Inactive') }}
                </option>
            </select>
            @error('status')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>
</div>

<script>
document.getElementById('menu-type').addEventListener('change', function () {
    const type = this.value;
    const urlSections = document.querySelectorAll('.url-slug-section');
    if (type === 'main-menu') {
        urlSections.forEach(s => s.style.display = 'block');
    } else {
        urlSections.forEach(s => s.style.display = 'none');
    }
});

// initialize state on load
window.addEventListener('DOMContentLoaded', () => {
    const menuType = document.getElementById('menu-type');
    if (menuType) menuType.dispatchEvent(new Event('change'));
});

// route filter logic (unchanged)
document.getElementById('route-search').addEventListener('input', function () {
    const searchValue = this.value.toLowerCase();
    document.querySelectorAll('.route-item').forEach(item => {
        const text = item.textContent.toLowerCase();
        item.style.display = text.includes(searchValue) ? '' : 'none';
    });
});

document.querySelectorAll('input[name="uri"]').forEach(radio => {
    radio.addEventListener('change', function () {
        const selectedMethod = this.getAttribute('data-method');
        document.getElementById('method').value = selectedMethod;
    });
    if (radio.checked) {
        document.getElementById('method').value = radio.getAttribute('data-method');
    }
});
document.addEventListener("DOMContentLoaded", function () {
    const menuType = document.getElementById("menu-type");
    const urlField = document.querySelector(".form-group label[for='submit-to']").closest(".col-md-6");
    const slugField = document.querySelector(".form-group label[for='slug']").closest(".col-md-6");
    const slugInput = document.getElementById("slug");
    const routeSearch = document.getElementById("route-search");
    const routeRadios = document.querySelectorAll("input[name='uri']");
    const methodInput = document.getElementById("method");

    // Function: toggle visibility based on menu type
    function toggleFields() {
        if (menuType.value === "main-menu") {
            urlField.style.display = "";
            slugField.style.display = "";
        } else {
            urlField.style.display = "none";
            slugField.style.display = "none";
            slugInput.value = "";
            slugInput.removeAttribute("readonly");
        }
    }

    // Initial toggle on load
    toggleFields();

    // When menu type changes
    menuType.addEventListener("change", toggleFields);

    // Search filter for route list
    routeSearch.addEventListener("input", function () {
        const searchValue = this.value.toLowerCase();
        document.querySelectorAll(".route-item").forEach(item => {
            const text = item.textContent.toLowerCase();
            item.style.display = text.includes(searchValue) ? "" : "none";
        });
    });

    // Handle route selection
    routeRadios.forEach(radio => {
        radio.addEventListener("change", function () {
            const selectedMethod = this.getAttribute("data-method");
            methodInput.value = selectedMethod;

            // Copy URI to slug and make readonly
            slugInput.value = this.value;
            slugInput.setAttribute("readonly", true);
        });

        // If preselected, trigger change
        if (radio.checked) {
            radio.dispatchEvent(new Event("change"));
        }
    });
});
</script>
