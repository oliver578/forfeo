<!DOCTYPE html>
<html lang="zxx">

@include('layouts.site.fragments.head')

<body>

    @include('layouts.site.fragments.preloader')

    <!-- Page Wrapper Start -->
    <div class="page-wrapper">

        @include('layouts.site.fragments.header')

        <!-- Main Wrapper Start -->
        <div class="main page-wrapper">
            <div class="container">

                @yield('content')
            </div>

        </div>
        <!-- Main Wrapper End -->

        @include('layouts.site.fragments.footer')

    </div>
    <!-- Page Wrapper End -->
    @include('layouts.site.fragments.scripts')

</body>

</html>