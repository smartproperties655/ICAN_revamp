<div class="row mb-2">
    <div class="col-md-6">
        <div class="form-group">
            <label for="name">{{ __('Name') }}</label>
            <input 
                type="text" 
                name="name" 
                id="name" 
                class="form-control @error('name') is-invalid @enderror"
                placeholder="{{ __('Name') }}" 
                value="{{ isset($role) ? $role->name : old('name') }}" 
                autofocus 
                required
            >
            @error('name')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-12">
        <label class="mb-1">{{ __('Permissions') }}</label>
        @error('permissions')
            <div class="text-danger mb-2 mt-0">{{ $message }}</div>
        @enderror
    </div>

    @foreach($permissions as $permission)
        @php
            // Safe HTML ID and lowercase name
            $permissionId = strtolower(str_replace(' ', '_', $permission->name));

            // Check if permission is already assigned
            $isChecked = isset($assignedPermissions) && in_array(strtolower($permission->name), $assignedPermissions);
        @endphp

        <div class="col-md-3">
            <div class="form-check">
                <input 
                    class="form-check-input" 
                    type="checkbox" 
                    id="{{ $permissionId }}"
                    name="permissions[]" 
                    value="{{ strtolower($permission->name) }}"
                    {{ $isChecked ? 'checked' : '' }}
                />
                <label class="form-check-label" for="{{ $permissionId }}">
                    {{ $permission->name }}
                </label>
            </div>
        </div>
    @endforeach
</div>
