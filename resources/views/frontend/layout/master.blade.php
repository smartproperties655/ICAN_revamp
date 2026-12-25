<!DOCTYPE html>
<html lang="en">
@include('partials.header_script')

<body class="index-page">
   @include('partials.nav')
   @yield('content')
   @include('partials.footer')

   @include('partials.footer_script')
</body>

</html>