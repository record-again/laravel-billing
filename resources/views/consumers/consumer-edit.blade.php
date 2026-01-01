@extends('layouts.app', ['title' => $title])
@section('content')
    <div class="row">
        <div class="col mb-4">
            <h2>{{ $title }}</h2>
        </div>
    </div>
    <div class="row">
        @if (Session::has('success'))
        <div class="block mt-2 mb-4 p-2 rounded bg-success text-white">
            {{ Session::get('success') }}
        </div>
        @endif
    </div>
    <div class="row">
        <form action="{{ Route('consumers.update') }}" method="POST">
            @method('put')
            @csrf
            <div class="col">
                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="hidden" name="id" value="{{ $user->id }}" />
                    <input type="text" class="form-control" name="name" id="name" value="{{ $user->name }}">
                    @error('name')
                        <div class="block mt-2 mb-4 p-2 rounded bg-danger text-white">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="text" class="form-control" name="email" id="email" value="{{ $user->email }}">
                    @error('email')
                        <div class="block mt-2 mb-4 p-2 rounded bg-danger text-white">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" name="password" id="password">
                </div>
                <div class="mb-3">
                    <label for="address" class="form-label">Address</label>
                    <textarea class="form-control" name="address" rows="5">{{ $user->address }}</textarea>
                </div>
                
                <div class="row mb-3">
                    <div class="col text-start">
                        <a href="{{ Route('consumers') }}" class="btn btn-warning">BACK</a>
                    </div>
                    <div class="col text-end">
                        <button type="submit" class="btn btn-primary">UPDATE</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection