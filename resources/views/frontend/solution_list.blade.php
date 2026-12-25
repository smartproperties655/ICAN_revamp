<div class="service-box">
    <h4>Solutions</h4>
    <div class="services-list">
        @if($solutions)
        @foreach($solutions as $solution)
        @php
        $lUrl = url('/solution/' . $solution->id);
        @endphp
        <a href="{{ $lUrl }}" class="{{ $lUrl == $solutionUrl ? 'active' : '' }}">
            <i class="bi bi-arrow-right-circle"></i>
            <span>{{ $solution->title }}</span>
        </a>
        @endforeach
        @endif


    </div>
</div>