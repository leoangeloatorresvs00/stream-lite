@extends('layouts.app')

@section("content")
    <div class="max-w-md sm:max-w-2xl md:max-w-3xl lg:max-w-5xl xl:max-w-7xl mx-auto px-4 py-2 mt-16">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5 p-10">
            @for ($i = 0; $i < 8; $i++)
                <livewire:video-card />
            @endfor
        </div>
    </div>
@endsection
        
   