
document.addEventListener('DOMContentLoaded', function () {

    const app = document.getElementById('assessmentApp');

    if (!app) return;

    const totalSteps = Number(app.dataset.totalSteps || 0);

    if (totalSteps === 0) return;

    const routineId = Number(app.dataset.routineId);
    const objectId = Number(app.dataset.objectId);
    const saveUrl = app.dataset.saveUrl;
    const csrfToken = app.dataset.csrfToken;

    let currentIndex = 0;
    let startedAt = Date.now();

    let totalTaps = 0;
    let wrongTaps = 0;
    let stepMistakes = {};

    let activeAssessmentAudio = null;
    let assessmentCompleted = false;
    let savingResult = false;

    const feedbackVoices = JSON.parse(
        app.dataset.feedbackAudio || '{}'
    );

    const promptBubble = document.getElementById('promptBubble');
    const promptEmoji = document.getElementById('promptEmoji');
    const promptText = document.getElementById('promptText');

    const promptSoundButton = document.getElementById('promptSoundButton');

    const choicesGrid = document.getElementById('choicesGrid');
    const resultCard = document.getElementById('resultCard');

    const restartButton = document.getElementById('restartButton');
    const saveStatus = document.getElementById('assessmentSaveStatus');


    // =========================================
    // AUDIO
    // =========================================

    function playAssessmentAudio(audioUrl, onEnded = null) {

        if (!audioUrl) {
            if (onEnded) onEnded();
            return;
        }

        if (activeAssessmentAudio) {
            activeAssessmentAudio.pause();
            activeAssessmentAudio.currentTime = 0;
        }

        activeAssessmentAudio = new Audio(audioUrl);
        activeAssessmentAudio.volume = 1;

        if (onEnded) {
            activeAssessmentAudio.onended = onEnded;
            activeAssessmentAudio.onerror = onEnded;
        }

        activeAssessmentAudio.play().catch(error => {

            console.log('Audio blocked:', error);

            if (onEnded) onEnded();

        });
    }


    function stopAssessmentAudio() {

        if (activeAssessmentAudio) {
            activeAssessmentAudio.pause();
            activeAssessmentAudio.currentTime = 0;
            activeAssessmentAudio = null;
        }

    }


    // =========================================
    // PROMPT AUDIO
    // =========================================

    function getPromptVoice() {

        if (currentIndex === 0) {
            return feedbackVoices.promptFirst;
        }

        if (currentIndex === totalSteps - 1) {
            return feedbackVoices.promptLast;
        }

        return feedbackVoices.promptNext;

    }


    function playCurrentPromptVoice() {

        playAssessmentAudio(getPromptVoice());

    }


    promptSoundButton?.addEventListener('click', function () {

        playCurrentPromptVoice();

    });


    // =========================================
    // CHOICE AUDIO
    // =========================================

    document.querySelectorAll('.choice-sound-btn').forEach(button => {

        button.addEventListener('click', function (event) {

            event.preventDefault();
            event.stopPropagation();

            playAssessmentAudio(this.dataset.audio);

        });

    });


    // =========================================
    // SHUFFLE CHOICES
    // =========================================

    function shuffleChoices() {

        if (!choicesGrid) return;

        const columns = Array.from(
            choicesGrid.querySelectorAll('.choice-col')
        );

        for (let i = columns.length - 1; i > 0; i--) {

            const j = Math.floor(Math.random() * (i + 1));

            [columns[i], columns[j]] = [columns[j], columns[i]];

        }

        columns.forEach((column, index) => {

            column.style.order = index;

        });

    }


    // =========================================
    // UPDATE PROMPT
    // =========================================

    function updatePrompt(shouldSpeak = false) {

        promptBubble.classList.remove(
            'is-gentle-retry',
            'is-yay'
        );

        if (currentIndex === 0) {

            promptEmoji.textContent = '👉';

            promptText.innerHTML =
                'What do we do <strong>FIRST</strong>?';

        } else if (currentIndex === totalSteps - 1) {

            promptEmoji.textContent = '🎯';

            promptText.innerHTML =
                'What do we do <strong>LAST</strong>?';

        } else {

            promptEmoji.textContent = '✨';

            promptText.innerHTML =
                `Great! What is <strong>Step ${currentIndex + 1}</strong>?`;

        }

        if (shouldSpeak) {
            playCurrentPromptVoice();
        }

    }


    // =========================================
    // FILL TARGET SLOT
    // =========================================

    function fillTargetSlot(index, instruction) {

        const slot = document.getElementById(`slot-${index}`);

        const slotContent = document.getElementById(
            `slot-content-${index}`
        );

        if (!slot || !slotContent) return;

        slot.classList.remove('is-current');
        slot.classList.add('is-filled');

        slotContent.replaceChildren();

        const checkIcon = document.createElement('i');

        checkIcon.className =
            'bi bi-check-circle-fill slot-check-icon d-block';

        const instructionText = document.createElement('div');

        instructionText.className = 'slot-filled-text';
        instructionText.textContent = instruction;

        slotContent.appendChild(checkIcon);
        slotContent.appendChild(instructionText);

    }


    // =========================================
    // SAVE ASSESSMENT RESULT
    // =========================================

    async function saveAssessmentResult() {

        if (savingResult || assessmentCompleted) return;

        savingResult = true;
        assessmentCompleted = true;

        if (saveStatus) {
            saveStatus.textContent = 'Saving your result...';
        }

        const durationSeconds = Math.max(
            0,
            Math.round((Date.now() - startedAt) / 1000)
        );

        const payload = {
            routine_id: routineId,
            object_id: objectId,
            total_steps: totalSteps,
            total_taps: totalTaps,
            wrong_taps: wrongTaps,
            duration_seconds: durationSeconds,
            step_mistakes: stepMistakes
        };

        try {

            const response = await fetch(saveUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify(payload)
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(
                    result.message || 'Unable to save assessment result.'
                );
            }

            if (saveStatus) {
                saveStatus.textContent =
                    `Your result has been saved! Score: ${result.result.score}%`;
                saveStatus.classList.remove('text-danger');
                saveStatus.classList.add('text-success');
            }

            console.log('Assessment result saved:', result);

        } catch (error) {

            console.error('Assessment saving failed:', error);

            if (saveStatus) {
                saveStatus.textContent =
                    'We could not save your result. Please try again.';
                saveStatus.classList.remove('text-success');
                saveStatus.classList.add('text-danger');
            }

            // Allow the learner to retry saving without repeating the assessment.
            assessmentCompleted = false;

        } finally {

            savingResult = false;

        }

    }


    // =========================================
    // SELECT A STEP
    // =========================================

    function chooseAssessmentStep(button) {

        if (assessmentCompleted || savingResult) return;

        const chosenStep = Number(button.dataset.step);

        const expectedStep = currentIndex + 1;

        totalTaps++;

        // Correct selection
        if (chosenStep === expectedStep) {

            const column = button.closest('.choice-col');

            const instruction =
                button.querySelector('.choice-text')?.textContent.trim() || '';

            fillTargetSlot(currentIndex, instruction);

            column?.classList.add('is-picked');

            currentIndex++;

            // More steps remaining
            if (currentIndex < totalSteps) {

                document
                    .getElementById(`slot-${currentIndex}`)
                    ?.classList.add('is-current');

                promptBubble.classList.add('is-yay');

                promptEmoji.textContent = '🎉';

                promptText.innerHTML =
                    'Awesome! Now tap the <strong>NEXT</strong> step!';

                playAssessmentAudio(
                    feedbackVoices.correct,
                    function () {
                        updatePrompt(false);
                    }
                );

            }

            // Assessment completed
            else {

                playAssessmentAudio(feedbackVoices.youDidIt);

                promptBubble.classList.add('d-none');

                choicesGrid.classList.add('d-none');

                resultCard?.classList.remove('d-none');

                resultCard?.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });

                // Save the completed assessment automatically.
                saveAssessmentResult();

            }

        }

        // Incorrect selection
        else {

            wrongTaps++;

            stepMistakes[expectedStep] =
                (stepMistakes[expectedStep] || 0) + 1;

            playAssessmentAudio(feedbackVoices.tryAgain);

            button.classList.remove('is-wobble');

            void button.offsetWidth;

            button.classList.add('is-wobble');

            promptBubble.classList.add('is-gentle-retry');

            promptEmoji.textContent = '💛';

            promptText.innerHTML =
                'Good try! Tap a different picture.';

        }

    }


    // =========================================
    // ATTACH CHOICE EVENTS
    // =========================================

    document.querySelectorAll('.assessment-choice-card').forEach(button => {

        button.addEventListener('click', function () {

            chooseAssessmentStep(this);

        });

    });


    // =========================================
    // RESET ASSESSMENT
    // =========================================

    function resetAssessment() {

        currentIndex = 0;

        startedAt = Date.now();

        totalTaps = 0;

        wrongTaps = 0;

        stepMistakes = {};

        assessmentCompleted = false;
        savingResult = false;

        stopAssessmentAudio();

        // Reset save status.
        if (saveStatus) {
            saveStatus.textContent = 'Your result will be saved when you finish.';
            saveStatus.classList.remove('text-success', 'text-danger');
        }

        // Reset target slots.
        for (let i = 0; i < totalSteps; i++) {

            const slot = document.getElementById(`slot-${i}`);

            const slotContent = document.getElementById(
                `slot-content-${i}`
            );

            if (slot && slotContent) {

                slot.classList.remove(
                    'is-filled',
                    'is-current'
                );

                if (i === 0) {
                    slot.classList.add('is-current');
                }

                slot.innerHTML = `
                    <div class="slot-number">${i + 1}</div>
                    <div class="slot-content" id="slot-content-${i}">
                        <span class="slot-placeholder">?</span>
                    </div>
                `;

            }

        }

        // Reset choice cards.
        choicesGrid.classList.remove('d-none');

        choicesGrid.querySelectorAll('.choice-col').forEach(column => {

            column.classList.remove('is-picked');

            column.querySelector('.assessment-choice-card')
                ?.classList.remove('is-wobble');

        });

        // Shuffle choices again.
        shuffleChoices();

        // Reload Lottie animations.
        requestAnimationFrame(() => {

            choicesGrid.querySelectorAll('dotlottie-player').forEach(player => {

                const src = player.getAttribute('src');

                if (src && typeof player.load === 'function') {
                    player.load(src);
                }

            });

        });

        // Show assessment again.
        promptBubble.classList.remove('d-none');

        resultCard.classList.add('d-none');

        updatePrompt(true);

    }


    // =========================================
    // RESTART BUTTON
    // =========================================

    restartButton?.addEventListener('click', function () {

        resetAssessment();

    });


    // =========================================
    // INITIALISE
    // =========================================

    shuffleChoices();

    setTimeout(() => {

        playCurrentPromptVoice();

    }, 400);

});
