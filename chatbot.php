<?php
$page_title = 'Chatbot Konsultasi - Mental Health';
require_once 'header.php';
require_once "config.php"; // Needed for session check and potentially user details
?>

        <header class="page-header">
            <h1>AI Sahabat Curhat Anda</h1>
            <p>Bicaralah tentang apa saja. Saya di sini untuk mendengarkan.</p>
        </header>

        <main>
            <div class="chat-container">
                <div id="chat-window" class="chat-window">
                    <!-- Messages will be appended here by JavaScript -->
                    <div class="chat-message bot">
                        <p>Halo! Saya adalah AI sahabat curhat Anda. Apa yang sedang Anda pikirkan hari ini?</p>
                    </div>
                    <div class="chat-message bot">
                        <p>Saya di sini untuk mendengarkan dan membantu. Anda bisa:</p>
                        <ul>
                            <li>Bercerita tentang hari Anda</li>
                            <li>Menceritakan perasaan yang sedang Anda alami</li>
                            <li>Menanyakan tips untuk mengatasi stres</li>
                            <li>Meminta teknik relaksasi atau meditasi</li>
                        </ul>
                    </div>
                </div>
                <div class="chat-input-area">
                    <input type="text" id="chat-input" placeholder="Ketik pesan Anda...">
                    <button id="send-chat-btn" class="btn-primary">Kirim</button>
                </div>

                <div class="chat-suggestions">
                    <p>Pesan Cepat:</p>
                    <div class="suggestions-grid">
                        <button class="suggestion-btn">Bagaimana cara mengatasi stres?</button>
                        <button class="suggestion-btn">Aku merasa sedih hari ini</button>
                        <button class="suggestion-btn">Teknik pernapasan untuk relaksasi</button>
                        <button class="suggestion-btn">Aku butuh motivasi</button>
                    </div>
                </div>
            </div>
        </main>

        <script>
            // Add functionality for quick suggestion buttons
            document.addEventListener('DOMContentLoaded', function() {
                const suggestionButtons = document.querySelectorAll('.suggestion-btn');
                const chatInput = document.getElementById('chat-input');
                const sendBtn = document.getElementById('send-chat-btn');

                suggestionButtons.forEach(button => {
                    button.addEventListener('click', function() {
                        chatInput.value = this.textContent;
                        chatInput.focus();
                        // Trigger the send functionality
                        sendBtn.click();
                    });
                });
            });
        </script>

<?php
require_once 'footer.php';
?>
