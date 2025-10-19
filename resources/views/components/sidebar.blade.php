<style>
    /* Thin, minimal scrollbar (works in Chrome/Edge/Safari + Firefox) */
    .thin-scrollbar {
        /* Firefox */
        scrollbar-width: thin;
        /* auto | thin | none */
        scrollbar-color: #6b7280 transparent;
        /* thumb | track */
    }

    /* Chrome, Safari, Edge */
    .thin-scrollbar::-webkit-scrollbar {
        width: 4px;
        /* make it a thin line; try 2px if you want ultra-thin */
        height: 4px;
        /* for horizontal scrollbars if any */
    }

    .thin-scrollbar::-webkit-scrollbar-track {
        background: transparent;
        /* keep track invisible */
    }

    .thin-scrollbar::-webkit-scrollbar-thumb {
        background: #6b7280;
        /* gray-500 */
        border-radius: 9999px;
        /* pill/rounded */
    }

    .thin-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #9ca3af;
        /* a bit lighter on hover (gray-400) */
    }
</style>


<div class="fixed top-0 left-0 w-[20%] h-screen bg-[#1E2023] p-5 text-white flex flex-col">
    <!-- Logo -->
    <div>
        <img src="{{ asset('icons/dashboard-logo.png') }}" alt="">
    </div>

    <!-- Menu Items -->
    <div class="mt-8 flex flex-col space-y-1 overflow-y-auto thin-scrollbar flex-1 pr-1">
        <div class="flex flex-col space-y-1 flex-1 pr-1 whitespace-nowrap">

            @php
            $position = auth()->user()->position ?? null;
            @endphp

            {{-- admin --}}
            @if ($position === 'admin')
            <a href="{{ route('admin.dashboard') }}" class="flex gap-2 items-center hover:bg-[#313235] p-2 rounded">
                <img src="{{ asset('icons/dashboard.png') }}" alt="">
                <p>Dashboard</p>
            </a>
            <a href="{{ route('employees') }}" class="flex gap-2 items-center hover:bg-[#313235] p-2 rounded">
                <img src="{{ asset('icons/people.png') }}" alt="">
                <p>Employees</p>
            </a>
            <a href="{{ route('projects') }}" class="flex gap-2 items-center hover:bg-[#313235] p-2 rounded">
                <img src="{{ asset('icons/dashboard.png') }}" alt="">
                <p>Projects</p>
            </a>
            <a href="{{ route('clients') }}" class="flex gap-2 items-center hover:bg-[#313235] p-2 rounded">
                <img src="{{ asset('icons/dashboard.png') }}" alt="">
                <p>Clients</p>
            </a>
            <a href="{{ route('equipments') }}" class="flex gap-2 items-center hover:bg-[#313235] p-2 rounded">
                <img src="{{ asset('icons/dashboard.png') }}" alt="">
                <p>Equipments</p>
            </a>
            <a href="{{ route('quantitation') }}" class="flex gap-2 items-center hover:bg-[#313235] p-2 rounded">
                <img src="{{ asset('icons/dashboard.png') }}" alt="">
                <p>Bill Of Quantities</p>
            </a>
            <a href="{{ route('documents') }}" class="flex gap-2 items-center hover:bg-[#313235] p-2 rounded">
                <img src="{{ asset('icons/dashboard.png') }}" alt="">
                <p>Documents</p>
            </a>
            <a href="#" class="flex gap-2 items-center hover:bg-[#313235] p-2 rounded">
                <img src="{{ asset('icons/dashboard.png') }}" alt="">
                <p>Reports</p>
            </a>

            {{-- supervisor --}}
            @elseif ($position === 'supervisor')
            <a href="{{ route('supervisor.dashboard') }}"
                class="flex gap-2 items-center hover:bg-[#313235] p-2 rounded">
                <img src="{{ asset('icons/dashboard.png') }}" alt="">
                <p>Dashboard</p>
            </a>
            <a href="{{ route('supervisor.projects') }}" class="flex gap-2 items-center hover:bg-[#313235] p-2 rounded">
                <img src="{{ asset('icons/dashboard.png') }}" alt="">
                <p>Projects</p>
            </a>
            <a href="{{ route('equipments') }}" class="flex gap-2 items-center hover:bg-[#313235] p-2 rounded">
                <img src="{{ asset('icons/dashboard.png') }}" alt="">
                <p>Equipments</p>
            </a>
            <a href="{{ route('quantitation') }}" class="flex gap-2 items-center hover:bg-[#313235] p-2 rounded">
                <img src="{{ asset('icons/dashboard.png') }}" alt="">
                <p>Bill Of Quantities</p>
            </a>
            <a href="{{ route('documents') }}" class="flex gap-2 items-center hover:bg-[#313235] p-2 rounded">
                <img src="{{ asset('icons/dashboard.png') }}" alt="">
                <p>Documents</p>
            </a>
            <a href="#" class="flex gap-2 items-center hover:bg-[#313235] p-2 rounded">
                <img src="{{ asset('icons/dashboard.png') }}" alt="">
                <p>Reports</p>
            </a>

            {{-- quality_supervisor --}}
            @elseif ($position === 'quality_supervisor')
            <a href="{{ route('quality_supervisor.dashboard') }}"
                class="flex gap-2 items-center hover:bg-[#313235] p-2 rounded">
                <img src="{{ asset('icons/dashboard.png') }}" alt="">
                <p>Dashboard</p>
            </a>
            <a href="{{ route('qualitysupervisor.projects') }}"
                class="flex gap-2 items-center hover:bg-[#313235] p-2 rounded">
                <img src="{{ asset('icons/dashboard.png') }}" alt="">
                <p>Projects</p>
            </a>
            <a href="{{ route('quantitation') }}" class="flex gap-2 items-center hover:bg-[#313235] p-2 rounded">
                <img src="{{ asset('icons/dashboard.png') }}" alt="">
                <p>Bill Of Quantities</p>
            </a>
            @endif


            <a href="{{ route('notification') }}" class="flex gap-2 items-center hover:bg-[#313235] p-2 rounded">
                <img src="{{ asset('icons/dashboard.png') }}" alt="">
                <p>Notifications</p>
            </a>
            <a href="{{ route('settings') }}" class="flex gap-2 items-center hover:bg-[#313235] p-2 rounded">
                <img src="{{ asset('icons/dashboard.png') }}" alt="">
                <p>Settings</p>
            </a>
            <a href="{{ route('support') }}" class="flex gap-2 items-center hover:bg-[#313235] p-2 rounded">
                <img src="{{ asset('icons/dashboard.png') }}" alt="">
                <p>Support</p>
            </a>
        </div>
        <!-- Logout Button -->
        <a href="{{ route('logout') }}" class="fixed bottom-0 flex gap-2 items-center p-2 hover:bg-[#2a2b2e] rounded">
            <img src="{{ asset('icons/Logout.png') }}" alt="">
            <p class="text-orange-500">Logout</p>
        </a>
    </div>
</div>
