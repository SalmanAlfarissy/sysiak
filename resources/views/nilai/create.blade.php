@extends('layout.main')

@section('content')
	<div class="card">

		<div class="card-header">

			Tambah Nilai

		</div>

		<div class="card-body">

			<form action="/nilai" method="POST">

				@csrf

				<div class="form-group">

					<label>Siswa</label>

					<select name="nis" class="form-control">

						<option value="">-- Pilih Siswa --</option>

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

						<option value="">-- Pilih Ujian --</option>

						@foreach ($ujian as $u)
							<option value="{{ $u->id_ujian }}">
								{{ $u->nama_ujian }}
							</option>
						@endforeach

					</select>

				</div>

				<div class="form-group">

					<label>Nilai</label>

					<input type="number" name="nilai" class="form-control" placeholder="Masukkan nilai">

				</div>

				<button class="btn btn-primary">

					Simpan

				</button>

			</form>

		</div>

	</div>
@endsection
