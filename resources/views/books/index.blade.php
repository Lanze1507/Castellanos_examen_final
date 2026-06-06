@extends('layouts.app')

@section('title', 'Catalogo de libros')

@section('content')
    <table>
        <thead>
            <tr>
                <th>Titulo</th>
                <th>Año</th>
                <th>Autor</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($books as $book)
                <tr>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->year }}</td>
                    <td>{{ $book->author->name }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">No hay libros.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
