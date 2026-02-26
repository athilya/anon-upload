<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $uploads->first()->title }} - View</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white p-6 md:p-10 font-sans">
    <div class="max-w-5xl mx-auto">
        
        <div class="flex flex-col md:flex-row justify-between items-center mb-10 gap-4 bg-gray-800 p-6 rounded-2xl border border-gray-700 shadow-2xl">
            <div class="text-center md:text-left">
                <h1 class="text-2xl font-bold text-blue-400 tracking-tight">{{ $uploads->first()->title }}</h1>
                <div class="flex items-center gap-2 mt-2 bg-red-900/10 border border-red-900/30 px-3 py-1 rounded-full w-fit mx-auto md:mx-0">
                    <div class="w-1.5 h-1.5 bg-red-500 rounded-full animate-pulse"></div>
                    <span id="timer" class="text-red-400 font-mono text-[12px] font-bold tracking-widest uppercase">Initializing...</span>
                </div>
            </div>
            
            <div class="flex gap-3">
                <a href="/" class="bg-gray-700 hover:bg-gray-600 px-5 py-2.5 rounded-xl font-medium transition-all flex items-center gap-2 text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                    Upload More
                </a>
                <button onclick="copyLink()" class="bg-blue-600 hover:bg-blue-500 px-6 py-2.5 rounded-xl font-bold transition-all shadow-lg shadow-blue-900/20 text-sm">
                    Copy Link
                </button>
                <button onclick="reportTask()" class="flex items-center gap-1 text-[10px] text-gray-500 hover:text-red-500 font-bold uppercase transition-colors tracking-tighter">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-1 6 1 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9" stroke-width="3"></path></svg>
                    Report Content
                </button>

                <script>
                function reportTask() {
                    if(confirm("Report this content for violation?")) {
                        fetch('/report/{{ $uploads->first()->task_uuid }}', {
                            method: 'POST',
                            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                        }).then(() => {
                            alert("Content reported. We are reviewing it.");
                            window.location.reload();
                        });
                    }
                }
                </script>
            </div>
        </div>

        <div class="columns-1 md:columns-2 lg:columns-3 gap-6 space-y-6">
            @foreach($uploads as $img)
                <div class="break-inside-avoid bg-gray-800 p-2 rounded-2xl border border-gray-700 shadow-lg hover:ring-2 hover:ring-blue-500/50 transition-all duration-300">
                    <img src="{{ asset('storage/' . $img->path) }}" class="w-full rounded-xl">
                </div>
            @endforeach
        </div>

        <div class="mt-12 text-center text-gray-600 text-xs uppercase tracking-widest border-t border-gray-800 pt-8">
            This task and all its images will be permanently destroyed when the timer reaches zero.
        </div>
    </div>

    <script>
        // Copy functionality
        function copyLink() {
            navigator.clipboard.writeText(window.location.href);
            alert("Link copied to clipboard!");
        }

        /**
         * Timer Logic
         * Uses ISO 8601 to prevent timezone shifts between server and client
         */
        const expiryDate = new Date("{{ $uploads->first()->expires_at->toIso8601String() }}").getTime();

        function updateTimer() {
            const now = new Date().getTime();
            const distance = expiryDate - now;

            if (distance <= 0) {
                document.getElementById('timer').innerText = "EXPIRED";
                // Force reload to trigger the Laravel Route's 'expired' view logic
                window.location.reload();
                return;
            }

            const h = Math.floor(distance / (1000 * 60 * 60));
            const m = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const s = Math.floor((distance % (1000 * 60)) / 1000);

            const hStr = h > 0 ? String(h).padStart(2, '0') + "H " : "";
            const mStr = String(m).padStart(2, '0') + "M ";
            const sStr = String(s).padStart(2, '0') + "S";

            document.getElementById('timer').innerText = `DELETE IN: ${hStr}${mStr}${sStr}`;
        }

        updateTimer();
        setInterval(updateTimer, 1000);
    </script>
</body>
</html>