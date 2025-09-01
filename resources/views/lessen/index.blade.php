
@extends('layouts.app')

@section('content')
    <h1>Alle lessen</h1>
    <ul>
        @foreach($lessen as $les)
            <li>{{ $les->naam }} - {{ $les->starttijd }}</li>
        @endforeach
    </ul>
@endsection
