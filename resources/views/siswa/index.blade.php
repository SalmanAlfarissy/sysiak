@extends('layout.main')

@section('content')
	<div class="card">

		<div class="card-header">

			<a href="/siswa/create" class="btn btn-primary">
				Tambah Siswa
			</a>

		</div>

		<div class="card-body">

			<table class="table table-bordered">

				<tr>

					<th>NIS</th>
					<th>Nama</th>
					<th>Alamat</th>
					<th>Aksi</th>

				</tr>

				@foreach ($data as $d)
					<tr>

						<td>{{ $d->nis }}</td>
						<td>{{ $d->nama }}</td>
						<td>{{ $d->alamat }}</td>

						<td>

							<a href="/siswa/{{ $d->nis }}/edit" class="btn btn-warning btn-sm">

								Edit

							</a>

							<form action="/siswa/{{ $d->nis }}" method="POST">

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
