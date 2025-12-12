<!doctype html>
<html lang="en">

<head>
	<!-- Required meta tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!--favicon-->
	<link rel="icon" href="{{asset('assets/images/favicon-32x32.png')}}" type="image/png" />
	<!--plugins-->
	<link href="{{ asset ('assets/plugins/simplebar/css/simplebar.css') }}" rel="stylesheet" />
	<link href="{{asset('assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css')}}" rel="stylesheet" />
	<link href="{{asset('assets/plugins/metismenu/css/metisMenu.min.css')}}" rel="stylesheet" />
	<!-- loader-->
	<link href="{{asset('assets/css/pace.min.css')}}" rel="stylesheet" />
	<script src="{{asset('assets/js/pace.min.js')}}"></script>
	<!-- Bootstrap CSS -->
	<link href="{{asset('assets/css/bootstrap.min.css')}}" rel="stylesheet">
	<link href="{{asset('assets/css/app.css')}}" rel="stylesheet">
	<link href="{{asset('assets/css/icons.css')}}" rel="stylesheet">
	<title>Connexion</title>
</head>

<body class="bg-login">
	<!--wrapper-->
	<div class="wrapper">
		<div class="section-authentication-signin d-flex align-items-center justify-content-center my-5 my-lg-0">
			<div class="container-fluid">
				<div class="row row-cols-1 row-cols-lg-2 row-cols-xl-3">
					<div class="col mx-auto">
						
						
						<div class="card ">
							<div class="card-body">
								<div class="border p-4 rounded">
									
									<div class="text-center">
										<h3 class="">GPI</h3>
										<p>Direction des Dépenses Centralisées de l'Etat et de la Comptabilité des Matières
										</p>
									</div>


									<div class="mb-4 text-center">
										<img src="{{ asset ('assets/images/login-images/logo_dpe.png')}}" alt="" />
									</div>
									<div class="login-separater text-center mb-4"> <span>AUTHENFICATION</span>
										<hr/>

										@if ($message = Session::get('error'))

                <div class="alert alert-success border-0 bg-danger alert-dismissible fade show py-2">
                    <div class="d-flex align-items-center">
                        <div class="font-35 text-white"><i class='bx bxs-check-circle'></i>
                        </div>
                        <div class="ms-3">
                            <h6 class="mb-0 text-white"></h6>
                            <div class="text-white">{{ $message }}</div>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>

        @endif

									</div>
									<div class="form-body">
										<form class="row g-3" method="POST" action="{{ route('login') }}"  >
											@csrf
											<div class="col-12">
												<label for="email" class="form-label"> Matricule</label>
												<input type="text"  class="form-control @error('matricule') is-invalid @enderror" value="{{ old('matricule') }}" id="matricule" name="matricule" required placeholder="Entrez votre matricule">
												@error('matricule')
													<span class="invalid-feedback" role="alert">
														<strong>{{ $message }}</strong>
													</span>
												@enderror
											</div>
											<div class="col-12">
												<label for="password" class="form-label">Mot de passe </label>
												<div class="input-group" id="show_hide_password">
													<input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" value="" required placeholder=" Entrez votre Mot de passe">
													@error('password')
														<span class="invalid-feedback" role="alert">
															<strong>{{ $message }}</strong>
														</span>
													@enderror
												</div>
											</div>
											
											
											<div class="col-12">
												<div class="d-grid">
													<button type="submit" class="btn btn-success"><i class="bx bxs-lock-open"></i>Connexion</button>
												</div>
											</div>
										</form>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!--end row-->
			</div>
		</div>
	</div>
	
	<!--end wrapper-->
	<!-- Bootstrap JS -->
	<script src="{{asset('assets/js/bootstrap.bundle.min.js')}}"></script>
	<!--plugins-->
	<script src="{{asset('assets/js/jquery.min.js')}}"></script>
	<script src="{{asset('assets/plugins/simplebar/js/simplebar.min.js')}}"></script>
	<script src="{{asset('assets/plugins/metismenu/js/metisMenu.min.js')}}"></script>
	<script src="{{asset('assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js')}}"></script>
	<!--Password show & hide js -->
	
	<!--app JS-->
	<script src="{{asset('assets/js/app.js')}}"></script>
</body>

</html>