@extends('templatess.app')

@section('content')
    <div class="w-75 d-block mx-auto my-5 p-4">
        <form method="POST" action="{{ route('admin.cinemas.store') }}">
        <h5 class="text-center my-3">Tambah Data Bioskop</h5>
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Nama bioskop:</label>
                <input type="text" class="form-control" id="name" name="name">
                @error('name')
                    <small class="text-danger">{{ $message }}></small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="location" class="form-label">lokasi :</label>
                <textarea id="location" cols="30" rows="5" class="form-control" name="location">
                    @error('location')
                        <small class="text-danger">{{ $message }}></small>
                    @enderror
                </textarea>
            </div>
            <button type="submit "="btn btn-primary">tambah data </button>
        </form>
    </div>
@endsection