<div class="row mb-2">
    <div class="col-md-6">
        <div class="form-group">
            <label for="title">{{ __('Title') }}</label>
            <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ isset($announcementCategory) ? $announcementCategory->title : old('title') }}" placeholder="{{ __('Title') }}" required />
            @error('title')
                <span class="text-danger">
                    {{ $message }}
                </span>
            @enderror
        </div>
    </div>
	<div class="col-md-6">
	<p>Status</p>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="status" id="status-1" value="1" {{ isset($announcementCategory) && $announcementCategory?->status == '1' ? 'checked' : (old('status') == '1' ? 'checked' : '') }}>
                                    <label class="form-check-label" for="status-1">True</label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="status" id="status-0" value="0" {{ isset($announcementCategory) && $announcementCategory?->status == '0' ? 'checked' : (old('status') == '0' ? 'checked' : '') }}>
                                    <label class="form-check-label" for="status-0">False</label>
                                </div>
	</div>
</div>