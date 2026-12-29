@extends('layouts.auth')

@section('title') Create Account @endsection

@section('auth-content')
   <form method="POST" class="mt-14 space-y-5" novalidate action="{{ route('register.store') }}">
      {{-- Cuando NO indicamos atributo 'action' se envia a la misma URL, pero es buena practica --}}
      <div class="space-y-2">
         <label class="font-bold text-2xl block" for="name">Name</label>
   
         <input
            id="name"
            type="text"
            placeholder="Your Name"
            class="w-full border border-gray-300 p-3 rounded-lg"
            name="name" 
            value="{{ old('name') }}"  
         />
      </div>

      {{-- Recuperar los mensajes de error del servidor (RegisterController.php) --}}
      @error('name')
         <p class="text-red-600"> {{ $message }} </p>
      @enderror
   
      <div class="space-y-2">
         <label class="font-bold text-2xl block" for="email">Email</label>
   
         <input
            id="email"
            type="email"
            placeholder="Email of Registration"
            class="w-full border border-gray-300 p-3 rounded-lg"
            name="email" 
            value="{{ old('email') }}"  
         />
      </div>

      {{-- Recuperar los mensajes de error del servidor (RegisterController.php) --}}
      @error('email')
         <p class="text-red-600"> {{ $message }} </p>
      @enderror
   
      <div class="space-y-2">
         <label class="font-bold text-2xl block">Password</label>
   
         <input
            type="password"
            placeholder="password of Registration"
            class="w-full border border-gray-300 p-3 rounded-lg"
            name="password"
         />
      </div>

      {{-- Recuperar los mensajes de error del servidor (RegisterController.php) --}}
      @error('password')
         <p class="text-red-600"> {{ $message }} </p>
      @enderror
   
      <div class="space-y-2">
         <label class="font-bold text-2xl block" for="password_confirmation">Password Repeat</label>
   
         <input
            type="password"
            placeholder="Repeat password"
            class="w-full border border-gray-300 p-3 rounded-lg"
            name="password_confirmation" 
         />
      </div>
   
      <input
         type="submit"
         value='Register'
         class="bg-purple-950 hover:bg-purple-800 w-full p-3 rounded-lg text-white font-bold  text-xl cursor-pointer" 
      />
   </form>
@endsection