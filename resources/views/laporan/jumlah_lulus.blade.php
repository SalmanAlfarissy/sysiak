@extends('layout.main')

@section('content')
	<div class="card">

		<div class="card-header">
			Jumlah Siswa Lulus
		</div>

		<div class="card-body">

			<h3>

				Jumlah siswa yang lulus dalam semua ujian :

				<b>{{ $jumlah }}</b>

			</h3>

		</div>

	</div>
@endsection
