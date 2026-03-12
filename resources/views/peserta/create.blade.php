@extends('layout.main')

@section('content')
	<div class="card">

		<div class="card-header">
			Tambah Peserta
		</div>

		<div class="card-body">

			<form action="/peserta" method="POST">

				@csrf

				<div class="form-group">

					<label>Siswa</label>

					<select name="nis" class="form-control">

						@foreach ($siswa as $s)
							<option value="{{ $s->nis }}">
								{{ $s->nama }}
							</option>
						@endforeach

					</select>

				</div>

				<div class="form-group">

					<label>Ujian</label>

					<select name="id_ujian" class="form-control">

						@foreach ($ujian as $u)
							<option value="{{ $u->id_ujian }}">
								{{ $u->nama_ujian }}
							</option>
						@endforeach

					</select>

				</div>

				<button class="btn btn-primary">

					Simpan

				</button>

			</form>

		</div>

	</div>
@endsection
