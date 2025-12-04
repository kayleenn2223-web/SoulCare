document.addEventListener('DOMContentLoaded', () => {
    // Utility function to show status messages
    function showStatus(elementId, message, type) {
        const statusElement = document.getElementById(elementId);
        if (statusElement) {
            statusElement.textContent = message;
            statusElement.style.color = type === 'error' ? 'var(--accent-color)' : 'var(--primary-color)';
            setTimeout(() => {
                statusElement.textContent = '';
            }, 3000);
        }
    }

    // Active navigation link handler
    const currentPage = window.location.pathname.split('/').pop();
    const navLinks = document.querySelectorAll('.main-nav .nav-link');
    navLinks.forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('href').split('/').pop() === currentPage) { // Compare only file names
            link.classList.add('active');
        }
    });

    // --- Tracker Page Logic (index.php) ---
    if (currentPage === 'index.php') {
        const moodOptions = document.querySelectorAll('.mood-selector .mood-option');
        const issueCards = document.querySelectorAll('.issue-card');
        const saveMoodIssuesBtn = document.getElementById('save-mood-issues');
        
        // Mood Detail Popup elements
        const moodDetailPopup = document.getElementById('moodDetailPopup');
        const popupMoodName = document.getElementById('popupMoodName');
        const popupMoodColor = document.getElementById('popupMoodColor');
        const trackMoodBtn = document.getElementById('trackMoodBtn');
        const closeMoodPopup = document.getElementById('closeMoodPopup');

        // Issue Detail Modal elements
        const issueDetailModal = document.getElementById('issueDetailModal');
        const modalIssueTitle = document.getElementById('modalIssueTitle');
        const modalIssueDescription = document.getElementById('modalIssueDescription');
        const modalIssueCommonMoods = document.getElementById('modalIssueCommonMoods');
        const modalIssueTags = document.getElementById('modalIssueTags');
        const modalRecommendedTreatmentsBtn = document.getElementById('modalRecommendedTreatmentsBtn');
        const closeIssueModalBtn = issueDetailModal ? issueDetailModal.querySelector('.close-button') : null;

        let currentSelectedMoodElement = null; // Store the mood option element that was clicked
        let selectedMoodId = null; // Store the mood ID for saving
        let selectedMoodName = ''; // Store the mood name for saving
        let selectedIssueIds = [];
        let currentSelectedIssueId = null; // Store the ID of the issue currently displayed in modal

        // Optional: Audio for click feedback
        // const clickSound = new Audio('assets/click.mp3'); // Assuming an assets folder for sound, will be 'images/click.mp3' or similar

        // Haptic feedback function
        function triggerHapticFeedback() {
            if (navigator.vibrate) {
                navigator.vibrate(50); // Vibrate for 50ms
            }
        }

        // Mood selection (enhanced with animations and popup)
        moodOptions.forEach(option => {
            option.addEventListener('click', () => {
                // Reset previous selection visuals
                if (currentSelectedMoodElement) {
                    currentSelectedMoodElement.classList.remove('selected', 'animated');
                    currentSelectedMoodElement.style.boxShadow = ''; // Remove glow
                }

                currentSelectedMoodElement = option;
                selectedMoodId = option.dataset.moodId;
                selectedMoodName = option.dataset.mood;

                // Visual effects
                option.classList.add('selected'); // Keep selected state for styling
                option.classList.add('animated'); // Trigger CSS animation (e.g., bounce)
                // Apply glow effect
                if (option.dataset.color) {
                    option.style.boxShadow = `0 0 15px 5px ${option.dataset.color}50`; // 50 is for transparency
                }

                // Play sound (if uncommented and asset exists)
                // clickSound.play().catch(e => console.error("Error playing sound:", e));

                // Haptic feedback
                triggerHapticFeedback();

                // Populate and show popup
                popupMoodName.textContent = selectedMoodName;
                popupMoodColor.textContent = option.dataset.color; // Display the hex color
                moodDetailPopup.style.backgroundColor = option.dataset.color + "30"; // Set background of popup itself, slightly transparent
                moodDetailPopup.classList.add('active');
            });
        });

        // Close Mood Popup
        if (closeMoodPopup) {
            closeMoodPopup.addEventListener('click', () => {
                moodDetailPopup.classList.remove('active');
                if (currentSelectedMoodElement) {
                    currentSelectedMoodElement.classList.remove('selected', 'animated');
                    currentSelectedMoodElement.style.boxShadow = ''; // Remove glow
                }
                selectedMoodName = ''; // Clear selected mood for next interaction
                selectedMoodId = null;
            });
        }

        // Track Mood Button in Popup
        if (trackMoodBtn) {
            trackMoodBtn.addEventListener('click', () => {
                if (!selectedMoodName) {
                    showStatus('mood-issue-status', 'No mood selected to track.', 'error');
                    return;
                }

                fetch('save_mood_data.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ mood: selectedMoodName, issues: selectedIssueIds }), // Pass issues too
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showStatus('mood-issue-status', 'Mood saved successfully!', 'success');
                        moodDetailPopup.classList.remove('active'); // Close popup
                        // Reset selections
                        if (currentSelectedMoodElement) {
                            currentSelectedMoodElement.classList.remove('selected', 'animated');
                            currentSelectedMoodElement.style.boxShadow = ''; // Remove glow
                        }
                        issueCards.forEach(card => card.classList.remove('selected'));
                        selectedMoodName = '';
                        selectedMoodId = null;
                        selectedIssueIds = [];
                    } else {
                        showStatus('mood-issue-status', data.message || 'Error saving mood.', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showStatus('mood-issue-status', 'An unexpected error occurred.', 'error');
                });
            });
        }

        // Issue selection (enhanced with modal)
        issueCards.forEach(card => {
            card.addEventListener('click', () => {
                // Reset previous issue card visuals if any
                issueCards.forEach(c => {
                    c.classList.remove('issue-selected', 'issue-animated');
                    c.style.borderColor = ''; // Remove border color
                    c.style.background = ''; // Remove gradient
                    // Remove wiggle animation if implemented via JS
                });

                // Apply selected styles
                card.classList.add('issue-selected', 'issue-animated');
                // Apply border color and gradient
                if (card.dataset.color) {
                    card.style.borderColor = card.dataset.color; // Border color
                }
                if (card.dataset.gradientStart && card.dataset.gradientEnd) {
                    card.style.background = `linear-gradient(to bottom right, ${card.dataset.gradientStart}, ${card.dataset.gradientEnd})`;
                }

                // Populate and show issue detail modal
                currentSelectedIssueId = card.dataset.issueId;
                modalIssueTitle.textContent = card.dataset.title;
                modalIssueDescription.textContent = card.dataset.description;
                
                // Display common moods
                modalIssueCommonMoods.innerHTML = 'Common Moods: ';
                if (card.dataset.commonMoods) {
                    card.dataset.commonMoods.split(',').forEach(mood => {
                        modalIssueCommonMoods.innerHTML += `<span style="background-color: var(--pastel-mint); padding: 5px 10px; border-radius: 15px; margin-right: 5px;">#${mood.trim()}</span>`;
                    });
                } else {
                    modalIssueCommonMoods.innerHTML += 'None';
                }

                // Display tags
                modalIssueTags.innerHTML = 'Tags: ';
                if (card.dataset.tags) {
                    card.dataset.tags.split(',').forEach(tag => {
                        modalIssueTags.innerHTML += `<span style="background-color: var(--pastel-mint); padding: 5px 10px; border-radius: 15px; margin-right: 5px;">#${tag.trim()}</span>`;
                    });
                } else {
                    modalIssueTags.innerHTML += 'None';
                }

                issueDetailModal.classList.add('active');
                triggerHapticFeedback(); // Haptic feedback for issue card click
            });
        });

        // Close Issue Detail Modal
        if (closeIssueModalBtn) {
            closeIssueModalBtn.addEventListener('click', () => {
                issueDetailModal.classList.remove('active');
                issueCards.forEach(c => {
                    c.classList.remove('issue-selected', 'issue-animated');
                    c.style.borderColor = '';
                    c.style.background = '';
                });
                currentSelectedIssueId = null;
            });
        }

        // Close modal when clicking outside
        window.addEventListener('click', (event) => {
            if (event.target === issueDetailModal) {
                issueDetailModal.classList.remove('active');
                issueCards.forEach(c => {
                    c.classList.remove('issue-selected', 'issue-animated');
                    c.style.borderColor = '';
                    c.style.background = '';
                });
                currentSelectedIssueId = null;
            }
        });

        // Recommended Treatments Button
        if (modalRecommendedTreatmentsBtn) {
            modalRecommendedTreatmentsBtn.addEventListener('click', () => {
                if (currentSelectedIssueId) {
                    window.location.href = `treatment.php?issue_id=${currentSelectedIssueId}`;
                }
            });
        }

        // Update saveMoodIssuesBtn to save mood and issues directly without requiring popup
        if (saveMoodIssuesBtn) {
            saveMoodIssuesBtn.addEventListener('click', () => {
                if (!selectedMoodName) {
                    showStatus('mood-issue-status', 'Please select a mood first.', 'error');
                    // Show the popup if no mood is selected to guide the user
                    if (currentSelectedMoodElement) {
                        popupMoodName.textContent = selectedMoodName;
                        popupMoodColor.textContent = currentSelectedMoodElement.dataset.color;
                        moodDetailPopup.style.backgroundColor = currentSelectedMoodElement.dataset.color + "30";
                        moodDetailPopup.classList.add('active');
                    }
                    return;
                }

                // Save mood and issues via AJAX
                fetch('save_mood_data.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        mood: selectedMoodName,
                        issues: selectedIssueIds
                    }),
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showStatus('mood-issue-status', 'Mood and issues saved successfully!', 'success');
                        // Reset selections
                        if (currentSelectedMoodElement) {
                            currentSelectedMoodElement.classList.remove('selected', 'animated');
                            currentSelectedMoodElement.style.boxShadow = ''; // Remove glow
                        }
                        issueCards.forEach(card => card.classList.remove('selected'));
                        selectedMoodName = '';
                        selectedMoodId = null;
                        selectedIssueIds = [];
                        // Optionally redirect to dashboard or journal
                        // setTimeout(() => {
                        //     window.location.href = 'dashboard.php';
                        // }, 1500);
                    } else {
                        showStatus('mood-issue-status', data.message || 'Error saving mood and issues.', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showStatus('mood-issue-status', 'An unexpected error occurred.', 'error');
                });
            });
        }
    }

    // --- Journal Page Logic (jurnal.php) ---
    if (currentPage === 'jurnal.php') {
        const journalTextarea = document.getElementById('journal-text');
        const saveJournalBtn = document.getElementById('save-journal');
        const saveStatusElement = document.getElementById('save-status');

        const templateButtons = document.querySelectorAll('.template-btn');
        const stickerOptions = document.querySelectorAll('.sticker-option');
        const colorOptions = document.querySelectorAll('.color-option');
        const journalContainer = document.querySelector('.journal-container'); // To change background color

        // Voice Journal elements
        const recordBtn = document.getElementById('recordBtn');
        const stopBtn = document.getElementById('stopBtn');
        const playBtn = document.getElementById('playBtn');
        const saveVoiceBtn = document.getElementById('saveVoiceBtn');
        const audioPlayback = document.getElementById('audioPlayback');

        let mediaRecorder;
        let audioChunks = [];
        let audioBlob = null; // Store the audio blob
        
        let selectedTemplateId = null;
        let selectedStickerId = null;
        let selectedBackgroundColor = null; // Storing the CSS variable name or hex

        // Helper to get today's mood from PHP-generated badge
        const initialMoodBadge = document.querySelector('.journal-mood-badge .mood-badge');
        let selectedMoodJournal = initialMoodBadge ? initialMoodBadge.textContent.replace('🤔', '').trim().split(' ')[0] : ''; // Get just the mood name

        // Journal Template selection
        templateButtons.forEach(button => {
            button.addEventListener('click', () => {
                templateButtons.forEach(btn => btn.classList.remove('selected'));
                button.classList.add('selected');
                selectedTemplateId = button.dataset.id;
                journalTextarea.value = button.dataset.content; // Populate textarea with template content
                // Optionally set title from template: journalTitle.value = button.dataset.title;
            });
        });

        // Function to make an element draggable
        function makeDraggable(element) {
            let pos1 = 0, pos2 = 0, pos3 = 0, pos4 = 0;
            let isDragging = false;

            // Make it draggable using mouse
            element.addEventListener('mousedown', dragMouseDown);

            function dragMouseDown(e) {
                e = e || window.event;
                e.preventDefault();
                isDragging = true;

                // get the mouse cursor position at startup:
                pos3 = e.clientX;
                pos4 = e.clientY;

                document.addEventListener('mouseup', closeDragElement);
                // call a function whenever the cursor moves:
                document.addEventListener('mousemove', elementDrag);
            }

            function elementDrag(e) {
                if (!isDragging) return;

                e = e || window.event;
                e.preventDefault();

                // calculate the new cursor position:
                pos1 = pos3 - e.clientX;
                pos2 = pos4 - e.clientY;
                pos3 = e.clientX;
                pos4 = e.clientY;

                // set the element's new position:
                element.style.top = (element.offsetTop - pos2) + "px";
                element.style.left = (element.offsetLeft - pos1) + "px";
            }

            function closeDragElement() {
                isDragging = false;
                // stop moving when mouse button is released:
                document.removeEventListener('mouseup', closeDragElement);
                document.removeEventListener('mousemove', elementDrag);
            }
        }

        // Sticker selection and placement functionality
        stickerOptions.forEach(sticker => {
            // Add click event for selection only
            sticker.addEventListener('click', function(e) {
                e.stopPropagation(); // Prevent event bubbling
                // Toggle selection instead of single select
                if (sticker.classList.contains('selected')) {
                    sticker.classList.remove('selected');
                    // If unselecting, clear the selected sticker ID only if this was the selected one
                    if (selectedStickerId === sticker.dataset.stickerId) {
                        selectedStickerId = null;
                    }
                } else {
                    // Don't use single selection anymore - allow multiple
                    sticker.classList.add('selected');
                    selectedStickerId = sticker.dataset.stickerId;
                }

                // Add floating animation effect when clicked
                sticker.style.transform = 'scale(1.5) rotate(15deg)';
                setTimeout(() => {
                    if (!sticker.classList.contains('selected')) {
                        sticker.style.transform = '';
                    }
                }, 300);
            });

            // Add sticker to journal area with click
            sticker.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation(); // Prevent event bubbling
                // Add a small delay to avoid conflict with selection
                setTimeout(() => {
                    addStickerToJournal(sticker);
                }, 150);
            });
        });

        // Function to add sticker to journal
        function addStickerToJournal(stickerElement) {
            const canvas = document.getElementById('sticker-canvas');
            const placedSticker = document.createElement('div');
            placedSticker.className = 'placed-sticker';
            placedSticker.textContent = stickerElement.textContent;
            placedSticker.dataset.stickerId = stickerElement.dataset.stickerId;
            placedSticker.draggable = true; // Make it draggable

            // Position the new sticker randomly in the canvas
            const maxX = canvas.offsetWidth - 40;
            const maxY = canvas.clientHeight - 40;
            const randomX = Math.floor(Math.random() * maxX);
            const randomY = Math.floor(Math.random() * maxY);

            placedSticker.style.left = `${randomX}px`;
            placedSticker.style.top = `${randomY}px`;

            // Clear the placeholder text
            canvas.innerHTML = '';
            canvas.appendChild(placedSticker);

            // Make the placed sticker draggable
            makeDraggable(placedSticker);

            // Add click to remove functionality
            placedSticker.addEventListener('click', function(e) {
                e.stopPropagation(); // Prevent event bubbling
                if (confirm('Hapus stiker ini?')) {
                    placedSticker.remove();
                    // If canvas is empty, add the placeholder back
                    if (canvas.children.length === 0) {
                        const placeholder = document.createElement('p');
                        placeholder.style.textAlign = 'center';
                        placeholder.style.padding = '35px 0';
                        placeholder.style.color = 'var(--dark-pastel-text)';
                        placeholder.textContent = 'Tarik stiker ke sini untuk menempelkannya';
                        canvas.appendChild(placeholder);
                    }
                }
            });
        }

        // Background Color selection
        colorOptions.forEach(color => {
            color.addEventListener('click', () => {
                colorOptions.forEach(c => c.classList.remove('selected'));
                color.classList.add('selected');
                selectedBackgroundColor = color.dataset.color;
                journalContainer.style.backgroundColor = selectedBackgroundColor;
            });
        });

        // Set default background color to the first option initially selected
        if (colorOptions.length > 0) {
            const defaultColor = colorOptions[0];
            selectedBackgroundColor = defaultColor.dataset.color;
            journalContainer.style.backgroundColor = selectedBackgroundColor;
        }

        // Voice Journaling Logic
        if (recordBtn) { // Check if voice journaling elements exist
            recordBtn.addEventListener('click', async () => {
                try {
                    const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
                    mediaRecorder = new MediaRecorder(stream);
                    mediaRecorder.ondataavailable = event => {
                        audioChunks.push(event.data);
                    };
                    mediaRecorder.onstop = () => {
                        audioBlob = new Blob(audioChunks, { type: 'audio/webm' });
                        const audioUrl = URL.createObjectURL(audioBlob);
                        audioPlayback.src = audioUrl;
                        audioPlayback.load();
                        playBtn.disabled = false;
                        saveVoiceBtn.disabled = false;
                        audioChunks = []; // Clear for next recording
                    };
                    mediaRecorder.start();
                    recordBtn.disabled = true;
                    stopBtn.disabled = false;
                } catch (err) {
                    console.error('Error accessing microphone:', err);
                    showStatus('save-status', 'Microphone access denied or error.', 'error');
                }
            });

            stopBtn.addEventListener('click', () => {
                mediaRecorder.stop();
                recordBtn.disabled = false;
                stopBtn.disabled = true;
            });

            playBtn.addEventListener('click', () => {
                audioPlayback.play();
            });

            saveVoiceBtn.addEventListener('click', async () => {
                if (!audioBlob) {
                    showStatus('save-status', 'No voice recording to save.', 'error');
                    return;
                }

                // Prepare FormData for sending audio blob
                const formData = new FormData();
                formData.append('mood', selectedMoodJournal);
                formData.append('content', journalTextarea.value); // Include the text content
                formData.append('title', selectedTemplateId ? templateButtons[selectedTemplateId-1].dataset.title : 'Voice Journal Entry');
                formData.append('tags', journalTextarea.value.split(' ').filter(word => word.startsWith('#')).join(',')); // Extract hashtags from text
                formData.append('audio', audioBlob, 'journal_voice.webm');

                showStatus('save-status', 'Saving voice journal...', 'success');
                fetch('save_voice_journal.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showStatus('save-status', 'Voice journal saved!', 'success');
                        audioPlayback.src = '';
                        saveVoiceBtn.disabled = true;
                        playBtn.disabled = true;
                        // Reset the recording state
                        audioBlob = null;
                        // Optionally reload the page to show the new entry
                        // location.reload();
                    } else {
                        showStatus('save-status', data.message || 'Error saving voice journal.', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showStatus('save-status', 'An unexpected error occurred during voice save.', 'error');
                });
            });
        }

        // Save Journal Entry (AJAX) - Updated
        if (saveJournalBtn) {
            saveJournalBtn.addEventListener('click', () => {
                const entryContent = journalTextarea.value.trim();
                const entryTitle = selectedTemplateId ? templateButtons[selectedTemplateId-1].dataset.title : ''; // Simple title from template

                if (entryContent === '') {
                    showStatus('save-status', 'Journal cannot be empty.', 'error');
                    return;
                }
                if (selectedMoodJournal === '') {
                    showStatus('save-status', 'Please select your mood for the journal.', 'error');
                    return;
                }

                // Get placed stickers from the canvas
                const placedStickers = [];
                const canvas = document.getElementById('sticker-canvas');
                const canvasStickers = canvas.querySelectorAll('.placed-sticker');
                canvasStickers.forEach(sticker => {
                    placedStickers.push({
                        id: sticker.dataset.stickerId,
                        text: sticker.textContent,
                        position: {
                            left: sticker.style.left,
                            top: sticker.style.top
                        }
                    });
                });

                fetch('save_journal_data.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        title: entryTitle, // Add title
                        content: entryContent, // Map entry_text to content
                        mood: selectedMoodJournal,
                        tags: entryContent.split(' ').filter(word => word.startsWith('#')), // Extract hashtags from text
                        // issue_id: selectedIssueId (if tracker page issue is passed here, needs more state management)
                        sticker_id: selectedStickerId,
                        background_color: selectedBackgroundColor,
                        placed_stickers: placedStickers
                    }),
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showStatus('save-status', 'Journal entry saved successfully!', 'success');
                        // Optional: Reset form
                        journalTextarea.value = '';
                        templateButtons.forEach(btn => btn.classList.remove('selected'));
                        stickerOptions.forEach(s => s.classList.remove('selected'));
                        colorOptions.forEach(c => c.classList.remove('selected'));
                        journalContainer.style.backgroundColor = ''; // Reset background
                        selectedTemplateId = null;
                        selectedStickerId = null;
                        selectedBackgroundColor = null;
                        // Reload entries or clear current form
                        location.reload(); // Simple way to refresh entries list
                    } else {
                        showStatus('save-status', data.message || 'Error saving journal entry.', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showStatus('save-status', 'An unexpected error occurred.', 'error');
                });
            });
        }
    }

    // --- Treatment Page Logic (treatment.php) ---
    if (currentPage === 'treatment.php') {
        const treatmentCards = document.querySelectorAll('.treatment-card');
        const treatmentDetailModal = document.getElementById('treatmentDetailModal');
        const modalTreatmentTitle = document.getElementById('modalTreatmentTitle');
        const modalTreatmentSummary = document.getElementById('modalTreatmentSummary');
        const modalTreatmentDetails = document.getElementById('modalTreatmentDetails');
        const modalTreatmentCategory = document.getElementById('modalTreatmentCategory');
        const closeTreatmentModalBtn = treatmentDetailModal ? treatmentDetailModal.querySelector('.close-button') : null;

        // Haptic feedback function (re-used from index.php)
        function triggerHapticFeedback() {
            if (navigator.vibrate) {
                navigator.vibrate(50); // Vibrate for 50ms
            }
        }

        // Treatment Card Click Handler
        treatmentCards.forEach(card => {
            card.addEventListener('click', () => {
                // Reset previous selection visuals if any
                treatmentCards.forEach(c => c.classList.remove('treatment-selected', 'treatment-animated'));

                // Apply selected styles
                card.classList.add('treatment-selected', 'treatment-animated');
                // Animation for image inside card can be done with CSS based on .treatment-animated class

                // Populate and show treatment detail modal
                modalTreatmentTitle.textContent = card.dataset.title;
                modalTreatmentSummary.textContent = card.dataset.summary;
                modalTreatmentDetails.textContent = card.dataset.details;
                
                // Display category
                modalTreatmentCategory.innerHTML = '';
                if (card.querySelector('.treatment-category-tag')) {
                    modalTreatmentCategory.appendChild(card.querySelector('.treatment-category-tag').cloneNode(true));
                }

                treatmentDetailModal.classList.add('active');
                triggerHapticFeedback(); // Haptic feedback for treatment card click
            });
        });

        // Close Treatment Detail Modal
        if (closeTreatmentModalBtn) {
            closeTreatmentModalBtn.addEventListener('click', () => {
                treatmentDetailModal.classList.remove('active');
                treatmentCards.forEach(c => c.classList.remove('treatment-selected', 'treatment-animated'));
            });
        }

        // Close modal when clicking outside
        window.addEventListener('click', (event) => {
            if (event.target === treatmentDetailModal) {
                treatmentDetailModal.classList.remove('active');
                treatmentCards.forEach(c => c.classList.remove('treatment-selected', 'treatment-animated'));
            }
        });

        // Progress Tracking Logic
        const tryTodayCheckboxes = document.querySelectorAll('.try-today-checkbox');
        tryTodayCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', () => {
                const treatmentCard = checkbox.closest('.treatment-card');
                const treatmentId = treatmentCard.dataset.treatmentId;
                const isChecked = checkbox.checked;

                // Send AJAX request to save progress
                fetch('save_user_activity.php', { // This endpoint needs to be created
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ treatment_id: treatmentId, action: isChecked ? 'checked' : 'unchecked' }),
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Update weekly progress display
                        const weeklyProgressSpan = treatmentCard.querySelector('.weekly-progress');
                        // Assuming backend returns updated count
                        if (data.updated_count !== undefined) {
                            weeklyProgressSpan.textContent = `Selesai ${data.updated_count}x minggu ini`;
                        } else {
                            // Simple toggle visual if no count returned
                            weeklyProgressSpan.textContent = isChecked ? 'Selesai 1x hari ini' : 'Belum selesai';
                        }
                        showStatus('global-status', `Activity for ${treatmentCard.dataset.title} updated!`, 'success');
                    } else {
                        showStatus('global-status', data.message || 'Error updating activity.', 'error');
                        checkbox.checked = !isChecked; // Revert checkbox state on error
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showStatus('global-status', 'An unexpected error occurred.', 'error');
                    checkbox.checked = !isChecked; // Revert checkbox state on error
                });
            });
        });

        // Handle custom treatment form submission
        const customTreatmentForm = document.getElementById('customTreatmentForm');
        if (customTreatmentForm) {
            customTreatmentForm.addEventListener('submit', function(e) {
                e.preventDefault();

                const title = document.getElementById('treatmentTitle').value;
                const summary = document.getElementById('treatmentSummary').value;
                const details = document.getElementById('treatmentDetails').value;
                const categoryId = document.getElementById('treatmentCategory').value;

                // Validate form
                if (!title || !summary || !details) {
                    showStatus('global-status', 'Please fill in all required fields.', 'error');
                    return;
                }

                // Prepare data
                const treatmentData = {
                    title: title,
                    summary: summary,
                    details: details
                };

                // Add category ID if selected
                if (categoryId) {
                    treatmentData.category_id = parseInt(categoryId);
                }

                // Send to server
                fetch('add_custom_treatment.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(treatmentData)
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showStatus('global-status', 'Custom treatment added successfully!', 'success');
                        // Reset form
                        customTreatmentForm.reset();
                        // Optionally reload the page to show the new treatment
                        location.reload();
                    } else {
                        showStatus('global-status', data.message || 'Error adding treatment.', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showStatus('global-status', 'An unexpected error occurred.', 'error');
                });
            });
        }
    }

    // --- Chatbot Page Logic (chatbot.php) ---
    if (currentPage === 'chatbot.php') {
        const chatWindow = document.getElementById('chat-window');
        const chatInput = document.getElementById('chat-input');
        const sendChatBtn = document.getElementById('send-chat-btn');
        let chatSessionId = null; // Store current chat session ID

        // Function to append message to chat window
        function appendMessage(sender, message, isLoading = false) {
            const messageDiv = document.createElement('div');
            messageDiv.classList.add('chat-message', sender);
            if (isLoading) {
                messageDiv.classList.add('loading');
                messageDiv.innerHTML = '<p>...</p>'; // Simple loading indicator
            } else {
                messageDiv.innerHTML = `<p>${message}</p>`;
            }
            chatWindow.appendChild(messageDiv);
            chatWindow.scrollTop = chatWindow.scrollHeight; // Scroll to bottom
            return messageDiv; // Return element for potential updates (e.g., loading state)
        }

        // Function to send message to API
        async function sendMessageToBot(message) {
            if (message.trim() === '') return;

            // Disable input while processing
            chatInput.disabled = true;
            sendChatBtn.disabled = true;

            // Append user message
            appendMessage('user', message);
            chatInput.value = ''; // Clear input

            // Show loading indicator
            const loadingMessage = appendMessage('bot', '...', true);

            try {
                const response = await fetch('api_chatbot.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ message: message, session_id: chatSessionId }),
                });

                const data = await response.json();

                // Remove loading indicator
                loadingMessage.remove();

                if (data.success) {
                    appendMessage('bot', data.reply);
                    chatSessionId = data.session_id; // Update session ID
                } else {
                    appendMessage('bot', `Error: ${data.message}`);
                }
            } catch (error) {
                console.error('Error sending message to bot:', error);
                loadingMessage.remove(); // Remove loading indicator on error
                appendMessage('bot', 'Maaf, terjadi kesalahan saat menghubungi AI. Silakan coba lagi.');
            } finally {
                // Re-enable input
                chatInput.disabled = false;
                sendChatBtn.disabled = false;
                chatInput.focus(); // Focus back to input
            }
        }

        // Event listener for send button
        if (sendChatBtn) {
            sendChatBtn.addEventListener('click', (e) => {
                e.preventDefault();
                sendMessageToBot(chatInput.value);
            });
        }

        // Event listener for Enter key in input field
        if (chatInput) {
            chatInput.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault(); // Prevent form submission
                    sendMessageToBot(chatInput.value);
                }
            });
        }

        // Load previous chat history when page loads
        window.addEventListener('load', async function() {
            try {
                // We'll implement a simple approach to load recent conversation
                // This requires a new API endpoint to fetch history
                if (chatSessionId) {
                    const response = await fetch('get_chat_history.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({ session_id: chatSessionId }),
                    });

                    const data = await response.json();
                    if (data.success && data.messages) {
                        data.messages.forEach(msg => {
                            appendMessage(msg.sender, msg.content);
                        });
                    }
                }
            } catch (error) {
                // If history loading fails, continue with new chat
                console.log('No previous chat history found, starting fresh.');
            }
        });
    }
});

