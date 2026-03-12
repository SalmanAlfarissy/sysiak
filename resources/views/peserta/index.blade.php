@extends('layout.main')

@section('content')
	<div class="card">

		<div class="card-header">

			<a href="/peserta/create" class="btn btn-primary">

				Tambah Peserta

			</a>

		</div>

		<div class="card-body">

			<table class="table table-bordered">

				<tr>

					<th>No</th>
					<th>Siswa</th>
					<th>Ujian</th>
					<th>Aksi</th>

				</tr>

				@foreach ($data as $d)
					<tr>

						<td>{{ $loop->iteration }}</td>

						<td>{{ $d->siswa->nama }}</td>

						<td>{{ $d->ujian->nama_ujian }}</td>

						<td>

							<a href="/peserta/{{ $d->id }}/edit" class="btn btn-warning btn-sm">

								Edit

							</a>

							<form action="/peserta/{{ $d->id }}" method="POST">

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
