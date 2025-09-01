@extends('layout.system-layout')

@section('system-layout')

<div class="border-b pb-5 border-gray-500">
    <div class="flex w-full gap-8">
        <!-- Admin Users -->
        <div class="p-4 w-1/4 bg-[#fef4ef] rounded-xl shadow hover:shadow-md transition cursor-pointer">
            <h3 class="text-sm font-semibold text-gray-700">Admin Users</h3>
            <p class="text-xs text-gray-500 mt-1">3 Members</p>
        </div>

        <!-- Surveyors -->
        <div class="p-4 w-1/4 bg-[#ededed] rounded-xl shadow hover:shadow-md transition cursor-pointer">
            <h3 class="text-sm font-semibold text-gray-700">Surveyors</h3>
            <p class="text-xs text-gray-500 mt-1">3 Members</p>
        </div>

        <!-- Quantity Supervisors -->
        <div class="p-4 w-1/4 bg-[#fef4ef] rounded-xl shadow hover:shadow-md transition cursor-pointer">
            <h3 class="text-sm font-semibold text-gray-700">Quantity Supervisors</h3>
            <p class="text-xs text-gray-500 mt-1">3 Members</p>
        </div>
        <div class="w-1/4 h-5 bg-transparent"></div>
    </div>
</div>
<div class="mt-8 flex w-full">
    <div class="w-1/3">
        <p class="text-lg font-semibold">Employee</p>
        <p class="text-gray-500 text-sm">View and manage employee</p>
    </div>
    <div class="w-2/3 flex gap-5 items-end justify-end">
        <div class="flex bg-transparent rounded-md px-4 gap-2 border h-fit py-1">
            <img class="w-5 h-5" src="{{ asset('icons/magnifier.svg') }}" alt="">
            <input type="text" class="w-full bg-transparent outline-none placeholder:text-gray-400"
                placeholder="Search employee name">
        </div>
        <button class="flex bg-transparent rounded-md px-4 gap-2 border h-fit py-1">
            <img class="w-5 h-5" src="{{ asset('icons/filter.png') }}" alt="">
            Filter
        </button>
        <button class="flex bg-transparent rounded-md px-4 gap-2 border h-fit py-1">
            <img class="w-5 h-5" src="{{ asset('icons/sort.png') }}" alt="">
            Sort
        </button>
        <a href="{{ route('employee.add') }}" class="flex bg-orange-500  rounded-md px-4 gap-2 border h-fit py-2 text-white">
            <img class="w-5 h-5" src="{{ asset('icons/Add User.png') }}" alt="">
            Add New Employee
        </a>
    </div>

</div>

@endsection
