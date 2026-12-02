@auth
<a id="chat-fab" href="{{ auth()->user()->role === 'admin' ? route('admin.chat.inbox') : route('chat.umum') }}"
   data-chat-link
   style="position:fixed;right:20px;bottom:20px;z-index:50;"
   class="bg-[#1E2A4A] text-white rounded-full shadow-lg w-14 h-14 flex items-center justify-center hover:bg-[#1E2A4A]/90 transition">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round"
              d="M8 10h8M8 14h5m-9 6l2.5-3H18a2 2 0 002-2V7a2 2 0 00-2-2H6a2 2 0 00-2 2v13z"/>
    </svg>
    <span data-chat-badge style="display:none"
          class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full min-w-[20px] h-5 px-1 flex items-center justify-center"></span>
</a>

<script>
(function () {
    async function cekNotif() {
        try {
            const res = await fetch(@json(route('chat.notif')), { headers: { 'Accept': 'application/json' } });
            if (!res.ok) return;
            const d = await res.json();
            document.querySelectorAll('[data-chat-badge]').forEach(el => {
                el.textContent = d.jumlah > 99 ? '99+' : d.jumlah;
                el.style.display = d.jumlah > 0 ? 'flex' : 'none';
            });
            document.querySelectorAll('[data-chat-link]').forEach(a => a.href = d.url);
        } catch (e) {}
    }
    cekNotif();
    setInterval(cekNotif, 10000);
})();
</script>
@endauth