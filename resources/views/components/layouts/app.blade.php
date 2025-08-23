<!DOCTYPE html>
<html lang="{ str_replace('_', '-', app()->getLocale()) }}">
<x-partials.head/>
<body class="dark-only">
    <!-- tap on top starts-->
    <div class="tap-top"><i data-feather="chevrons-up"></i></div>
    <!-- tap on tap ends-->
    <!-- page-wrapper Start-->
    <div class="page-wrapper compact-wrapper" id="pageWrapper">

        <!-- Page Header Start-->
        <x-partials.header/>
        <!-- Page Header End-->

        <!-- Page Body Start-->
        <div class="page-body-wrapper">

            <!-- Page Sidebar Start-->
            <x-partials.sidebar/>
            <!-- Page Sidebar End-->

            <div class="page-body">
                <x-partials.page-title/>
                <x-flash-message />
                <!-- Container-fluid starts-->
                {{ $slot }}
                <!-- Container-fluid Ends-->
            </div>
            <!-- footer start-->
            <x-partials.footer/>
            <!-- footer End -->
        </div>
    </div>
    <x-partials.script/>
</body>
</html>

