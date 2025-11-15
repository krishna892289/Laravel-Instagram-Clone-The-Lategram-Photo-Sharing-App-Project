@extends('layout')
@section('hero')
    <div class="bg-light d-flex align-items-center justify-content-center vh-100">
        <div class="container">
            <div class="row justify-content-center align-items-center">
                <div class="col-md-6 d-none d-md-block text-center">
                    <img src="{{ asset('logo.png') }}" alt="Instagram preview" class="img-fluid rounded-3 shadow-sm" />
                </div>

                <div class="col-md-4 col-sm-8 col-10">
                    <div class="border rounded-3 p-4 bg-white">
                        <h1 style="font-family: 'Lobster', cursive;" class="text-center fw-bold mb-4">Lategram</h1>
                        <div class="text-center mb-3">
                            <a href="#" class="text-decoration-none fw-semibold text-primary">
                                Log in with Facebook
                            </a>
                        </div>
                        <div class="text-center text-secondary mb-3">OR</div>

                        <form method="POST" action="{{ route('register') }}">
                            @csrf
                            <div class="mb-3">
                                <input type="text" name="email" class="form-control" placeholder="Email" />
                            </div>

                            <div class="mb-3">
                                <input type="password" name="password" class="form-control" placeholder="Password" />
                            </div>
                            <div class="mb-3">
                                <input type="text" name="name" class="form-control" placeholder="Full Name" />
                            </div>
                            <div class="mb-3">
                                <input type="text" name="username" class="form-control" placeholder="Username" />
                            </div>


                            <button type="submit" class="btn btn-primary w-100 fw-semibold mb-3">
                                Sign Up
                            </button>
                        </form>
                    </div>

                    <div class="border rounded-3 mt-3 p-3 text-center bg-white">
                        <span class="text-secondary">Have an account</span>
                        <a href="{{ route('home') }}" class="text-primary text-decoration-none fw-semibold">Login</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
