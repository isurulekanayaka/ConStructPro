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

<div class="mt-8 flex w-full">
    <div class="w-1/3">
        <p class="text-lg font-semibold text-orange-500">Completed Projects</p>
    </div>
    <div class="w-2/3 flex gap-5 items-end justify-end">
        <form method="GET" action="{{ route('projects') }}"
            class="flex items-center bg-transparent rounded-md px-4 gap-2 border h-fit py-1">
            @csrf
            <img class="w-5 h-5" src="{{ asset('icons/magnifier.svg') }}" alt="">
            <input type="text" name="complete_search"
                class="w-full bg-transparent outline-none placeholder:text-gray-400" placeholder="Search projects"
                value="{{ $searchComplete ?? '' }}">
            <button class="flex bg-transparent rounded-md px-4 gap-2 border">
                <img class="w-5 h-5" src="{{ asset('icons/filter.png') }}" alt="">
                Filter
            </button>
        </form>

        @php
        $currentSort = request('sort', 'desc'); // default desc
        $newSort = $currentSort === 'asc' ? 'desc' : 'asc';
        @endphp

        <a href="{{ route('projects', array_merge(request()->all(), ['sort' => $newSort])) }}"
            class="flex items-center bg-transparent rounded-md px-4 gap-2 border h-fit py-1">
            <img class="w-5 h-5 rotate-{{ $currentSort === 'asc' ? '180' : '0' }}" src="{{ asset('icons/sort.png') }}"
                alt="">
            Sort
        </a>
    </div>
</div>
<table class="mt-5 w-full border-collapse border">
    <thead class="bg-gray-100 border-b">
        <tr>
            <th class="px-4 py-2 text-left">ID</th>
            <th class="px-4 py-2 text-left"> Name</th>
            <th class="px-4 py-2 text-center">Action</th>
        </tr>
    </thead>
    <tbody>
        @forelse($completes as $complete)
        <tr class="border-b hover:bg-gray-50">
            <!-- Profile -->

            <!-- ID -->
            <td class="px-4 py-2 font-medium">
                {{ $complete->id }}
            </td>

            <!-- Full Name -->
            <td class="px-4 py-2">
                {{ $complete->project_name }}
            </td>

            <!-- Action -->
            <td class="px-4 py-2 text-center">
                <a href="#" class="text-blue-600 hover:underline">View</a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="px-4 py-4 text-center text-gray-500">
                No employees found.
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

<div class="mt-8 flex w-full">
    <div class="w-1/3">
        <p class="text-lg font-semibold text-green-500">Ongoing Projects</p>
    </div>
    <div class="w-2/3 flex gap-5 items-end justify-end">
        <form method="GET" action="{{ route('projects') }}"
            class="flex items-center bg-transparent rounded-md px-4 gap-2 border h-fit py-1">
            @csrf
            <img class="w-5 h-5" src="{{ asset('icons/magnifier.svg') }}" alt="">
            <input type="text" name="ongoing_search"
                class="w-full bg-transparent outline-none placeholder:text-gray-400" placeholder="Search projects"
                value="{{ $searchOngoing ?? '' }}">
            <button class="flex bg-transparent rounded-md px-4 gap-2 border">
                <img class="w-5 h-5" src="{{ asset('icons/filter.png') }}" alt="">
                Filter
            </button>
        </form>

        @php
        $currentSort = request('sort', 'desc'); // default desc
        $newSort = $currentSort === 'asc' ? 'desc' : 'asc';
        @endphp

        <a href="{{ route('projects', array_merge(request()->all(), ['sort' => $newSort])) }}"
            class="flex items-center bg-transparent rounded-md px-4 gap-2 border h-fit py-1">
            <img class="w-5 h-5 rotate-{{ $currentSort === 'asc' ? '180' : '0' }}" src="{{ asset('icons/sort.png') }}"
                alt="">
            Sort
        </a>
    </div>
</div>
<table class="mt-5 w-full border-collapse border">
    <thead class="bg-gray-100 border-b">
        <tr>
            <th class="px-4 py-2 text-left">ID</th>
            <th class="px-4 py-2 text-left"> Name</th>
            <th class="px-4 py-2 text-center">Action</th>
        </tr>
    </thead>
    <tbody>
        @forelse($ongoing as $ongoing)
        <tr class="border-b hover:bg-gray-50">
            <!-- Profile -->

            <!-- ID -->
            <td class="px-4 py-2 font-medium">
                {{ $ongoing->id }}
            </td>

            <!-- Full Name -->
            <td class="px-4 py-2">
                {{ $ongoing->project_name }}
            </td>

            <!-- Action -->
            <td class="px-4 py-2 text-center">
                <a href="#" class="text-blue-600 hover:underline">View</a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="px-4 py-4 text-center text-gray-500">
                No employees found.
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

<div class="mt-8 flex w-full">
    <div class="w-1/3">
        <p class="text-lg font-semibold text-red-500">Overdue Projects</p>
    </div>
    <div class="w-2/3 flex gap-5 items-end justify-end">
        <form method="GET" action="{{ route('projects') }}"
            class="flex items-center bg-transparent rounded-md px-4 gap-2 border h-fit py-1">
            @csrf
            <img class="w-5 h-5" src="{{ asset('icons/magnifier.svg') }}" alt="">
            <input type="text" name="overdue_search"
                class="w-full bg-transparent outline-none placeholder:text-gray-400" placeholder="Search projects"
                value="{{ $searchOverdue ?? '' }}">
            <button class="flex bg-transparent rounded-md px-4 gap-2 border">
                <img class="w-5 h-5" src="{{ asset('icons/filter.png') }}" alt="">
                Filter
            </button>
        </form>

        @php
        $currentSort = request('sort', 'desc'); // default desc
        $newSort = $currentSort === 'asc' ? 'desc' : 'asc';
        @endphp

        <a href="{{ route('projects', array_merge(request()->all(), ['sort' => $newSort])) }}"
            class="flex items-center bg-transparent rounded-md px-4 gap-2 border h-fit py-1">
            <img class="w-5 h-5 rotate-{{ $currentSort === 'asc' ? '180' : '0' }}" src="{{ asset('icons/sort.png') }}"
                alt="">
            Sort
        </a>
    </div>
</div>
<table class="mt-5 w-full border-collapse border">
    <thead class="bg-gray-100 border-b">
        <tr>
            <th class="px-4 py-2 text-left">ID</th>
            <th class="px-4 py-2 text-left"> Name</th>
            <th class="px-4 py-2 text-center">Action</th>
        </tr>
    </thead>
    <tbody>
        @forelse($overdue as $overdue)
        <tr class="border-b hover:bg-gray-50">
            <!-- Profile -->

            <!-- ID -->
            <td class="px-4 py-2 font-medium">
                {{ $overdue->id }}
            </td>

            <!-- Full Name -->
            <td class="px-4 py-2">
                {{ $overdue->project_name }}
            </td>

            <!-- Action -->
            <td class="px-4 py-2 text-center">
                <a href="#" class="text-blue-600 hover:underline">View</a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="px-4 py-4 text-center text-gray-500">
                No employees found.
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

@endsection
