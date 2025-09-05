@extends('layouts.app')

@section('content')
<div class="container">




@if(Session::has('mensaje'))
<div class="alert alert-success alert-dismissible " role="alert">
{{Session::get('mensaje')}}
<button typeP="button" class="btn-close" data-bs-dismiss="alert" aria-label="close"></button>
</div>
@endif

<a href="{{ url('/empleado/create') }}" class="btn btn-primary">Crear Empleado</a>
<br>
<br>
<table class="table table-light">
    <thead class="thead-light">
        <tr>
            <th></th>
            <th>Nombre</th><br>
            <th>ApellidoPaterno</th><br>
            <th>ApellidoMaterno</th>
            <th>Correo</th>
            <th>Foto</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($empleados as $empleado)
        <tr>
            <td></td>
            <td>{{$empleado-> nombre}}</td>
            <td>{{$empleado-> ApellidoPaterno}}</td>
            <td>{{$empleado-> ApellidoMaterno}}</td>
            <td>{{$empleado-> correo}}
            <td>
            <img class="img-thumbnail img-fluid" src="{{ asset('storage'.'/'.$empleado->foto) }}" width="100" alt="">
            </td>
            <td>
                <a href="{{ url('/empleado/'.$empleado->id.'/edit')}}" class="btn btn-warning">
                Editar 
                </a>
                <form action="{{ url('/empleado/'.$empleado->id) }}"method="POST" class="d-inline">
                @csrf
                {{method_field('DELETE')}} 
                <input class="btn btn-danger" type="submit" onclick="return confirm('¿Estas seguro de que deseas eliminar a este empleado?');" value="Borrar"></button>
                </form> 
                 </td>
        </tr>
        @endforeach
    </tbody>
</table>
{!! $empleados->links() !!}
</div>
@endsection