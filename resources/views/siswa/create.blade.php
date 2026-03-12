@extends('layout.main')

@section('content')
	<div class="card">

		<div class="card-header">

			Tambah Siswa

		</div>

		<div class="card-body">

			<form method="POST" action="/siswa">

				@csrf

				<div class="form-group">

					<label>NIS</label>

					<input type="text" name="nis" class="form-control">

				</div>

				<div class="form-group">

					<label>Nama</label>

					<input type="text" name="nama" class="form-control">

				</div>

				<div class="form-group">

					<label>Alamat</label>

					<input type="text" name="alamat" class="form-control">

				</div>

				<button class="btn btn-primary">

					Simpan

				</button>

			</form>

		</div>

	</div>
@endsection
