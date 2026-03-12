@extends('layout.main')

@section('content')
	<div class="card">

		<div class="card-header">
			Pembalik String (Rekursif)
		</div>

		<div class="card-body">

			<form method="POST">
				@csrf

				<input type="text" name="text" class="form-control" placeholder="Masukkan String">

				<br>

				<button class="btn btn-primary">
					Proses
				</button>

			</form>

            <br>
            <h4>Input : {{ $request->text ?? '' }}</h4>

			@if (isset($hasil))
				<hr>

				<h4>Hasil : {{ $hasil }}</h4>
			@endif

		</div>

	</div>
@endsection
