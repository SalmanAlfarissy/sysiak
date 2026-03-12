@extends('layout.main')

@section('content')
	<div class="card">

		<div class="card-header">
			Tambah Ujian
		</div>

		<div class="card-body">

			<form action="/ujian" method="POST">

				@csrf

				<div class="form-group">

					<label>Nama Ujian</label>

					<input type="text" name="nama_ujian" class="form-control">

				</div>

				<div class="form-group">

					<label>Mata Pelajaran</label>

					<select name="id_matpel" class="form-control">

						@foreach ($matpel as $m)
							<option value="{{ $m->id_matpel }}">
								{{ $m->nama_matpel }}
							</option>
						@endforeach

					</select>

				</div>

				<div class="form-group">

					<label>Tanggal</label>

					<input type="date" name="tanggal" class="form-control">

				</div>

				<button class="btn btn-primary">
					Simpan
				</button>

			</form>

		</div>

	</div>
@endsection
