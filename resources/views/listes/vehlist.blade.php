@extends('templates.layout')

@section('content')
<h2>Listes des Vehicules</h2>
<table style="font-family: arial, sans-serif; border-collapse: collapse; width: 100%;">
 
 <tr style="tr:nth-child(even) {background-color: #dddddd;}">
    <th style="border: 1px solid #dddddd; text-align: left; padding: 8px;">Marque</th>
    <th style="border: 1px solid #dddddd; text-align: left; padding: 8px;">Modèle</th>
    <th style="border: 1px solid #dddddd; text-align: left; padding: 8px;">Immatriculation</th>
    <th style="border: 1px solid #dddddd; text-align: left; padding: 8px;">Action</th>
  </tr>
  @foreach ($vehicules as $veh )
  <tr style=" background-color: #dddddd; ">
    <td>{{ $veh->marque  }}</td>
    <td>{{ $veh->modele  }}</td>
    <td>{{ $veh->immatriculation  }}</td>
    <td>
        <button type="button"><a href="{{ route('vehdetail', ['vehicule' =>$veh]) }}"><img src="{{ asset('assets/img/show-svgrepo-com.svg') }}" alt="" width="20px" height="20px">show</a>
</button>
        {{-- <img src="{{ asset('assets/img/show-svgrepo-com.svg') }}" alt="" width="10px" height="10px"> --}}
        {{-- <a href="{{ route('vehdetail', ['vehicule' =>$veh]) }}">show</a> --}}

        {{-- <a href="{{ route('tasks.edit', ['task' =>$tech]) }}">edit</a>

        <form action="{{ route('tasks.destroy', $tech) }}" method="post" style="display: inline">
            @csrf
            @method('DELETE')
            <button type="submit" onclick="return confirm('delete this task ?')">Delete</button>
        </form> --}}
    </td>
  </tr>
  @endforeach
  
</table>
     

@endsection