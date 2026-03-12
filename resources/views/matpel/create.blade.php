@extends('layout.main')

@section('content')
	<div class="card">

		<div class="card-header">
			Tambah Mata Pelajaran
		</div>

		<div class="card-body">

			<form action="/matpel" method="POST">

				@csrf

				<div class="form-group">
					<label>Nama Mata Pelajaran</label>

					<input type="text" name="nama_matpel" class="form-control">

				</div>

				<button class="btn btn-primary">Simpan</button>

			</form>

		</div>

	</div>
@endsection
