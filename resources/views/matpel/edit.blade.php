@extends('layout.main')

@section('content')
	<div class="card">

		<div class="card-header">
			Edit Mata Pelajaran
		</div>

		<div class="card-body">

			<form action="/matpel/{{ $data->id_matpel }}" method="POST">

				@csrf
				@method('PUT')

				<div class="form-group">

					<label>Nama Mata Pelajaran</label>

					<input type="text" name="nama_matpel" value="{{ $data->nama_matpel }}" class="form-control">

				</div>

				<button class="btn btn-success">Update</button>

			</form>

		</div>

	</div>
@endsection
