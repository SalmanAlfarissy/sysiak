@extends('layout.main')

@section('content')
	<div class="card">

		<div class="card-header">

			<a href="/nilai/create" class="btn btn-primary">
				Tambah Nilai
			</a>

		</div>

		<div class="card-body">

			<table class="table table-bordered">

				<thead>

					<tr>

						<th>No</th>
						<th>Siswa</th>
						<th>Ujian</th>
						<th>Nilai</th>
						<th>Status</th>
						<th>Aksi</th>

					</tr>

				</thead>

				<tbody>

					@foreach ($data as $d)
						<tr>

							<td>{{ $loop->iteration }}</td>

							<td>{{ $d->siswa->nama ?? $d->nis }}</td>

							<td>{{ $d->ujian->nama_ujian ?? $d->id_ujian }}</td>

							<td>{{ $d->nilai }}</td>

							<td>

								@if ($d->status_lulus)
									<span class="badge badge-success">
										Lulus
									</span>
								@else
									<span class="badge badge-danger">
										Tidak Lulus
									</span>
								@endif

							</td>

							<td>

								<a href="/nilai/{{ $d->id }}/edit" class="btn btn-warning btn-sm">

									Edit

								</a>

								<form action="/nilai/{{ $d->id }}" method="POST">

									@csrf
									@method('DELETE')

									<button class="btn btn-danger btn-sm">

										Delete

									</button>

								</form>

							</td>

						</tr>
					@endforeach

				</tbody>

			</table>

		</div>

	</div>
@endsection
