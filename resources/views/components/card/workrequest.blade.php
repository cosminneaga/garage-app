@props(['workrequest'])

<x-card description="Work Request" class="bg-green-600! bg-opacity-80! text-black border-amber-950!">
    <p class="text-sm"><b>Company:</b> {{ $workrequest->company->name }}</p>
    <p class="text-sm"><b>Client:</b> {{ $workrequest->client->name }}</p>
    <p class="text-sm"><b>Vehicle:</b> {{ $workrequest->vehicle->registration }}</p>
    <p class="text-sm"><b>Number:</b> {{ $workrequest->number }}</p>
    <p class="text-sm"><b>Status:</b> {{ $workrequest->status->label() }}</p>
    <p class="text-sm"><b>Service Type:</b> {{ $workrequest->service_type->label() }}</p>
    <p class="text-sm"><b>Priority:</b> {{ $workrequest->priority->label() }}</p>
</x-card>
