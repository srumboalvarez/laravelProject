@extends('layouts.app')
@vite(['resources/css/app.css', 'resources/js/app.js'])
@section('content')
    <div class="container m-5">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card shadow">
                    <div class="card-body">
                        <h4 class="mb-4 text-center">
                            {{isset($ticket) ? 'Editar Ticket' : 'Crear Ticket'}}
                        </h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
