<div class="row mb-2">
    <div class="col-md-6">
        <div class="form-group">
            <label for="name">{{ __('Name') }}</label>
            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                placeholder="{{ __('Name') }}" value="{{ isset($permission) ? $permission->name : old('name') }}" autofocus required>
            @error('name')
                <span class="text-danger">
                    {{ $message }}
                </span>
            @enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label for="guard_name">{{ __('Guard Name') }}</label>
            <input type="text" name="guard_name" id="guard_name" class="form-control @error('guard_name') is-invalid @enderror"
                placeholder="{{ __('Guard Name') }}" value="{{ isset($permission) ? $permission->guard_name : old('guard_name') }}" autofocus required>
            @error('guard_name')
                <span class="text-danger">
                    {{ $message }}
                </span>
            @enderror
        </div>
    </div>
</div>
