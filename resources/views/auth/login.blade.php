{{-- <x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
--}}

@extends('frontend.layouts.master')

@section('content')

    <style>

        .auth-center{
        width:100%;
        min-height:60vh;
        display:flex;
        justify-content:center;
        align-items:center;
    }

        .form-modal {
        position: relative;
        width: 320px;
        background: #fff;
        border-radius: 14px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        padding-bottom: 18px;
        }

        .form-toggle {
        display: flex;
        width: 100%;
        margin-bottom: 22px;
        }

        .form-toggle button {
        width: 50%;
        padding: 18px 0;
        border: none;
        background: #fff;
        color: #222;
        font-size: 18px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s ease;
        }

        #login-toggle {
        background: var(--bs-primary);
        color: #fff;
        border-bottom-right-radius: 18px;
        }

        #signup-toggle {
        border-bottom-left-radius: 18px;
        }

        #login-form,
        #signup-form {
        width: 100%;
        padding: 0 16px;
        }

        #signup-form {
        display: none;
        }

        .form-modal form {
        display: flex;
        flex-direction: column;
        gap: 12px;
        }

        .form-modal input {
        width: 100%;
        border: none;
        outline: none;
        background: #e9e7e7;
        border-radius: 14px;
        padding: 16px 18px;
        font-size: 14px;
        color: #333;
        }

        .form-modal input::placeholder {
        color: #555;
        }

        .btnn {
        width: 100%;
        border: none;
        outline: none;
        padding: 15px;
        border-radius: 14px;
        background: var(--bs-primary);
        color: #fff;
        font-size: 16px;
        font-weight: 700;
        text-transform: capitalize;
        cursor: pointer;
        transition: 0.3s ease;
        }

        .btnn:hover {
        background: var(--bs-primary);
        }

        .form-modal p {
        font-size: 14px;
        color: #333;
        line-height: 1.4;
        margin-top: 4px;
        }

        .form-modal p a {
        color: var(--bs-primary);
        text-decoration: none;
        }

        .form-modal p a:hover {
        text-decoration: underline;
        }

        .form-modal hr {
        border: none;
        border-top: 1px solid #999;
        margin-top: 6px;
        }
    </style>

<div class="auth-center">
<div class="form-modal" >
    
    <div class="form-toggle">
        <button id="login-toggle" onclick="toggleLogin()">log in</button>
        <button id="signup-toggle" onclick="toggleSignup()">sign up</button>
    </div>

    <div id="login-form">
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <input  type="email" name="email" :value="{{ old('email') }}" placeholder="Enter email or username" required/>
            <x-input-error :messages="$errors->get('email')" class="text-danger mt-2" />

            <input type="password" name="password" required placeholder="Enter password"/>
            <x-input-error :messages="$errors->get('password')" class="text-danger mt-2" />
                
            <button type="submit" class="btnn login">login</button>
            {{-- <p><a href="javascript:void(0)">Forgotten account</a></p> --}}
            <hr/>

        </form>
    </div>

    <div id="signup-form">
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <input type="email" name="email" :value="old('email')" required placeholder="Enter your email"/>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />

            <input type="text" name="name" :value="old('name')" required placeholder="Choose username"/>
            <x-input-error :messages="$errors->get('name')" class="mt-2" />

            <input type="password"
                            name="password"
                            required placeholder="Create password"/>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />

            <input type="password"
                            name="password_confirmation"
                            required placeholder="Confirm password"/>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            
            <button type="submit" class="btnn signup">create account</button>
            {{-- <p>Clicking <strong>create account</strong> means that you are agree to our <a href="javascript:void(0)">terms of services</a>.</p> --}}
            <hr/>
        
        </form>
    </div>

</div>
</div>

    <script>
        function toggleSignup(){
    document.getElementById("login-toggle").style.backgroundColor="#fff";
    document.getElementById("login-toggle").style.color="#222";
    document.getElementById("signup-toggle").style.backgroundColor="var(--bs-primary)";
    document.getElementById("signup-toggle").style.color="#fff";
    document.getElementById("login-form").style.display="none";
    document.getElementById("signup-form").style.display="block";
}

function toggleLogin(){
    document.getElementById("login-toggle").style.backgroundColor="var(--bs-primary)";
    document.getElementById("login-toggle").style.color="#fff";
    document.getElementById("signup-toggle").style.backgroundColor="#fff";
    document.getElementById("signup-toggle").style.color="#222";
    document.getElementById("signup-form").style.display="none";
    document.getElementById("login-form").style.display="block";
}

    </script>

    

@endsection