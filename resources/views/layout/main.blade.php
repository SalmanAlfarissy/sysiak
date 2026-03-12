<!DOCTYPE html>
<html>

<head>

	<title>Sistem Akademik</title>

	<link rel="stylesheet"
		href="{{ asset('assets/main/plugins/fontawesome-free/css/all.min.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/main/dist/css/adminlte.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/main/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">

</head>

<body class="hold-transition sidebar-mini">

	<div class="wrapper">

		@include('layout.navbar')

		@include('layout.sidebar')

		<div class="content-wrapper">

			<section class="content pt-3">

				<div class="container-fluid">

					@yield('content')

				</div>

			</section>

		</div>

	</div>

	<script src="{{ asset('assets/main/plugins/jquery/jquery.min.js') }}"></script>
	<script src="{{ asset('assets/main/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
	<script src="{{ asset('assets/main/dist/js/adminlte.min.js') }}"></script>
    <script src="{{ asset('assets/main/plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/main/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    {{-- <script>
        $(function () {
        $('.table').DataTable();
        });
    </script> --}}
</body>

</html>
