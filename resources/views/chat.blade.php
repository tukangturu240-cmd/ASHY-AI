<x-app-layout>
    <div class="max-w-2xl mx-auto mt-10">

        <h2 class="text-2xl font-bold mb-4">Chat AI</h2>

        <!-- CHAT BOX -->
        <div id="chat-box"
             class="h-96 overflow-y-auto border rounded-lg p-4 space-y-3 bg-gray-50">
        </div>

        <!-- SUGGESTION BUTTONS -->
        <div class="flex gap-2 flex-wrap mt-3">
            <button onclick="quickAsk('Apa itu algoritma?')"
                class="text-sm bg-gray-200 px-3 py-1 rounded-full hover:bg-gray-300">
                Apa itu algoritma?
            </button>

            <button onclick="quickAsk('Jelaskan Laravel')"
                class="text-sm bg-gray-200 px-3 py-1 rounded-full hover:bg-gray-300">
                Laravel
            </button>

            <button onclick="quickAsk('Halo AI')"
                class="text-sm bg-gray-200 px-3 py-1 rounded-full hover:bg-gray-300">
                Halo AI
            </button>
        </div>

        <!-- INPUT -->
        <div class="mt-4 flex gap-2">
            <input type="text"
                id="message"
                class="flex-1 border rounded-lg px-3 py-2"
                placeholder="Naon agenda poe ieu?">

            <button onclick="sendMessage()"
                class="bg-indigo-600 text-white px-4 py-2 rounded-lg">
                Kirim
            </button>
        </div>

    </div>

<script>
function sendMessage(text = null) {

    let message = text ?? document.getElementById('message').value;
    if (message.trim() === '') return;

    const chatBox = document.getElementById('chat-box');

    // USER MESSAGE
    chatBox.innerHTML += `
        <div class="flex justify-end">
            <div class="bg-indigo-600 text-white p-3 rounded-lg max-w-md shadow">
                ${message}
            </div>
        </div>
    `;

    document.getElementById('message').value = '';

    // TYPING INDICATOR (AI lagi ngetik)
    const typingId = "typing-" + Date.now();

    chatBox.innerHTML += `
        <div id="${typingId}" class="flex justify-start">
            <div class="bg-gray-200 text-gray-600 p-3 rounded-lg max-w-md shadow animate-pulse">
                AI sedang mengetik...
            </div>
        </div>
    `;

    chatBox.scrollTop = chatBox.scrollHeight;

    fetch('/chat/send', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ message: message })
    })
    .then(res => res.json())
    .then(data => {

        // Hapus typing
        document.getElementById(typingId).remove();

        // AI RESPONSE
        chatBox.innerHTML += `
            <div class="flex justify-start">
                <div class="bg-gray-200 text-gray-800 p-3 rounded-lg max-w-md shadow">
                    ${data.reply}
                </div>
            </div>
        `;

        chatBox.scrollTop = chatBox.scrollHeight;
    });
}

// QUICK ASK (button suggestion)
function quickAsk(text) {
    document.getElementById('message').value = text;
    sendMessage(text);
}
</script>

<script>
// PLACEHOLDER CHATGPT STYLE
document.addEventListener("DOMContentLoaded", function () {

    const placeholders = [
        "Naon agenda poe ieu?",
        "Tanya apa saja tentang kuliah...",
        "Mau belajar algoritma hari ini?",
        "Butuh bantuan apa?",
        "Ask me anything..."
    ];

    let i = 0;
    const input = document.getElementById("message");

    setInterval(() => {
        if (input.value === "") {
            input.placeholder = placeholders[i];
            i = (i + 1) % placeholders.length;
        }
    }, 2500);

});
</script>

</x-app-layout>