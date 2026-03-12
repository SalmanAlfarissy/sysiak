@extends('layout.main')

@section('content')
	<div class="card">

		<div class="card-header">
			Edit Peserta
		</div>

		<div class="card-body">

			<form action="/peserta/{{ $data->id }}" method="POST">

				@csrf
				@method('PUT')

				<div class="form-group">

					<label>Siswa</label>

					<select name="nis" class="form-control">

						@foreach ($siswa as $s)
							<option value="{{ $s->nis }}" @if ($data->nis == $s->nis) selected @endif>

								{{ $s->nama }}

							</option>
						@endforeach

					</select>

				</div>

				<div class="form-group">

					<label>Ujian</label>

					<select name="id_ujian" class="form-control">

						@foreach ($ujian as $u)
							<option value="{{ $u->id_ujian }}" @if ($data->id_ujian == $u->id_ujian) selected @endif>

								{{ $u->nama_ujian }}

							</option>
						@endforeach

					</select>

				</div>

				<button class="btn btn-success">

					Update

				</button>

			</form>

		</div>

	</div>
@endsection
