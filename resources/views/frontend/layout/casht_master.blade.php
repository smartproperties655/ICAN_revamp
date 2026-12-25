<!DOCTYPE html>
<html lang="en">
@include('frontend.partials.header_script')

<body class="index-page">
     @include('frontend.partials.nav-casht')
     @yield('content')
     @include('frontend.partials.footer')

     @include('frontend.partials.footer_script')
</body>

</html>