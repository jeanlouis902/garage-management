@extends('templates.layout')

@section('content')
<h2>Listes de nos Techniciens</h2>
<table style>
 
  <tr>
    <th>Nom</th>
    <th>Prenoms</th>
    <th>Action</th>
  </tr>
  @foreach ($techniciens as $tech )
  <tr>
    <td>{{ $tech->nom  }}</td>
    <td>{{ $tech->prenom  }}</td>
    <td>
        <button type="button"><a href="{{ route('techniciens.show', ['technicien' =>$tech]) }}"><img src="{{ asset('assets/img/show-svgrepo-com.svg') }}" alt="" width="20px" height="20px">show</a>
</button>
        <a href="{{ route('techniciens.edit', ['technicien' =>$tech]) }}">edit</a>

        {{-- <form action="{{ route('tasks.destroy', $tech) }}" method="post" style="display: inline">
            @csrf
            @method('DELETE')
            <button type="submit" onclick="return confirm('delete this task ?')">Delete</button>
        </form> --}} 
    </td>
  </tr>
  @endforeach
  
</table>
     

@endsection