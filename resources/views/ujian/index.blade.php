@extends('layout.main')

@section('content')
	<div class="card">

		<div class="card-header">

			<a href="/ujian/create" class="btn btn-primary">
				Tambah Ujian
			</a>

		</div>

		<div class="card-body">

			<table class="table table-bordered">

				<tr>

					<th>No</th>
					<th>Nama Ujian</th>
					<th>Mata Pelajaran</th>
					<th>Tanggal</th>
					<th>Aksi</th>

				</tr>

				@foreach ($data as $d)
					<tr>

						<td>{{ $loop->iteration }}</td>

						<td>{{ $d->nama_ujian }}</td>

						<td>{{ $d->matpel->nama_matpel }}</td>

						<td>{{ $d->tanggal }}</td>

						<td>

							<a href="/ujian/{{ $d->id_ujian }}/edit" class="btn btn-warning btn-sm">

								Edit

							</a>

							<form action="/ujian/{{ $d->id_ujian }}" method="POST">

								@csrf
								@method('DELETE')

								<button class="btn btn-danger btn-sm">

									Delete

								</button>

							</form>

						</td>

					</tr>
				@endforeach

			</table>

		</div>

	</div>
@endsection
