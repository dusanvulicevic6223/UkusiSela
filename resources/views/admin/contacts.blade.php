@extends('adminlte::page')

@section('title', 'Contacts')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Contacts</h1>
    </div>
@endsection

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="thead-light">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Last Name</th>
                    <th>Email</th>
                    <th>Message</th>
                </tr>
                </thead>
                <tbody>
                @foreach($contacts as $c)
                    <tr>
                        <td>{{$c->id}}</td>
                        <td>{{ $c->name }}</td>
                        <td>{{ $c->lastname ?? '—' }}</td>
                        <td>{{ $c->email }}</td>
                        <td>{{$c->message}}</td>
                </tbody>
                @endforeach
            </table>
        </div>
    </div>
@endsection
