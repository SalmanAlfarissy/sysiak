@extends('layout.main')

@section('content')
	<div class="card">

		<div class="card-header">

			Edit Siswa

		</div>

		<div class="card-body">

			<form method="POST" action="/siswa/{{ $data->nis }}">

				@csrf
				@method('PUT')

				<div class="form-group">

					<label>NIS</label>

					<input type="text" name="nis" value="{{ $data->nis }}" class="form-control">

				</div>

				<div class="form-group">

					<label>Nama</label>

					<input type="text" name="nama" value="{{ $data->nama }}" class="form-control">

				</div>

				<div class="form-group">

					<label>Alamat</label>

					<input type="text" name="alamat" value="{{ $data->alamat }}" class="form-control">

				</div>

				<button class="btn btn-success">

					Update

				</button>

			</form>

		</div>

	</div>
@endsection
