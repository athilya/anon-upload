<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AnonUpload - Anonymous Hosting</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Shake animation for validation errors */
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        .shake { animation: shake 0.2s ease-in-out 0s 2; }
    </style>
</head>
<body class="bg-gray-900 text-white flex items-center justify-center min-h-screen p-4 font-sans">

    <div class="w-full max-w-lg p-8 bg-gray-800 rounded-2xl shadow-2xl border border-gray-700">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-extrabold text-blue-500 tracking-tight">ANONYMOUS UPLOAD</h1>
            <p class="text-gray-400 text-sm mt-1 uppercase tracking-widest italic">Upload your images anonymously</p>
        </div>

        <form action="/upload" method="POST" enctype="multipart/form-data" id="upload-form" novalidate>
            @csrf
            @if ($errors->has('images'))
            <div class="mb-4 p-4 bg-red-900/40 border border-red-500 rounded-xl animate-bounce">
                <div class="flex items-center gap-2 text-red-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                    <span class="text-xs font-bold uppercase tracking-widest">Security Alert</span>
                </div>
                <p class="text-sm text-gray-200 mt-1 italic">{{ $errors->first('images') }}</p>
            </div>
        @endif
            <div class="mb-5">
                <label class="block mb-2 text-sm font-medium text-gray-400 uppercase tracking-wider">Title *</label>
                <input type="text" name="title" id="form-title" placeholder="Enter Title" required 
                       class="w-full p-3 rounded-lg bg-gray-900 border border-gray-700 text-white focus:ring-2 focus:ring-blue-500 outline-none transition-all">
            </div>

            <div class="mb-5">
                <label class="block mb-2 text-sm font-medium text-gray-400 uppercase tracking-wider">Duration</label>
                <div class="flex gap-3">
                    <input type="number" name="duration" value="1" min="1" required 
                           class="w-1/3 p-3 rounded-lg bg-gray-900 border border-gray-700 text-white outline-none border-gray-700">
                    <select name="unit" class="w-2/3 p-3 rounded-lg bg-gray-900 border border-gray-700 text-white outline-none">
                        <option value="minutes" selected>Minutes</option>
                        <option value="hours">Hours</option>
                        <option value="days">Days</option>
                        <option value="years">Years</option>
                    </select>
                </div>
            </div>

            <div class="mb-6">
                <div class="flex justify-between items-end mb-2">
                    <div>
                        <label class="text-sm font-medium text-gray-400 uppercase tracking-wider block">Images *</label>
                        <span id="error-text" class="text-[10px] text-gray-500 uppercase tracking-tighter transition-colors">Max 8MB per image. Others will be skipped.</span>
                    </div>
                    <button type="button" onclick="clearFiles()" id="clear-btn" class="hidden flex items-center gap-1 text-xs text-red-500 hover:text-red-400 font-bold uppercase tracking-widest transition-colors">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        Clear All
                    </button>
                </div>
                
                <div id="drop-zone" class="border-2 border-dashed border-gray-600 rounded-xl p-10 text-center bg-gray-900 hover:bg-gray-800 transition-all cursor-pointer group relative">
                    <input type="file" name="images[]" id="files" multiple required class="hidden" accept="image/*">
                    
                    <div id="instruction" class="space-y-2">
                        <svg id="drop-icon" class="mx-auto h-10 w-10 text-gray-600 group-hover:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <p id="drop-text" class="text-gray-400 group-hover:text-gray-300 italic text-sm">Drag images or click to browse</p>
                    </div>

                    <div id="preview" class="grid grid-cols-5 gap-2 mt-2"></div>
                </div>

                <div class="flex justify-between items-center mt-3 px-1">
                    <div id="file-counter" class="text-gray-500 font-mono font-bold text-sm tracking-widest uppercase">
                        0/10 FILES
                    </div>
                    <div id="size-info" class="text-gray-500 font-mono font-bold text-sm tracking-widest uppercase">
                        0.00 MB TOTAL
                    </div>
                </div>
            </div>

            <button type="button" onclick="showConfirm()" class="w-full bg-blue-600 hover:bg-blue-500 py-4 rounded-xl font-bold text-lg shadow-lg transition-transform active:scale-95">
                Upload Files
            </button>
        </form>
    </div>

    <div id="confirm-modal" class="fixed inset-0 bg-black/90 hidden items-center justify-center p-4 z-50 backdrop-blur-sm">
        <div class="bg-gray-800 p-8 rounded-2xl max-w-sm w-full border border-gray-700 text-center shadow-2xl">
            <h3 class="text-xl font-bold mb-2">Confirm Upload</h3>
            <p class="text-gray-400 mb-6 text-sm">You are sending <span id="modal-count" class="text-blue-400 font-bold">0</span> images (<span id="modal-mb" class="text-blue-400 font-bold">0</span>MB) to the server.</p>
            <div class="flex gap-4">
                <button onclick="closeConfirm()" id="cancel-btn" class="flex-1 py-3 rounded-lg bg-gray-700 hover:bg-gray-600 font-medium transition">Cancel</button>
                <button onclick="submitForm()" id="confirm-submit-btn" class="flex-1 py-3 rounded-lg bg-blue-600 hover:bg-blue-500 font-bold transition text-white flex items-center justify-center gap-2">
                    <span id="btn-text">Upload Now</span>
                    <div id="spinner" class="hidden w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></div>
                </button>
            </div>
        </div>
    </div>

    <script>
        const zone = document.getElementById('drop-zone');
        const input = document.getElementById('files');
        const preview = document.getElementById('preview');
        const clearBtn = document.getElementById('clear-btn');
        const counter = document.getElementById('file-counter');
        const sizeInfo = document.getElementById('size-info');
        const modal = document.getElementById('confirm-modal');
        const titleInput = document.getElementById('form-title');
        const errorText = document.getElementById('error-text');

        let fileBasket = new DataTransfer();
        const MAX_FILES = 10;
        const MAX_FILE_SIZE = 8 * 1024 * 1024;

        zone.onclick = () => input.click();
        zone.ondragover = (e) => { e.preventDefault(); zone.classList.add('border-blue-500'); };
        zone.ondragleave = () => { zone.classList.remove('border-blue-500'); };
        zone.ondrop = (e) => { 
            e.preventDefault(); 
            zone.classList.remove('border-blue-500');
            handleNewFiles(e.dataTransfer.files); 
        };

        input.onchange = () => handleNewFiles(input.files);

        // Reset red borders when user starts typing/adding
        titleInput.oninput = () => {
            titleInput.classList.remove('border-red-500', 'shake');
            titleInput.classList.add('border-gray-700');
        };

        function handleNewFiles(incomingFiles) {
            // Remove error state from drop zone if new files added
            zone.classList.remove('border-red-500', 'shake');
            errorText.classList.remove('text-red-500');
            errorText.innerText = "Max 8MB per image. Others will be skipped.";

            if (fileBasket.files.length + incomingFiles.length > MAX_FILES) {
                // Flash counter red instead of alert
                counter.classList.add('text-red-500', 'shake');
                setTimeout(() => counter.classList.remove('shake'), 500);
                return;
            }

            [...incomingFiles].forEach(file => {
                if (!file.type.startsWith('image/')) return;
                if (file.size > MAX_FILE_SIZE) return;

                const fileId = Date.now() + Math.random();
                file.tempId = fileId; 
                fileBasket.items.add(file);

                const reader = new FileReader();
                reader.onload = (e) => {
                    const div = document.createElement('div');
                    div.className = "relative h-14 w-full group animate-in zoom-in duration-200";
                    div.setAttribute('data-id', fileId);
                    div.innerHTML = `
                        <img src="${e.target.result}" class="h-14 w-full object-cover rounded border border-gray-700 shadow-sm">
                        <button type="button" onclick="removeSingleFile(${fileId})" 
                                class="absolute -top-1.5 -right-1.5 bg-red-600 text-white w-5 h-5 rounded-full flex items-center justify-center shadow-md hover:bg-red-500 transition-colors">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M20 12H4"></path></svg>
                        </button>
                    `;
                    preview.appendChild(div);
                };
                reader.readAsDataURL(file);
            });
            syncUI();
        }

        function removeSingleFile(id) {
            const newBasket = new DataTransfer();
            Array.from(fileBasket.files).forEach(f => { if (f.tempId !== id) newBasket.items.add(f); });
            fileBasket = newBasket;
            document.querySelector(`[data-id="${id}"]`).remove();
            syncUI();
        }

        function syncUI() {
            input.files = fileBasket.files;
            const count = input.files.length;
            let bytes = 0;
            Array.from(input.files).forEach(f => bytes += f.size);
            
            counter.innerText = `${count}/${MAX_FILES} FILES`;
            sizeInfo.innerText = `${(bytes / (1024 * 1024)).toFixed(2)} MB TOTAL`;

            if (count > 0) {
                document.getElementById('instruction').classList.add('hidden');
                clearBtn.classList.remove('hidden');
            } else {
                document.getElementById('instruction').classList.remove('hidden');
                clearBtn.classList.add('hidden');
            }
        }

        function clearFiles() {
            fileBasket = new DataTransfer();
            preview.innerHTML = "";
            syncUI();
        }

        function showConfirm() {
            let isValid = true;

            // Validate Title
            if(!titleInput.value.trim()) {
                titleInput.classList.remove('border-gray-700');
                titleInput.classList.add('border-red-500', 'shake');
                isValid = false;
            }

            // Validate Images
            if(fileBasket.files.length === 0) {
                zone.classList.remove('border-gray-600');
                zone.classList.add('border-red-500', 'shake');
                errorText.classList.add('text-red-500');
                errorText.innerText = "Please select at least one image!";
                isValid = false;
            }

            if(!isValid) {
                // Remove shake class after animation so it can trigger again
                setTimeout(() => {
                    titleInput.classList.remove('shake');
                    zone.classList.remove('shake');
                }, 500);
                return;
            }
            
            document.getElementById('modal-count').innerText = fileBasket.files.length;
            let bytes = 0;
            Array.from(fileBasket.files).forEach(f => bytes += f.size);
            document.getElementById('modal-mb').innerText = (bytes / (1024 * 1024)).toFixed(2);
            modal.classList.replace('hidden', 'flex');
        }

        function closeConfirm() { modal.classList.replace('flex', 'hidden'); }

        function submitForm() {
            document.getElementById('btn-text').innerText = "Uploading...";
            document.getElementById('spinner').classList.remove('hidden');
            document.getElementById('confirm-submit-btn').disabled = true;
            document.getElementById('cancel-btn').classList.add('hidden');
            document.getElementById('upload-form').submit();
        }
    </script>
</body>
</html>