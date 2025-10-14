@extends('layout.system-layout')

@section('system-layout')

<div class="flex gap-8 justify-between">
    <div class="mr-10 flex gap-8">
        <div class="pb-2 border-b border-gray-300 pr-16 pl-2 flex items-center">
            <a href="{{ route('quantitation') }}" class="font-semibold text-sm w-fit h-fit">Back</a>
        </div>

        <div class="flex flex-col">
            <label for="" class="text-lg text-orange-500 font-semibold">{{$project->project_name}}</label>
        </div>

    </div>

    <div class="flex gap-8">
        <button
            class="flex items-center bg-orange-500 rounded-md px-4 gap-2 border h-fit py-2 text-white justify-center">
            <img class="w-5 h-5" src="{{ asset('icons/boq.png') }}" alt="">
            <span>Add New BOQ</span>
        </button>
    </div>
</div>

<div class="mt-2">
    <h2>Budget Plan</h2>
</div>

@endsection
