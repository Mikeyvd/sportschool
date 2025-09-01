<!-- resources/views/rooster/index.blade.php -->
@extends('layouts.app')

@section('content')
<h1>Mijn Rooster</h1>

<table border="1" cellpadding="10">
    <thead>
        <tr>
            <th>Datum</th>
            <th>Les</th>
            <th>Starttijd</th>
            <th>Eindtijd</th>
            <th>Instructeur</th>
            <th>Actie</th>
        </tr>
    </thead>
    <tbody>
        @foreach($lessen as $les)
        <tr>
            <td>{{ $les->datum }}</td>
            <td>{{ $les->naam }}</td>
            <td>{{ $les->starttijd }}</td>
            <td>{{ $les->eindtijd ?? '-' }}</td>
            <td>{{ $les->instructeur ?? '-' }}</td>
            <td>
                <form action="" method="POST">
                    @csrf
                    <input type="hidden" name="les_id" value="{{ $les->id }}">
                    <button type="submit">Reserveren</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
