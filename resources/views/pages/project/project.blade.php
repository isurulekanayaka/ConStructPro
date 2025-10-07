@extends('layout.system-layout')

@section('system-layout')

<div class="flex justify-between items-center">
    <div>
        <p class="text-lg font-semibold">Projects</p>
        <p class="text-gray-500 text-sm">View and manage projects</p>
    </div>
    <div>
        <a href="{{ route('project.add') }}"
            class="flex bg-orange-500  rounded-md px-4 gap-2 border h-fit py-2 text-white">
            <img class="w-5 h-5" src="{{ asset('icons/Add User.png') }}" alt="">
            Add New Project
        </a>
    </div>
</div>

@endsection
