<x-app-layout>

<div class="max-w-6xl mx-auto py-8">

    <div class="bg-white rounded-3xl shadow-xl overflow-hidden">

        <!-- Header -->

        <div class="bg-green-600 text-white p-6">

            <h1 class="text-3xl font-bold">

                🤖 AgriSecure AI Assistant

            </h1>

            <p class="opacity-90 mt-2">

                Powered by GPT-5.6

            </p>

        </div>

        <!-- Chat -->

        <div
            id="messages"
            class="h-[600px] overflow-y-auto p-8 bg-gray-50 space-y-6">

            @foreach($conversations as $chat)

                <div class="flex justify-end">

                    <div class="bg-green-600 text-white rounded-2xl px-5 py-4 max-w-2xl">

                        {{ $chat->question }}

                    </div>

                </div>

                <div class="flex">

                    <div class="bg-white shadow rounded-2xl px-5 py-4 max-w-2xl whitespace-pre-wrap">

                        {{ $chat->answer }}

                    </div>

                </div>

            @endforeach

        </div>

        <!-- Typing -->

        <div
            id="typing"
            class="hidden px-8 pb-3 text-gray-500">

            🤖 AgriSecure AI is thinking...

        </div>

<!-- Input Area -->

<form
    id="chatForm"
    action="{{ route('ai.store') }}"
    method="POST"
    class="border-t bg-white p-6">

    @csrf

    <div class="relative">

        <textarea
            id="message"
            name="message"
            rows="4"
            class="w-full rounded-2xl border border-gray-300 p-4 pr-20 focus:ring-2 focus:ring-green-500 focus:border-green-500"
            placeholder="Ask AgriSecure AI anything..."
            required></textarea>

        <button
            type="button"
            id="voiceBtn"
            class="absolute right-4 bottom-4 w-12 h-12 rounded-full bg-green-600 text-white hover:bg-green-700 transition">

            🎤

        </button>
       
    </div>

    <div class="flex justify-end mt-5">

        <button
            id="sendBtn"
            type="submit"
            class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-xl">

            Send

        </button><br>


        <button
    type="button"
    id="speakerBtn"
    class="absolute right-20 bottom-4 w-12 h-12 rounded-full bg-blue-600 text-white hover:bg-blue-700">

    🔊

</button>
    </div>

</form>
        </div>

    </div>

</div>

<script src="{{ asset('js/ai-chat.js') }}"></script>
<style>

.cursor{

    animation:blink .7s infinite;

    color:#16a34a;

    font-weight:bold;

}

@keyframes blink{

0%{opacity:1;}

50%{opacity:0;}

100%{opacity:1;}

}

</style>
</x-app-layout>