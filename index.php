<?php
$page_title = 'Tracker - Mental Health';
require_once 'header.php';
?>

        <header class="page-header">
            <h1>How was your day? Tell me about it</h1>
        </header>

        <main>
            <section class="card-selection">
                <h2 class="section-title">Choose Your Mood</h2>
                <div class="mood-selector">
                    <?php
                    require_once "config.php"; // Establish database connection
                    // Fetch moods from the database, including new fields
                    $mood_sql = "SELECT m.id, m.name, m.emoji, m.color_hex, m.animation_type FROM moods m ORDER BY m.id";
                    $mood_result = $conn->query($mood_sql);
                    if ($mood_result && $mood_result->num_rows > 0) {
                        while($mood_row = $mood_result->fetch_assoc()) {
                            echo '<div class="mood-option"
                                       data-mood-id="' . htmlspecialchars($mood_row['id']) . '"
                                       data-mood="' . htmlspecialchars($mood_row['name']) . '"
                                       data-emoji="' . htmlspecialchars($mood_row['emoji']) . '"
                                       data-color="' . htmlspecialchars($mood_row['color_hex']) . '"
                                       data-animation="' . htmlspecialchars($mood_row['animation_type']) . '">';
                            echo htmlspecialchars($mood_row['emoji']);
                            echo '</div>';
                        }
                    }
                    ?>
                </div>
            </section>

            <section class="card-selection">
                <h2 class="section-title">Main Issue</h2>
                <div class="card-grid">
                    <?php
                    // The config.php is now included in the block above.
                    $sql_issues = "SELECT i.id, i.title, i.description, i.color_hex, i.gradient_start, i.gradient_end, i.common_moods, i.tags, im.path AS image_path, im.alt_text
                                   FROM issues i
                                   LEFT JOIN images im ON i.image_id = im.id
                                   ORDER BY i.title";
                    $result_issues = $conn->query($sql_issues);

                    if ($result_issues && $result_issues->num_rows > 0) {
                        while($issue_row = $result_issues->fetch_assoc()) {
                            $image_path = !empty($issue_row['image_path']) ? htmlspecialchars($issue_row['image_path']) : 'images/default-icon.png'; // Fallback
                            $alt_text = !empty($issue_row['alt_text']) ? htmlspecialchars($issue_row['alt_text']) : htmlspecialchars($issue_row['title']);

                            echo '<div class="card issue-card"
                                       data-issue-id="' . htmlspecialchars($issue_row['id']) . '"
                                       data-title="' . htmlspecialchars($issue_row['title']) . '"
                                       data-description="' . htmlspecialchars($issue_row['description']) . '"
                                       data-color="' . htmlspecialchars($issue_row['color_hex']) . '"
                                       data-gradient-start="' . htmlspecialchars($issue_row['gradient_start']) . '"
                                       data-gradient-end="' . htmlspecialchars($issue_row['gradient_end']) . '"
                                       data-common-moods="' . htmlspecialchars($issue_row['common_moods']) . '"
                                       data-tags="' . htmlspecialchars($issue_row['tags']) . '">';
                            echo '    <div class="card-icon">';
                            echo '        <img src="' . $image_path . '" alt="' . $alt_text . '">';
                            echo '    </div>';
                            echo '    <h3>' . htmlspecialchars($issue_row['title']) . '</h3>';
                            echo '</div>';
                        }
                    } else {
                        echo "<p>No main issues found.</p>";
                    }
                    ?>
                </div>
            </section>
            <button id="save-mood-issues" class="btn-primary">Save Mood & Issues</button>
            <p id="mood-issue-status" class="save-status"></p>
        </main>

        <!-- Mood Detail Popup -->
        <div id="moodDetailPopup" class="mood-popup">
            <div class="mood-popup-content">
                <h3 id="popupMoodName"></h3>
                <p>Warna suasana hati: <span id="popupMoodColor"></span></p>
                <button id="trackMoodBtn" class="btn-primary">Track Mood</button>
                <button id="closeMoodPopup" class="btn-secondary">Close</button>
            </div>
        </div>

        <!-- Issue Detail Modal -->
        <div id="issueDetailModal" class="modal">
            <div class="modal-content">
                <span class="close-button">&times;</span>
                <h3 id="modalIssueTitle"></h3>
                <p id="modalIssueDescription"></p>
                <div id="modalIssueCommonMoods"></div>
                <div id="modalIssueTags"></div>
                <button id="modalRecommendedTreatmentsBtn" class="btn-primary">Perawatan yang Direkomendasikan</button>
            </div>
        </div>

<?php
require_once 'footer.php';
?>