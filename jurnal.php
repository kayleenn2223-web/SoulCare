<?php
$page_title = 'Jurnal Harian - Mental Health';
require_once 'header.php';
require_once "config.php"; // Establish database connection here
?>

        <header class="page-header">
            <h1>How was your day?</h1>
        </header>

        <main>
            <div class="journal-container">
                <textarea id="journal-text" class="journal-textarea" placeholder="Tulis ceritamu di sini..."></textarea>
                
                <div class="journal-options">
                    <!-- Mood Badge Otomatis Muncul -->
                    <div class="journal-mood-badge">
                        <h4>Mood Anda Hari Ini:</h4>
                        <?php
                        // Fetch the most recent mood for the logged-in user, or today's mood
                        $last_mood_name = "Belum ada";
                        $last_mood_emoji = "🤔";
                        $last_mood_color = "#ccc"; // Default grey

                        if (isset($_SESSION["user_id"])) {
                            $user_id = $_SESSION["user_id"];
                            $sql_last_mood = "SELECT m.name, m.emoji, m.color_hex 
                                              FROM entries e 
                                              JOIN moods m ON e.mood_id = m.id 
                                              WHERE e.user_id = ? 
                                              AND DATE(e.created_at) = CURDATE() 
                                              ORDER BY e.created_at DESC LIMIT 1";
                            if ($stmt_last_mood = $conn->prepare($sql_last_mood)) {
                                $stmt_last_mood->bind_param("i", $user_id);
                                $stmt_last_mood->execute();
                                $result_last_mood = $stmt_last_mood->get_result();
                                if ($result_last_mood->num_rows > 0) {
                                    $row_last_mood = $result_last_mood->fetch_assoc();
                                    $last_mood_name = htmlspecialchars($row_last_mood['name']);
                                    $last_mood_emoji = htmlspecialchars($row_last_mood['emoji']);
                                    $last_mood_color = htmlspecialchars($row_last_mood['color_hex']);
                                }
                                $stmt_last_mood->close();
                            }
                        }
                        echo '<div class="mood-badge" style="background-color: ' . $last_mood_color . ';">';
                        echo '<span>' . $last_mood_emoji . ' ' . $last_mood_name . '</span>';
                        echo '</div>';
                        ?>
                    </div>

                    <!-- Sticker Pastel (simplified for now) -->
                    <div class="journal-stickers">
                        <h4>Tambahkan Stiker:</h4>
                        <div class="sticker-grid">
                            <?php
                            // Default emoji stickers if no database stickers exist
                            $sql_stickers = "SELECT s.id, s.name, im.path AS image_path
                                             FROM stickers s JOIN images im ON s.image_id = im.id
                                             ORDER BY s.name";
                            $result_stickers = $conn->query($sql_stickers);
                            if ($result_stickers && $result_stickers->num_rows > 0) {
                                while($sticker_row = $result_stickers->fetch_assoc()) {
                                    echo '<img src="' . htmlspecialchars($sticker_row['image_path']) . '"
                                               alt="' . htmlspecialchars($sticker_row['name']) . '"
                                               class="sticker-option"
                                               data-sticker-id="' . htmlspecialchars($sticker_row['id']) . '"
                                               style="width: 50px; height: 50px; object-fit: contain; cursor: pointer; border-radius: 10px; padding: 5px;">';
                                }
                            } else {
                                // Default emoji stickers
                                $default_stickers = [
                                    ['id' => 1, 'emoji' => '😊', 'name' => 'Smile'],
                                    ['id' => 2, 'emoji' => '❤️', 'name' => 'Heart'],
                                    ['id' => 3, 'emoji' => '🌟', 'name' => 'Star'],
                                    ['id' => 4, 'emoji' => '🌈', 'name' => 'Rainbow'],
                                    ['id' => 5, 'emoji' => '🌸', 'name' => 'Flower'],
                                    ['id' => 6, 'emoji' => '🦄', 'name' => 'Unicorn'],
                                    ['id' => 7, 'emoji' => '🐾', 'name' => 'Paw'],
                                    ['id' => 8, 'emoji' => '🦋', 'name' => 'Butterfly']
                                ];

                                foreach ($default_stickers as $sticker) {
                                    echo '<span class="sticker-option emoji-sticker"
                                               data-sticker-id="' . $sticker['id'] . '"
                                               style="font-size: 50px; cursor: pointer; display: inline-block; padding: 10px; border-radius: 15px; transition: all 0.3s ease; margin: 5px; background-color: var(--soft-white); border: 1px solid var(--pastel-blue);">
                                               ' . $sticker['emoji'] . '</span>';
                                }
                            }
                            ?>
                        </div>
                    </div>

                    <!-- Sticker Canvas for Placing Stickers on Journal -->
                    <div id="sticker-canvas" class="sticker-canvas" style="position: relative; width: 100%; height: 100px; margin: 10px 0; background-color: transparent; border: 1px dashed var(--pastel-blue); border-radius: 10px; overflow: hidden;">
                        <p style="text-align: center; padding: 35px 0; color: var(--dark-pastel-text);">Tarik stiker ke sini untuk menempelkannya</p>
                    </div>

                    <!-- Palette Warna Halaman Jurnal -->
                    <div class="journal-background-palette">
                        <h4>Warna Latar:</h4>
                        <div class="color-palette">
                            <div class="color-option-container">
                                <span class="color-option selected" style="background-color: #FFFFFF; width: 50px; height: 50px; display: inline-block; margin: 5px; cursor: pointer; border: 3px solid #CCCCCC; border-radius: 10px;" data-color="#FFFFFF"></span>
                                <span class="color-option" style="background-color: #FFF8F0; width: 50px; height: 50px; display: inline-block; margin: 5px; cursor: pointer; border: 3px solid #FFE4D6; border-radius: 10px;" data-color="#FFF8F0"></span>
                                <span class="color-option" style="background-color: #FEF7FF; width: 50px; height: 50px; display: inline-block; margin: 5px; cursor: pointer; border: 3px solid #F0E6FF; border-radius: 10px;" data-color="#FEF7FF"></span>
                                <span class="color-option" style="background-color: #F0FDF9; width: 50px; height: 50px; display: inline-block; margin: 5px; cursor: pointer; border: 3px solid #D1F1E9; border-radius: 10px;" data-color="#F0FDF9"></span>
                                <span class="color-option" style="background-color: #FEF0F2; width: 50px; height: 50px; display: inline-block; margin: 5px; cursor: pointer; border: 3px solid #F9D6DB; border-radius: 10px;" data-color="#FEF0F2"></span>
                                <span class="color-option" style="background-color: #FDF8F0; width: 50px; height: 50px; display: inline-block; margin: 5px; cursor: pointer; border: 3px solid #FAE9CE; border-radius: 10px;" data-color="#FDF8F0"></span>
                                <span class="color-option" style="background-color: #F0F8FD; width: 50px; height: 50px; display: inline-block; margin: 5px; cursor: pointer; border: 3px solid #D0E6F5; border-radius: 10px;" data-color="#F0F8FD"></span>
                                <span class="color-option" style="background-color: #FBF0FE; width: 50px; height: 50px; display: inline-block; margin: 5px; cursor: pointer; border: 3px solid #EDD3F0; border-radius: 10px;" data-color="#FBF0FE"></span>
                                <span class="color-option" style="background-color: #F0FDF4; width: 50px; height: 50px; display: inline-block; margin: 5px; cursor: pointer; border: 3px solid #D6F5E0; border-radius: 10px;" data-color="#F0FDF4"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Jurnal Suara (Opsional) -->
                    <div class="voice-journal">
                        <h4>Jurnal Suara:</h4>
                        <button id="recordBtn" class="btn-secondary">Record</button>
                        <button id="stopBtn" class="btn-secondary" disabled>Stop</button>
                        <button id="playBtn" class="btn-secondary" disabled>Play</button>
                        <button id="saveVoiceBtn" class="btn-primary" disabled>Save Voice</button>
                        <audio id="audioPlayback" controls></audio>
                    </div>
                </div>
                
                <button id="save-journal" class="btn-primary">Simpan Jurnal</button>
                <p id="save-status" class="save-status"></p>
            </div>

            <section class="past-entries">
                <h2 class="section-title">Your Past Journal Entries</h2>
                <div id="journal-entries-list">
                    <?php
                    // Fetch past journal entries for the logged-in user
                    if (isset($_SESSION["user_id"])) {
                        $user_id = $_SESSION["user_id"];
                        // New query to use 'entries' table and get hashtags directly
                        $sql_entries = "SELECT e.id, e.title, e.content, e.created_at, e.hashtags, m.name as mood_name, m.emoji as mood_emoji
                                        FROM entries e
                                        LEFT JOIN moods m ON e.mood_id = m.id
                                        WHERE e.user_id = ?
                                        ORDER BY e.created_at DESC";
                        
                        if ($stmt_entries = $conn->prepare($sql_entries)) {
                            // Note: user_id is an INT, so the bind_param type should be 'i'
                            $stmt_entries->bind_param("i", $user_id);
                            $stmt_entries->execute();
                            $result_entries = $stmt_entries->get_result();

                            if ($result_entries && $result_entries->num_rows > 0) {
                                while($entry = $result_entries->fetch_assoc()) {
                                    echo '<div class="journal-entry-card card">';
                                    echo '    <p class="entry-date">' . date('F j, Y, g:i a', strtotime($entry['created_at'])) . '</p>';
                                    if (!empty($entry['mood_name'])) {
                                        echo '    <p class="entry-mood">Mood: ' . htmlspecialchars($entry['mood_name']) . ' ' . htmlspecialchars($entry['mood_emoji']) . '</p>';
                                    }
                                    if (!empty($entry['title'])) {
                                        echo '    <h4 class="entry-title">' . htmlspecialchars($entry['title']) . '</h4>';
                                    }

                                    // Check if content is an audio file path (contains 'uploads/voice_journals/')
                                    if (strpos($entry['content'], 'uploads/voice_journals/') !== false) {
                                        // Validate the file path to prevent directory traversal
                                        $file_path = $entry['content'];
                                        $allowed_dir = 'uploads/voice_journals/';

                                        // Ensure the file path starts with the allowed directory
                                        if (substr($file_path, 0, strlen($allowed_dir)) === $allowed_dir && file_exists($_SERVER['DOCUMENT_ROOT'] . '/' . $file_path)) {
                                            echo '    <div class="entry-audio"><audio controls src="' . htmlspecialchars($file_path) . '"></audio></div>';
                                        } else {
                                            // If invalid path, just show as text
                                            echo '    <p class="entry-text">' . nl2br(htmlspecialchars($entry['content'])) . '</p>';
                                        }
                                    } else {
                                        // Check if content has embedded sticker information
                                        if (preg_match('/\[Stickers: (.*)\]/', $entry['content'], $matches)) {
                                            $content_without_stickers = preg_replace('/\[Stickers: (.*)\]/', '', $entry['content']);
                                            $sticker_data = json_decode($matches[1], true);

                                            echo '    <p class="entry-text">' . nl2br(htmlspecialchars($content_without_stickers)) . '</p>';

                                            // Show placed stickers
                                            if ($sticker_data) {
                                                echo '    <div class="entry-sticker-container" style="position: relative; width: 100%; height: 150px; margin: 10px 0; background-color: transparent; border: 1px dashed var(--pastel-blue); border-radius: 10px; overflow: hidden;">';
                                                foreach ($sticker_data as $sticker) {
                                                    echo '<div class="entry-sticker" style="position: absolute; font-size: 40px; opacity: 0.5; left: ' . htmlspecialchars($sticker['position']['left']) . '; top: ' . htmlspecialchars($sticker['position']['top']) . ';">' . htmlspecialchars($sticker['text']) . '</div>';
                                                }
                                                echo '    </div>';
                                            }
                                        } else {
                                            echo '    <p class="entry-text">' . nl2br(htmlspecialchars($entry['content'])) . '</p>';
                                        }
                                    }

                                    // Display hashtags from the text field
                                    if (!empty($entry['hashtags'])) {
                                        echo '<div class="entry-hashtags">';
                                        $tags = explode(',', $entry['hashtags']);
                                        foreach ($tags as $tag) {
                                            echo '<span>#' . htmlspecialchars(trim($tag)) . '</span>';
                                        }
                                        echo '</div>';
                                    }

                                    echo '</div>';
                                }
                            } else {
                                echo '<p>No journal entries yet. Start writing!</p>';
                            }
                            $stmt_entries->close();
                        } else {
                            // Added error logging for debugging
                            error_log("Failed to prepare statement: " . $conn->error);
                            echo '<p>Error fetching journal entries.</p>';
                        }
                    } else {
                        echo '<p>Please log in to view your journal entries.</p>';
                    }
                    ?>
                </div>
            </section>
        </main>

<?php
require_once 'footer.php';
?>