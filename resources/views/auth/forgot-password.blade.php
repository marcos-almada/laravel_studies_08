@extends('layouts.main_layout')

@section('content')

<div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5 card p-5">
                <form action="{{ route('password.email') }}" method="post" novalidate>
                    @csrf
                    <p class="display-6 text-center">Recuperar Senha</p>
                    <div class="mb-3">
                        <label for="email">Indique seu email</label>
                        <input type="email" name="email" id="email" class="form-control">
                    </div>

                    <div class="mt-4 d-flex justify-content-between">
                        <div>
                            <a href="{{ route('login') }}">Retornar para login</a>
                        </div>
                        <div class="text-end">
                            <button type="submit" class="btn btn-secondary px-5">RECUPERAR SENHA</button>
                        </div>
                    </div>
                </form>

                {{-- email success message --}}
                @if (session('status') || $errors->any())
                    <div class="text-center mt-5">
                        <p>Se o email informado estiver cadastrado, você receberá um link para recuperar sua senha.</p>
                        <a href="{{ route('login') }}" class="btn btn-primary px-5">Retornar para login</a>

                    </div>
                @endif

            </div>
        </div>
    </div>

@endsection
