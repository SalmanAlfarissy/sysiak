@extends('layout.main')

@section('content')
	<div class="card">

		<div class="card-header">
			<a href="/matpel/create" class="btn btn-primary">Tambah Mata Pelajaran</a>
		</div>

		<div class="card-body">

			<table class="table table-bordered">

				<tr>
					<th>ID</th>
					<th>Nama Mata Pelajaran</th>
					<th>Aksi</th>
				</tr>

				@foreach ($data as $d)
					<tr>

						<td>{{ $d->id_matpel }}</td>
						<td>{{ $d->nama_matpel }}</td>

						<td>

							<a href="/matpel/{{ $d->id_matpel }}/edit" class="btn btn-warning btn-sm">Edit</a>

							<form action="/matpel/{{ $d->id_matpel }}" method="POST">

								@csrf
								@method('DELETE')

								<button class="btn btn-danger btn-sm">Delete</button>

							</form>

						</td>

					</tr>
				@endforeach

			</table>

		</div>

	</div>
@endsection
