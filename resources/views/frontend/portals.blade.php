@section('title', 'Portals')
<!DOCTYPE html>
<html lang="en">
@include('frontend.partials.header_script')

<body>

    <section class="section portals-section">
        <div class="container">
            <div class="row g-4 justify-content-center">

                @php
                $portals = [
                    ['title' => 'Admission Portal', 'link' => 'https://admissions.casht.edu.pk/login'],
                    ['title' => 'CASHT Main Website', 'link' => url('/login')],
                    ['title' => 'School of Skills - CSS', 'link' => 'https://css.casht.edu.pk/login'],
                    ['title' => 'School of Languages - CSL', 'link' => 'https://csl.casht.edu.pk/login'],
                    ['title' => 'School of Medical Technology - CSMT', 'link' => 'https://csmt.casht.edu.pk/login'],
                ];
                @endphp

                @foreach($portals as $portal)
                <div class="col-lg-4 col-md-6">
                    <a href="{{ $portal['link'] }}" target="_blank" rel="noopener" class="portal-card">
                        <div class="portal-card__icon">
                            <i class="bi bi-box-arrow-up-right"></i>
                        </div>
                        <h3 class="portal-card__title">{{ $portal['title'] }}</h3>
                    </a>
                </div>
                @endforeach

            </div>
        </div>
    </section>

<style>
    .portals-section {
        padding-top: 60px;
        padding-bottom: 80px;
    }

    .portal-card {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        gap: 16px;
        padding: 45px 25px;
        height: 100%;
        border-radius: 16px;
        background: #fff;
        border: 1px solid color-mix(in srgb, var(--accent-color), transparent 85%);
        box-shadow: 0 4px 18px rgba(0, 0, 0, 0.06);
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .portal-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 30px color-mix(in srgb, var(--accent-color), transparent 75%);
        border-color: var(--accent-color);
    }

    .portal-card__icon {
        width: 64px;
        height: 64px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: color-mix(in srgb, var(--accent-color), transparent 90%);
        color: var(--accent-color);
        font-size: 26px;
    }

    .portal-card__title {
        font-family: var(--heading-font);
        font-size: 1.15rem;
        font-weight: 600;
        color: var(--heading-color);
        margin: 0;
    }
</style>

</body>

</html>
