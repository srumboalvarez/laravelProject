@extends('layouts.app')
@vite(['resources/css/app.css', 'resources/js/app.js'])
@section('content')
    <div class="container m-5">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card shadow">
                    <div class="card-body">
                        <h4 class="mb-4 text-center">Nou comentari</h4>

                        <form method="POST" action="{{route('comentaris.store')}}">
                            @csrf
                            <input type="hidden" name="ticket_id" value="{{$ticket->id}}">
                            <div class="mb-3">
                                <label class="form-label">Autor</label>
                                <select name="autor_id" class="form-select">
                                    <option>-- Selecciona l'autor del ticket --</option>
                                    @foreach($devs as $dev)
                                        <option value="{{ $dev->id }}" {{(int) old('autor_id', $ticket->creador_id ?? 0) === $dev->id ? 'selected' : ''}}>
                                            {{$dev->name}}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Text</label>
                                <input name="text" type="text" class="form-control ">
                            </div>
                            <button type="submit" class="btn btn-primary">
                                Guardar
                            </button>
                            <a href="{{ route('tickets.show', $ticket) }}" class="btn btn-danger">Cancel·lar</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
