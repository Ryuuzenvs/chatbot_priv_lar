<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Waifu Chat AI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @livewireStyles
</head>
<body class="bg-gray-900">
    
    <div class="container mx-auto">
        @yield('content')
    </div>

    @livewireScripts
<script>
    // Fungsi scroll otomatis ke bawah
    function scrollToBottom() {
        const container = document.querySelector('.overflow-y-auto');
        if (container) {
            container.scrollTop = container.scrollHeight;
        }
    }

    // Jalankan saat pertama kali halaman chat terbuka
    window.onload = scrollToBottom;

    // Listener untuk event dari Livewire
    document.addEventListener('livewire:initialized', () => {
        Livewire.on('messages-updated', () => {
            setTimeout(scrollToBottom, 100);
        });
    });
</script>
</body>
</html>
