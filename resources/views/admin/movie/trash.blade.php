@extends('templatess.app')
@section('content')
    <div class="container my-5">
        <div class="d-flex justify-content-end">
            <a href="{{route('admin.movies.index')}}" class="btn btn-success">Kembali</a>
        </div>
        @if (Session::get('success'))
            <div class="alert alert-success">{{Session::get('success')}}</div>
        @endif
        @if (Session::get('error'))
        <div class="alert alert-danger">{{ Session::get('error') }}</div>
        @endif
        <h5 class="mb-3">Data Film</h5>
        <table class="table table-bordered">
            <tr class="text-center">
                <th>#</th>
                <th>Poster</th>
                <th>Judul Film</th>
                <th>Aksi</th>
            </tr>
            @foreach ($movieTrash as $key => $movie)
            <tr class="text-center">
                <th>{{ $key + 1 }}</th>
                {{--Asset() : Memanggil folder public --}}
                <th>
                    <img src="{{asset('storage/' . $movie['poster'])}}" width="120" alt="">
                </th>
                <th>{{ $movie->movie }}</th>
                <td class="d-flex">
                    <form action="{{ route('admin.movies.restore', $movie->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                    <button class="btn btn-danger ms-2">Kembalikan</button>
                    </form>
                    <form action="{{ route('admin.movies.delete_Permanent', $movie->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                    <button class="btn btn-danger ms-2">Hapus Permanen</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </table>
    </div>
@endsection