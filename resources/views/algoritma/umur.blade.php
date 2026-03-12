@extends('layout.main')

@section('content')
	<div class="card">

		<div class="card-header">
			Hitung Umur
		</div>

		<div class="card-body">

			<form method="POST">
				@csrf

				<div class="form-group">

					<label>Tanggal Lahir</label>

					<input type="date" name="tanggal" class="form-control" required>

				</div>

				<button class="btn btn-primary">
					Hitung Umur
				</button>

			</form>

            <br>

            <h4>Input : {{ $request->tanggal ?? '' }}</h4>

			@if (isset($tahun))
				<hr>

				<h5>Hasil Perhitungan</h5>

				Umur :

				<b>

					{{ $tahun }} tahun,
					{{ $bulan }} bulan,
					{{ $hari }} hari

				</b>

				<br><br>

				Jumlah Tahun Kabisat Terlewati :

				<b>{{ $kabisat }}</b>
			@endif

		</div>

	</div>
@endsection
