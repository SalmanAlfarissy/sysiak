@extends('layout.main')

@section('content')
	<div class="card">

		<div class="card-header">
			Filter Ujian Berdasarkan Tanggal
		</div>

		<div class="card-body">

			<form method="GET" action="/laporan/ujian">

				<div class="row">

					<div class="col-md-4">

						<input type="date" name="tanggal" value="{{ $tanggal }}" class="form-control">

					</div>

					<div class="col-md-2">

						<button class="btn btn-primary">
							Filter
						</button>

					</div>

				</div>

			</form>

		</div>

	</div>

	<div class="card">

		<div class="card-header">
			Data Ujian
		</div>

		<div class="card-body">

			<table class="table table-bordered">

				<tr>

					<th>No</th>
					<th>Nama Ujian</th>
					<th>Mata Pelajaran</th>
					<th>Tanggal</th>
					<th>Jumlah Peserta</th>

				</tr>

				@foreach ($data as $d)
					<tr>

						<td>{{ $loop->iteration }}</td>

						<td>{{ $d->nama_ujian }}</td>

						<td>{{ $d->nama_matpel }}</td>

						<td>{{ $d->tanggal }}</td>

						<td>{{ $d->jumlah_peserta }}</td>

					</tr>
				@endforeach

			</table>

		</div>

	</div>
@endsection
