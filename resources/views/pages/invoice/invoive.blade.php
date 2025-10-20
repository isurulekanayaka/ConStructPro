@extends('layout.system-layout')

@section('system-layout')
<div class="flex flex-col min-h-full">
     <div class="mr-10 flex gap-8">
        <div class="pb-2 border-b border-gray-300 pr-16 pl-2 flex items-center">
            <a href="{{ route('project.view', ['id'=>$project->id]) }}" class="font-semibold text-sm w-fit h-fit">Back</a>
        </div>

        <div class="flex flex-col">
            <label class="text-lg text-orange-500 font-semibold">
                Invoice
            </label>
        </div>

    </div>
</div>

<div class="mt-5">
    <div class="flex gap-14 font-semibold">
        <p class="border-b">Create New Invoice</p>
        <p>View Invoice</p>
    </div>
    <div class="flex justify-between mt-2">
        <div class="flex gap-5">
            <div class="flex flex-col">
                <label for="">Project ID</label>
                <label for="">Project Name</label>
                <label for="">Project Location</label>
            </div>
            <div class="flex flex-col">
                <label for="">{{$project->project_id}}</label>
                <label for="">{{$project->project_name}}</label>
                <label for="">{{$project->project_location}}</label>
            </div>
        </div>
        <div class="flex gap-5">
            <div class="flex flex-col">
                <label for="">Client Name</label>
                <label for="">Client Address</label>
                <label for="">Contact Number</label>
            </div>
            <div class="flex flex-col">
                <label for="">{{$project->client->f_name . ' ' . $project->client->l_name}}</label>
                <label for="">{{$project->client->address}}</label>
                <label for="">{{$project->client->primary_contact}}</label>
            </div>
        </div>
    </div>
</div>
@endsection
