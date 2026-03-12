@extends('layout.main')

@section('content')
	<div class="card">

		<div class="card-header">
			Edit Ujian
		</div>

		<div class="card-body">

			<form action="/ujian/{{ $data->id_ujian }}" method="POST">

				@csrf
				@method('PUT')

				<div class="form-group">

					<label>Nama Ujian</label>

					<input type="text" name="nama_ujian" value="{{ $data->nama_ujian }}" class="form-control">

				</div>

				<div class="form-group">

					<label>Mata Pelajaran</label>

					<select name="id_matpel" class="form-control">

						@foreach ($matpel as $m)
							<option value="{{ $m->id_matpel }}" @if ($data->id_matpel == $m->id_matpel) selected @endif>

								{{ $m->nama_matpel }}

							</option>
						@endforeach

					</select>

				</div>

				<div class="form-group">

					<label>Tanggal</label>

					<input type="date" name="tanggal" value="{{ $data->tanggal }}" class="form-control">

				</div>

				<button class="btn btn-success">
					Update
				</button>

			</form>

		</div>

	</div>
@endsection
