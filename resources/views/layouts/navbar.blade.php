<header class="sticky top-0 z-30 bg-white border-b border-gray-200 shadow-sm">

    <div class="flex items-center justify-between px-4 md:px-8 py-4">

        <div class="flex items-center gap-4">

            <button
                id="menuBtn"
                type="button"
                class="lg:hidden w-11 h-11 rounded-xl bg-green-600 text-white text-xl">

                ☰

            </button>

            <div>

                <h2 class="text-xl md:text-2xl font-bold text-gray-800">

                    Dashboard

                </h2>

                <p class="text-sm text-gray-500">

                    {{ now()->format('l, d F Y') }}

                </p>

            </div>

        </div>

        <div class="flex items-center gap-4">

            <div class="hidden lg:block">

                <input
                    type="text"
                    placeholder="Search..."
                    class="w-72 rounded-xl border-gray-300 focus:ring-green-500 focus:border-green-500">

            </div>

            <a
                href="{{ route('notifications.index') }}"
                class="text-2xl">

                🔔

            </a>

            <div class="flex items-center gap-3">

                <div
                    class="w-11 h-11 rounded-full bg-green-600 flex items-center justify-center text-white font-bold">

                    {{ strtoupper(substr(auth()->user()->name,0,1)) }}

                </div>

                <div class="hidden md:block">

                    <div class="font-semibold">

                        {{ auth()->user()->name }}

                    </div>

                    <div class="text-xs text-gray-500">

                        {{ ucfirst(auth()->user()->role ?? 'Farmer') }}

                    </div>

                </div>

            </div>

        </div>

    </div>

</header>

<script>

const sidebar=document.getElementById("sidebar");
const overlay=document.getElementById("sidebarOverlay");
const menuBtn=document.getElementById("menuBtn");

if(menuBtn){

    menuBtn.onclick=()=>{

        sidebar.classList.remove("-translate-x-full");
        overlay.classList.remove("hidden");

    };

}

overlay?.addEventListener("click",()=>{

    sidebar.classList.add("-translate-x-full");
    overlay.classList.add("hidden");

});

window.addEventListener("resize",()=>{

    if(window.innerWidth>=1024){

        overlay.classList.add("hidden");

    }

});

</script>