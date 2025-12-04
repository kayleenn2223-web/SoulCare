<?php
$page_title = 'Dashboard - Mental Health Tracker';
require_once 'header.php';
require_once "config.php";

// Check if user is logged in
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}

$user_id = $_SESSION["user_id"];
?>

        <header class="page-header">
            <h1>Dashboard Mood Tracker</h1>
        </header>

        <main>
            <section class="dashboard-summary">
                <h2 class="section-title">Mood Summary</h2>
                <div class="summary-cards">
                    <?php
                    // Get today's mood
                    $sql_today = "SELECT m.name, m.emoji, m.color_hex, e.created_at
                                  FROM entries e
                                  JOIN moods m ON e.mood_id = m.id
                                  WHERE e.user_id = ? AND DATE(e.created_at) = CURDATE()
                                  ORDER BY e.created_at DESC LIMIT 1";
                    $stmt_today = $conn->prepare($sql_today);
                    $stmt_today->bind_param("i", $user_id);
                    $stmt_today->execute();
                    $result_today = $stmt_today->get_result();
                    
                    if ($result_today->num_rows > 0) {
                        $today_mood = $result_today->fetch_assoc();
                        echo '<div class="summary-card today-mood" style="background-color: ' . $today_mood['color_hex'] . '30; border: 1px solid ' . $today_mood['color_hex'] . ';">';
                        echo '<h3>Mood Hari Ini</h3>';
                        echo '<p class="mood-emoji">' . htmlspecialchars($today_mood['emoji']) . ' ' . htmlspecialchars($today_mood['name']) . '</p>';
                        echo '<p class="mood-time">' . date('H:i', strtotime($today_mood['created_at'])) . '</p>';
                        echo '</div>';
                    } else {
                        echo '<div class="summary-card today-mood" style="background-color: #f0f0f0;">';
                        echo '<h3>Mood Hari Ini</h3>';
                        echo '<p class="mood-emoji">🤔 Belum ada mood hari ini</p>';
                        echo '<a href="index.php" class="btn-primary">Pilih Mood</a>';
                        echo '</div>';
                    }
                    
                    // Get latest mood
                    $sql_latest = "SELECT m.name, m.emoji, m.color_hex, e.created_at
                                   FROM entries e
                                   JOIN moods m ON e.mood_id = m.id
                                   WHERE e.user_id = ?
                                   ORDER BY e.created_at DESC LIMIT 1";
                    $stmt_latest = $conn->prepare($sql_latest);
                    $stmt_latest->bind_param("i", $user_id);
                    $stmt_latest->execute();
                    $result_latest = $stmt_latest->get_result();
                    
                    if ($result_latest->num_rows > 0) {
                        $latest_mood = $result_latest->fetch_assoc();
                        echo '<div class="summary-card latest-mood" style="background-color: ' . $latest_mood['color_hex'] . '30; border: 1px solid ' . $latest_mood['color_hex'] . ';">';
                        echo '<h3>Mood Terakhir</h3>';
                        echo '<p class="mood-emoji">' . htmlspecialchars($latest_mood['emoji']) . ' ' . htmlspecialchars($latest_mood['name']) . '</p>';
                        echo '<p class="mood-time">' . date('d M Y, H:i', strtotime($latest_mood['created_at'])) . '</p>';
                        echo '</div>';
                    } else {
                        echo '<div class="summary-card latest-mood" style="background-color: #f0f0f0;">';
                        echo '<h3>Mood Terakhir</h3>';
                        echo '<p class="mood-emoji">🤔 Belum ada data</p>';
                        echo '<a href="index.php" class="btn-primary">Pilih Mood</a>';
                        echo '</div>';
                    }
                    
                    // Get mood count for this week
                    $sql_week_count = "SELECT COUNT(*) as count
                                       FROM entries e
                                       JOIN moods m ON e.mood_id = m.id
                                       WHERE e.user_id = ?
                                       AND e.created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)";
                    $stmt_week_count = $conn->prepare($sql_week_count);
                    $stmt_week_count->bind_param("i", $user_id);
                    $stmt_week_count->execute();
                    $result_week_count = $stmt_week_count->get_result();
                    $week_count = $result_week_count->fetch_assoc();
                    
                    echo '<div class="summary-card week-summary">';
                    echo '<h3>Update Minggu Ini</h3>';
                    echo '<p class="count-number">' . $week_count['count'] . '</p>';
                    echo '<p class="count-text">Mood Tercatat</p>';
                    echo '</div>';
                    ?>
                </div>
            </section>

            <section class="mood-history">
                <h2 class="section-title">Riwayat Mood</h2>
                <div class="history-list">
                    <?php
                    // Get recent mood entries
                    $sql_recent = "SELECT m.name, m.emoji, m.color_hex, e.title, e.content, e.created_at, i.title as issue_title
                                   FROM entries e
                                   JOIN moods m ON e.mood_id = m.id
                                   LEFT JOIN issues i ON e.issue_id = i.id
                                   WHERE e.user_id = ?
                                   ORDER BY e.created_at DESC LIMIT 10";
                    $stmt_recent = $conn->prepare($sql_recent);
                    $stmt_recent->bind_param("i", $user_id);
                    $stmt_recent->execute();
                    $result_recent = $stmt_recent->get_result();
                    
                    if ($result_recent->num_rows > 0) {
                        while($entry = $result_recent->fetch_assoc()) {
                            echo '<div class="history-item">';
                            echo '<div class="history-mood" style="color: ' . $entry['color_hex'] . ';">';
                            echo '<span class="mood-emoji-small">' . htmlspecialchars($entry['emoji']) . '</span>';
                            echo '<span class="mood-name">' . htmlspecialchars($entry['name']) . '</span>';
                            echo '</div>';
                            echo '<div class="history-details">';
                            echo '<p class="entry-date">' . date('d M Y, H:i', strtotime($entry['created_at'])) . '</p>';
                            if (!empty($entry['issue_title'])) {
                                echo '<p class="entry-issue">Masalah: ' . htmlspecialchars($entry['issue_title']) . '</p>';
                            }
                            if (!empty($entry['title'])) {
                                echo '<p class="entry-title">' . htmlspecialchars($entry['title']) . '</p>';
                            }
                            echo '</div>';
                            echo '</div>';
                        }
                    } else {
                        echo '<p>Belum ada riwayat mood. Mulai lacak mood Anda hari ini!</p>';
                        echo '<a href="index.php" class="btn-primary">Pilih Mood</a>';
                    }
                    ?>
                </div>
            </section>

            <section class="mood-chart">
                <h2 class="section-title">Grafik Mood Mingguan</h2>
                <div id="moodChartContainer" style="width: 100%; height: 300px; border: 1px solid #ddd; border-radius: 10px; padding: 15px; background-color: white;">
                    <canvas id="moodChart"></canvas>
                </div>
            </section>
        </main>

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Fetch mood data from server for the chart
                fetch('get_mood_data.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ days: 7 })
                })
                .then(response => response.json())
                .then(data => {
                    const ctx = document.getElementById('moodChart').getContext('2d');

                    // Assuming mood data includes mapping moods to numeric values
                    // For now, we'll create a chart based on mood names
                    const labels = data.labels || ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
                    const moodValues = data.values || [3, 4, 2, 5, 3, 4, 5]; // Default values

                    const moodChart = new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'Mood Level',
                                data: moodValues,
                                borderColor: 'rgb(75, 192, 192)',
                                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                                tension: 0.1
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                title: {
                                    display: true,
                                    text: 'Mood Anda dalam 7 Hari Terakhir'
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: false,
                                    min: 1,
                                    max: 5,
                                    ticks: {
                                        stepSize: 1
                                    }
                                }
                            }
                        }
                    });
                })
                .catch(error => {
                    console.error('Error fetching mood data:', error);
                    // Fallback to static chart if data fetch fails
                    const ctx = document.getElementById('moodChart').getContext('2d');
                    const moodChart = new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'],
                            datasets: [{
                                label: 'Mood Level',
                                data: [3, 4, 2, 5, 3, 4, 5], // Example values (1-5 scale)
                                borderColor: 'rgb(75, 192, 192)',
                                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                                tension: 0.1
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                title: {
                                    display: true,
                                    text: 'Mood Anda dalam 7 Hari Terakhir'
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: false,
                                    min: 1,
                                    max: 5,
                                    ticks: {
                                        stepSize: 1
                                    }
                                }
                            }
                        }
                    });
                });
            });
        </script>

<?php
require_once 'footer.php';
?>