@extends('layout.main')

@section('content')
	<div class="card">

		<div class="card-header">
			Siswa Tidak Lulus
		</div>

		<div class="card-body">

			<table class="table table-bordered">

				<tr>

					<th>No</th>
					<th>Nama Siswa</th>
					<th>Mata Pelajaran</th>
					<th>Nilai</th>

				</tr>

				@foreach ($data as $d)
					<tr>

						<td>{{ $loop->iteration }}</td>

						<td>{{ $d->nama }}</td>

						<td>{{ $d->nama_matpel }}</td>

						<td>{{ $d->nilai }}</td>

					</tr>
				@endforeach

			</table>

		</div>

	</div>
@endsection
