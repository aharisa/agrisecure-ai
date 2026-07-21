@if($type == 'user')

<div class="flex justify-end mb-4">

    <div class="bg-green-600 text-white rounded-2xl rounded-br-md px-5 py-3 max-w-xl">
        {{ $message }}
    </div>

</div>

@else

<div class="flex justify-start mb-4">

    <div class="bg-white shadow rounded-2xl rounded-bl-md px-5 py-3 max-w-xl">

        <div class="font-bold text-green-700 mb-2">
            🤖 AgriSecure AI
        </div>

        <div class="whitespace-pre-wrap">
            {{ $message }}
        </div>

    </div>

</div>

@endif