@extends('layout.system-layout')

@section('system-layout')

<div class="flex gap-8 justify-between">
    <div class="mr-10 flex gap-8">
        <div class="pb-2 border-b border-gray-300 pr-16 pl-2 flex items-center">
            <a href="{{ route('projects') }}" class="font-semibold text-sm w-fit h-fit">Back</a>
        </div>

        <div class="flex flex-col">
            <label for="" class="text-lg text-orange-500 font-semibold">Project - {{$project->project_name}}</label>
            <label class="text-sm text-black">
                Building a {{ $project->project_size }} {{ $project->project_type }} for the client.
            </label>
        </div>

    </div>

    <div class="flex gap-8">
        <!-- Invoice Link -->
        <a href="#"
            class="flex items-center bg-black rounded-md px-4 gap-2 border h-fit py-2 text-white justify-center">
            <img class="w-4 h-4" src="{{ asset('icons/invoice.png') }}" alt="">
            <span>Invoice</span>
        </a>

        <!-- Add Project Link -->
        <a href="{{ route('project.add') }}"
            class="flex items-center bg-orange-500 rounded-md px-4 gap-2 border h-fit py-2 text-white justify-center">
            <img class="w-5 h-5" src="{{ asset('icons/Add User.png') }}" alt="">
            <span>Add New Project</span>
        </a>
    </div>
</div>

<div class="flex gap-5 mt-5">
    <div class="w-1/2 bg-slate-200 p-4 rounded-lg">
        <p class="font-semibold mb-4 text-lg">Project Details</p>
        <div class="grid grid-cols-3 gap-4">
            <div class="flex flex-col">
                <span class="font-semibold">Project ID:</span>
                <span>{{ $project->project_id }}</span>
            </div>
            <div class="flex flex-col">
                <span class="font-semibold">Client Name:</span>
                <span>{{ $project->client->f_name }}</span>
            </div>
            <div class="flex flex-col">
                <span class="font-semibold">Project Type:</span>
                <span>{{ $project->project_type }}</span>
            </div>
            <div class="flex flex-col">
                <span class="font-semibold">Project Size:</span>
                <span>{{ $project->project_size }}</span>
            </div>
            <div class="flex flex-col col-span-2">
                <span class="font-semibold">Project Location:</span>
                <span>{{ $project->project_location }}</span>
            </div>
        </div>
    </div>

    <div class="flex w-1/2 gap-5">
        <!-- Budget Plan -->
        <div class="w-1/2 bg-slate-200 p-4 rounded-lg">
            <p class="font-semibold mb-4 text-lg">Budget Plan</p>
            <div class="flex flex-col gap-3">
                <div class="flex justify-between">
                    <span class="font-medium">Contract Value:</span>
                    <span>{{ number_format($project->contract_value, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="font-medium">Estimated Value:</span>
                    <span>{{ number_format($project->estimated_value ?? 0, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="font-medium">Actual Budget:</span>
                    <span>{{ number_format($project->actual_budget ?? 0, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="font-medium">Revenue:</span>
                    <span>{{ number_format($project->revenue ?? 0, 2) }}</span>
                </div>
            </div>
        </div>

        <!-- Project Dates & Work -->
        <div class="w-1/2 bg-slate-200 p-4 rounded-lg">
            <p class="font-semibold mb-2 text-lg">Project Timeline</p>
            <div class="flex justify-between border-b ">
                <div class="flex flex-col gap-2">
                    <div class="flex flex-col">
                        <span class="font-medium">Start Date:</span>
                        <span>{{ \Carbon\Carbon::parse($project->start_date)->format('d-m-Y') }}</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-medium">Finish Date:</span>
                        <span>{{ \Carbon\Carbon::parse($project->finish_date)->format('d-m-Y') }}</span>
                    </div>
                </div>
                <div class="flex flex-col items-end justify-center">
                    <span class="font-medium">Remaining Days</span>
                    @php
                    $remainingDays = \Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($project->finish_date),
                    false);
                    @endphp
                    <p>
                        <span class="text-2xl text-orange-500">{{ $remainingDays > 0 ? $remainingDays : 0 }}</span>
                        <span>Day(s)</span>
                    </p>
                </div>
            </div>

            <div class="mt-2">
                <span class="font-medium">Total Worked Hours:</span>
                @php
                // Example calculation: remaining days * 10 (replace with actual logic)
                $workedHours = ($project->total_worked_days ?? 0) * 10;
                @endphp
                <span class="text-orange-500">{{ $workedHours }}</span> hrs
            </div>
        </div>
    </div>


</div>

<div class="flex gap-5 mt-5">
    <div class="flex w-1/2 gap-5">
        <div class="w-[40%] bg-slate-200 p-4 rounded-lg">
            <p class="font-semibold mb-4 text-lg">Documents</p>

            @php
            $maxDisplay = 3;
            $totalDocs = $project->documents->count();
            @endphp

            @forelse ($project->documents->take($maxDisplay) as $document)
            <div class="flex justify-between mb-2">
                <div>
                    <p>{{ $document->document_name }}</p>
                </div>
                <div class="flex gap-2">
                    <!-- View -->
                    <button type="button" onclick="viewimage('{{ asset('storage/' . $document->document_path) }}')">
                        <img src="{{ asset('icons/View.png') }}" alt="View" class="h-4 w-4">
                    </button>

                    <!-- Download -->
                    <button type="button" onclick="viewdownload('{{ asset('storage/' . $document->document_path) }}')">
                        <img src="{{ asset('icons/download_1.png') }}" alt="Download" class="h-4 w-4">
                    </button>
                </div>
            </div>
            @empty
            <p class="text-gray-500">No documents available.</p>
            @endforelse

            @if ($totalDocs > $maxDisplay)
            <div class="mt-2">
                <form method="GET" action="{{ route('documents') }}"
                    class="flex items-center bg-transparent rounded-md px-4 gap-2 border h-fit py-1">
                    @csrf
                    <input type="hidden" name="project_name"
                        class="w-full bg-transparent outline-none placeholder:text-gray-400"
                        placeholder="Search documents" value="{{$project->project_name}}">
                    <button class="text-blue-600 hover:underline">
                        View More...
                    </button>
                </form>
            </div>
            @endif
        </div>

        <div class="w-[60%] bg-slate-200 p-4 rounded-lg">
        </div>
    </div>
    <div></div>
</div>
<script>
    function viewimage(url) {
        window.open(url, '_blank');
    }
    function viewdownload(url) {
        const link = document.createElement('a');
        link.href = url;
        link.download = url.split('/').pop();
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }
</script>
@endsection
