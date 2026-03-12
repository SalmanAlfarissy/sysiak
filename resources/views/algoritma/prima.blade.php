@extends('layout.main')

@section('content')

	<div class="card">

		<div class="card-header">
			Pencarian Bilangan Prima
		</div>

		<div class="card-body">

			<form method="POST">
				@csrf

				<input type="text" name="angka" class="form-control" placeholder="Contoh: 1,3,5,7,11,15">

				<br>

				<button class="btn btn-primary">
					Proses
				</button>

			</form>

            <br>
            Input : {{ $request->angka ?? '' }}

			@if (isset($prima))
				<hr>

				@if (count($prima))
					Hasil : {{ implode(', ', $prima) }}
				@else
					Tidak ada bilangan prima
				@endif
			@endif

		</div>

	</div>

@endsection
