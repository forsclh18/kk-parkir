@extends('layouts.master')
@section('title', 'register')
@section('content')

    <div class="main-wrapper login-body">
        <div class="login-wrapper">
            <div class="container">
                <img class="img-fluid logo-dark mb-2" src="assets/img/pria_solo_itu.jpg" alt="Logo">
                <div class="loginbox">
                    <div class="login-right">
                        <div class="login-right-wrap">
                            <h1>Register</h1>
                            <p class="account-subtitle">Access to our dashboard</p>

                            <form action="{{ route('register.store') }}" method="POST">
                                @csrf
                                <div class="form-group">
                                    <label for="Nama_lengkap" class="form-control-label">Name</label>
                                    <input id="nama_lengkap" name="nama_lengkap" class="form-control" type="text">
                                </div>
                                <div class="form-group">
                                    <label for="Username" class="form-control-label">Username</label>
                                    <input id="username" name="username" class="form-control" type="text">
                                </div>
                        
                                <div class="form-group">
                                    <label for="Password" class="form-control-label">Password</label>
                                    <input id="password" name="password" class="form-control" type="text">
                                </div>
                                
                                <div class="form-group mb-0">
                                    <button class="btn btn-lg btn-block btn-primary w-100" type="submit">Register</button>
                                </div>
                            </form>

                            <div class="login-or">
                                <span class="or-line"></span>
                                <span class="span-or">or</span>
                            </div>

                            <div class="social-login">
                                <span>Register with</span>
                                <a href="#" class="facebook"><i class="fab fa-facebook-f"></i></a><a href="#"
                                    class="google"><i class="fab fa-google"></i></a>
                            </div>

                            <div class="text-center dont-have">Already have an account? <a href="login.html">Login</a></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
