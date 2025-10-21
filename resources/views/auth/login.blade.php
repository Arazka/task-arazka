@extends('layouts.app')

@section('content')
    <div class="container-sm d-flex justify-content-center align-items-center" style="height: 100vh;">
        <form action="{{ route('login.store') }}" method="POST" class="border rounded-4 p-4 w-100" style="max-width: 400px;">
            @csrf
            <div class="mb-4 text-center">
                <h3>Login</h3>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email address</label>
                <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}"
                    required>
                @error('email')
                    <span class="text-danger">
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" value="{{ old('password') }}"
                    required>
                @error('password')
                    <span class="text-danger">
                        {{ $message }}
                    </span>
                @enderror
            </div>


            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </form>
    </div>
@endsection
