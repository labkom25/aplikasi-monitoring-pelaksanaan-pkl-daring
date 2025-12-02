<!-- latest jquery-->
<script src="{{ Storage::disk('s3')->url('pkl/assets/js/jquery-3.5.1.min.js') }}"></script>

<!-- Bootstrap js-->
<script src="{{ Storage::disk('s3')->url('pkl/assets/js/bootstrap/bootstrap.bundle.min.js') }}"></script>

@if (!(Request::is('auth/v1/login') || Request::is('admint/login')))
    <!-- feather icon js-->
    <script src="{{ Storage::disk('s3')->url('pkl/assets/js/icons/feather-icon/feather.min.js') }}"></script>
    <script src="{{ Storage::disk('s3')->url('pkl/assets/js/icons/feather-icon/feather-icon.js') }}"></script>

    <!-- scrollbar js-->
    <script src="{{ Storage::disk('s3')->url('pkl/assets/js/scrollbar/simplebar.min.js') }}"></script>
    <script src="{{ Storage::disk('s3')->url('pkl/assets/js/scrollbar/custom.min.js') }}"></script>

    <!-- Sidebar jquery-->
    <script src="{{ Storage::disk('s3')->url('pkl/assets/js/config.min.js') }}"></script>

    <!-- Plugins JS start-->
    <script src="{{ Storage::disk('s3')->url('pkl/assets/js/sidebar-menu.min.js') }}"></script>
    <script src="{{ Storage::disk('s3')->url('pkl/assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ Storage::disk('s3')->url('pkl/assets/js/datatable/datatables/datatable.custom.js') }}"></script>
    @if (Request::is('auth/v1/home') || Request::is('admint/home'))
        <script src="{{ Storage::disk('s3')->url('pkl/assets/js/dashboard/default.min.js') }}"></script>
    @endif
    <script src="{{ Storage::disk('s3')->url('pkl/assets/js/tooltip-init.min.js') }}"></script>
    <script src="{{ Storage::disk('s3')->url('pkl/assets/js/sweet-alert/sweetalert2.min.js') }}"></script>
    <!-- Plugins JS Ends-->
@endif

<!-- Theme js-->
<script src="{{ Storage::disk('s3')->url('pkl/assets/js/script.min.js') }}"></script>
<!-- login js-->
<!-- Plugin used-->

@include('sweetalert::alert')

@stack('script')
