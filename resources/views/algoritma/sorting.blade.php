@extends('layout.main')

@section('content')
	<div class="card">

		<div class="card-header">
			Sorting Nilai
		</div>

		<div class="card-body">

			<form method="POST">
				@csrf

				<input type="text" name="nilai" class="form-control" placeholder="Contoh: 1,3,2,9,5">

				<br>

				<button class="btn btn-primary">
					Proses
				</button>

			</form>

            <br>
            Input : {{ $request->nilai ?? '' }}

			@if (isset($angka))
				<hr>

				Hasil : {{ implode(', ', $angka) }}
			@endif

		</div>

	</div>
@endsection
