<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat StudyCompanion</title>
</head>
<body>
    <h2>Chat dengan StudyCompanion</h2>

    <!-- Wadah untuk menampilkan riwayat pesan -->
    <div id="messages"></div>

    <!-- Form untuk mengetik prompt -->
    <form id="chat-form">
        <input type="text" id="prompt-input" placeholder="Tulis pertanyaan Anda..." required>
        <button type="submit">Kirim</button>
    </form>

    <script>
        const form = document.getElementById('chat-form');
        const input = document.getElementById('prompt-input');
        const messages = document.getElementById('messages');

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const prompt = input.value.trim();
            if (!prompt) return;

            // Tampilkan pertanyaan pengguna di layar
            const userText = document.createElement('p');
            userText.textContent = 'Anda: ' + prompt;
            messages.appendChild(userText);
            input.value = '';

            try {
                const response = await fetch('/chat', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ prompt })
                });

                const data = await response.json();
                if (!response.ok) throw new Error(data.message || 'Gagal memproses permintaan');

                const answer = document.createElement('p');
                answer.textContent = 'AI: ' + data.response; // Aman dari XSS
                messages.appendChild(answer);
            } catch (error) {
                const errText = document.createElement('p');
                errText.textContent = 'Error: ' + error.message;
                messages.appendChild(errText);
            }
        });
    </script>
</body>
</html>