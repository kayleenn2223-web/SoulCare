<?php
$page_title = 'Treatment Depresi - Mental Health';
require_once 'header.php';
?>

        <header class="page-header">
            <h1>Perawatan Diri dan Aktivitas</h1>
        </header>

        <main>
            <?php
            require_once "config.php"; // Ensure DB connection is available
            $issue_id = $_GET['issue_id'] ?? null; // Get issue_id from URL

            if ($issue_id) {
                // Fetch issue details for recommended treatments header
                $sql_issue_title = "SELECT title FROM issues WHERE id = ?";
                $issue_title = "Masalah Terkait";
                if ($stmt_issue_title = $conn->prepare($sql_issue_title)) {
                    $stmt_issue_title->bind_param("i", $issue_id);
                    $stmt_issue_title->execute();
                    $stmt_issue_title->bind_result($fetched_title);
                    if ($stmt_issue_title->fetch()) {
                        $issue_title = htmlspecialchars($fetched_title);
                    }
                    $stmt_issue_title->close();
                }
                ?>
                <section class="recommended-treatments">
                    <h2 class="section-title">Rekomendasi untuk <?php echo $issue_title; ?></h2>
                    <div class="card-grid treatment-grid">
                        <?php
                        // Fetch recommended treatments for the specific issue
                        $sql_recommended = "SELECT t.id, t.title, t.summary, t.details, im.path AS image_path, im.alt_text, tc.name AS category_name, tc.color_hex AS category_color
                                            FROM treatments t 
                                            LEFT JOIN images im ON t.image_id = im.id 
                                            LEFT JOIN treatment_categories tc ON t.category_id = tc.id
                                            WHERE t.issue_id = ? 
                                            ORDER BY t.title ASC";
                        if ($stmt_recommended = $conn->prepare($sql_recommended)) {
                            $stmt_recommended->bind_param("i", $issue_id);
                            $stmt_recommended->execute();
                            $result_recommended = $stmt_recommended->get_result();

                            if ($result_recommended && $result_recommended->num_rows > 0) {
                                while($row = $result_recommended->fetch_assoc()) {
                                    $image_path = !empty($row['image_path']) ? htmlspecialchars($row['image_path']) : 'images/default-icon.png';
                                    $alt_text = !empty($row['alt_text']) ? htmlspecialchars($row['alt_text']) : htmlspecialchars($row['title']);
                                    $category_tag = !empty($row['category_name']) ? '<span class="treatment-category-tag" style="background-color:' . htmlspecialchars($row['category_color']) . ';">' . htmlspecialchars($row['category_name']) . '</span>' : '';

                                    echo '<div class="card treatment-card" data-treatment-id="' . $row['id'] . '" data-title="' . htmlspecialchars($row['title']) . '" data-summary="' . htmlspecialchars($row['summary']) . '" data-details="' . htmlspecialchars($row['details']) . '">';
                                    echo '    <div class="card-icon">';
                                    echo '        <img src="' . $image_path . '" alt="' . $alt_text . '">';
                                    echo '    </div>';
                                    echo '    <h3>' . htmlspecialchars($row['title']) . '</h3>';
                                    echo '    <p>' . htmlspecialchars($row['summary']) . '</p>';
                                    echo '    ' . $category_tag;
                                    echo '    <div class="progress-tracker">';
                                    echo '        <label><input type="checkbox" class="try-today-checkbox">Sudah dicoba hari ini</label>';
                                    echo '        <span class="weekly-progress">Selesai 0x minggu ini</span>'; // Dynamically updated by JS
                                    echo '    </div>';
                                    echo '</div>';
                                }
                            } else {
                                echo "<p>Tidak ada perawatan yang direkomendasikan untuk masalah ini.</p>";
                            }
                            $stmt_recommended->close();
                        } else {
                            error_log("Failed to prepare recommended treatments statement: " . $conn->error);
                            echo "<p>Error fetching recommended treatments.</p>";
                        }
                        ?>
                    </div>
                </section>
                <hr>
                <?php
            }
            ?>

            <section class="all-treatments">
                <h2 class="section-title">Semua Perawatan & Aktivitas</h2>
                <div class="card-grid treatment-grid">
                    <?php
                    // Fetch all treatments (or filtered if no specific issue_id)
                    $sql_all = "SELECT t.id, t.title, t.summary, t.details, t.issue_id, im.path AS image_path, im.alt_text, tc.name AS category_name, tc.color_hex AS category_color
                                FROM treatments t
                                LEFT JOIN images im ON t.image_id = im.id
                                LEFT JOIN treatment_categories tc ON t.category_id = tc.id ";

                    // If no issue_id was provided, or if the recommended section didn't show all, this covers all bases.
                    $sql_all .= "ORDER BY t.issue_id IS NULL, t.title ASC"; // Show issue-specific treatments first, then general

                    $result_all = $conn->query($sql_all);

                    if ($result_all && $result_all->num_rows > 0) {
                        while($row = $result_all->fetch_assoc()) {
                            $image_path = !empty($row['image_path']) ? htmlspecialchars($row['image_path']) : 'images/default-icon.png';
                            $alt_text = !empty($row['alt_text']) ? htmlspecialchars($row['alt_text']) : htmlspecialchars($row['title']);
                            $category_tag = !empty($row['category_name']) ? '<span class="treatment-category-tag" style="background-color:' . htmlspecialchars($row['category_color']) . ';">' . htmlspecialchars($row['category_name']) . '</span>' : '';

                            // Show issue name if this treatment is issue-specific
                            $issue_info = '';
                            if (!is_null($row['issue_id']) && $row['issue_id'] != 0) {
                                $sql_issue = "SELECT title FROM issues WHERE id = ?";
                                if ($stmt_issue = $conn->prepare($sql_issue)) {
                                    $stmt_issue->bind_param("i", $row['issue_id']);
                                    $stmt_issue->execute();
                                    $result_issue = $stmt_issue->get_result();
                                    if ($result_issue && $result_issue->num_rows > 0) {
                                        $issue_row = $result_issue->fetch_assoc();
                                        $issue_info = '<div class="treatment-issue-info">Masalah: ' . htmlspecialchars($issue_row['title']) . '</div>';
                                    }
                                    $stmt_issue->close();
                                }
                            }

                            echo '<div class="card treatment-card" data-treatment-id="' . $row['id'] . '" data-title="' . htmlspecialchars($row['title']) . '" data-summary="' . htmlspecialchars($row['summary']) . '" data-details="' . htmlspecialchars($row['details']) . '">';
                            echo '    <div class="card-icon">';
                            echo '        <img src="' . $image_path . '" alt="' . $alt_text . '">';
                            echo '    </div>';
                            echo '    <h3>' . htmlspecialchars($row['title']) . '</h3>';
                            echo '    <p>' . htmlspecialchars($row['summary']) . '</p>';
                            echo '    ' . $category_tag;
                            echo '    ' . $issue_info;
                            echo '    <div class="progress-tracker">';
                            echo '        <label><input type="checkbox" class="try-today-checkbox">Sudah dicoba hari ini</label>';
                            echo '        <span class="weekly-progress">Selesai 0x minggu ini</span>'; // Dynamically updated by JS
                            echo '    </div>';
                            echo '</div>';
                        }
                    } else {
                        echo "<p>No treatment activities found.</p>";
                    }
                    ?>
                </div>
            </section>

            <!-- Add Custom Treatment Section -->
            <section class="add-treatment">
                <h2 class="section-title">Tambahkan Perawatan Sendiri</h2>
                <div class="add-treatment-form">
                    <form id="customTreatmentForm">
                        <div class="form-group">
                            <label for="treatmentTitle">Nama Perawatan:</label>
                            <input type="text" id="treatmentTitle" name="treatmentTitle" required>
                        </div>

                        <div class="form-group">
                            <label for="treatmentSummary">Deskripsi Singkat:</label>
                            <textarea id="treatmentSummary" name="treatmentSummary" required></textarea>
                        </div>

                        <div class="form-group">
                            <label for="treatmentDetails">Detail Perawatan:</label>
                            <textarea id="treatmentDetails" name="treatmentDetails" required></textarea>
                        </div>

                        <div class="form-group">
                            <label for="treatmentCategory">Kategori:</label>
                            <select id="treatmentCategory" name="treatmentCategory">
                                <option value="">Pilih Kategori</option>
                                <?php
                                $sql_categories = "SELECT id, name FROM treatment_categories ORDER BY name";
                                $result_categories = $conn->query($sql_categories);
                                if ($result_categories && $result_categories->num_rows > 0) {
                                    while($cat_row = $result_categories->fetch_assoc()) {
                                        echo '<option value="' . $cat_row['id'] . '">' . htmlspecialchars($cat_row['name']) . '</option>';
                                    }
                                }
                                ?>
                            </select>
                        </div>

                        <button type="submit" class="btn-primary">Tambahkan Perawatan</button>
                    </form>
                </div>
            </section>
        </main>

        <!-- Treatment Detail Modal -->
        <div id="treatmentDetailModal" class="modal">
            <div class="modal-content">
                <span class="close-button">&times;</span>
                <h3 id="modalTreatmentTitle"></h3>
                <p id="modalTreatmentSummary"></p>
                <p id="modalTreatmentDetails"></p>
                <div id="modalTreatmentCategory"></div>
                <!-- Progress tracker can be displayed here or in main card -->
            </div>
        </div>

<?php
require_once 'footer.php';
?>