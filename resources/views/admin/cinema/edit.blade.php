@extends('templatess.app')

@section('content')
    <div class="w-75 d-block mx-auto my-5 p-4">
        <form method="POST" action="{{ route('admin.cinemas.update', $cinema['id']) }}">
        <h5 class="text-center my-3">Edit data bioskop</h5>
            @csrf
            {{-- ubah method="post " jadi put --}}
            @method('PUT')
            <div class="mb-3">
                <label for="name" class="form-label">Nama bioskop:</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ $cinema['name'] }}">
                @error('name')
                    <small class="text-danger">{{ $message }}></small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="location" class="form-label">lokasi :</label>
                <textarea id="location" cols="30" rows="5" class="form-control" name="location">{{ $cinema['location'] }}</textarea>
                    @error('location')
                    <small class="text-danger">{{ $message }}></small>
                    @enderror
            </div>
            <button type="submit " class="btn btn-primary">tambah data </button>
        </form>
    </div>
@endsection