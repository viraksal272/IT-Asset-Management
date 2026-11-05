@extends('layouts.guest') <!-- Extends your master layout -->

@section('content')
        <div class="w-screen h-screen flex flex-col justify-center items-center">
            <div class="w-75 flex flex-col justify-center items-center rounded-xl shadow 2xl shadow-gray-500 py-8 px-0 gap-10">
                <div class="font-bold text-2xl">IT Asset Management</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('login') }}" class="w-full flex flex-col justify-center items-center">
                        @csrf
                        
                        <div class="mb-3">
                            @error('username')
                            <p class="text-red-500">{{ $message }}</p>
                            @enderror
                            <label for="username">Username</label>
                            <input type="text" name="username" id="username" class="border rounded-lg bg-gray-100" value="{{ old('username') }}" required autofocus>
                            
                        </div>

                        <div class="mb-3">
                            <label for="password">Password</label>
                            <input type="password" name="password" id="password" class="border rounded-lg bg-gray-100" required>
                            @error('password')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <button type="submit" class="p-3 mt-3 bg-blue-400 rounded-lg text-white font-bold hover:bg-blue-500">Log In</button>
                    </form>
                </div>
            </div>
        </div>
@endsection