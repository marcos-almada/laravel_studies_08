@extends('layouts.main_layout')

@section('content')

<div class="container mt-5">
    <div class="row">
        <div class="col">

            <p class="display-6 text-info">Esta pagina esta acessivel a usuários
                autenticados e não autenticados.
            </p>

            <hr>

            @auth
                <p class="display-6 text-success">Este texto so vai ser apresentado a usuários logados</p>
            @endauth

            @guest
                <p class="display-6 text-danger">Este texto so vai ser apresentado a usuários não logados</p>
            @endguest

            <p>OU DE OUTRA FORMA:</p>

            @auth()
                <p class="display-6 text-success">Este texto so vai ser apresentado a usuários logados</p>
            @else
                <p class="display-6 text-danger">Este texto so vai ser apresentado a usuários não logados</p>
            @endauth


        </div>
    </div>
</div>

@endsection
