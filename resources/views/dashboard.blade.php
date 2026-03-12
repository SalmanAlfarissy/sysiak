@extends('layout.main')

@section('content')
	<div class="row">

		<div class="col-lg-3 col-6">

			<div class="small-box bg-info">

				<div class="inner">
					<h3>{{ $jumlah_siswa }}</h3>
					<p>Jumlah Siswa</p>
				</div>

				<div class="icon">
					<i class="fas fa-users"></i>
				</div>

			</div>

		</div>

		<div class="col-lg-3 col-6">

			<div class="small-box bg-success">

				<div class="inner">
					<h3>{{ $jumlah_ujian }}</h3>
					<p>Jumlah Ujian</p>
				</div>

				<div class="icon">
					<i class="fas fa-file"></i>
				</div>

			</div>

		</div>

		<div class="col-lg-3 col-6">

			<div class="small-box bg-warning">

				<div class="inner">
					<h3>{{ $jumlah_matpel }}</h3>
					<p>Mata Pelajaran</p>
				</div>

				<div class="icon">
					<i class="fas fa-book"></i>
				</div>

			</div>

		</div>

		<div class="col-lg-3 col-6">

			<div class="small-box bg-danger">

				<div class="inner">
					<h3>{{ $jumlah_lulus }}</h3>
					<p>Siswa Lulus</p>
				</div>

				<div class="icon">
					<i class="fas fa-graduation-cap"></i>
				</div>

			</div>

		</div>

	</div>
@endsection
