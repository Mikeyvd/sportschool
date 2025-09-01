@extends('layouts.app')

@section('content')
    <h1>Mijn reserveringen</h1>
    <ul>
        @foreach($reservering as $res)
            <li>{{ $res->les_id }} op {{ $res->datum }}</li>
        @endforeach
    </ul>
@endsection
