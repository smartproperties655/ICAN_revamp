<div class="service-box">
    <h4>Technology</h4>
    <div class="services-list">
        @if($technologies)
        @foreach($technologies as $technology)
        @php
        $lUrl = url('/technology/' . $technology->id);
        @endphp
        <a href="{{ $lUrl }}" class="{{ $lUrl == $technologyUrl ? 'active' : '' }}">
            <i class="bi bi-arrow-right-circle"></i>
            <span>{{ $technology->title }}</span>
        </a>
        @endforeach
        @endif


    </div>
</div>