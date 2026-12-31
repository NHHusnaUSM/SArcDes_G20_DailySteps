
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

    let taps = [];
    let pendingAttempt;
    let savingResult = false;
    let welcomeTimer;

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


    const resultActions = document.getElementById('resultActions');
    const retrySave = document.getElementById('retrySaveButton');
    const startOver = document.getElementById('discardButton');
    const login = document.getElementById('loginButton');

    function playAssessmentAudio(url, onEnded) {
        clearTimeout(welcomeTimer);
        playLessonAudio(url, onEnded);
    }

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

        if (columns.every((column, i) =>
            Number(column.querySelector('[data-step]').dataset.step) === i + 1)) {
            columns.push(columns.shift());
        }

        // Keep the keyboard and screen-reader order in sync with the pictures.
        columns.forEach(column => {
            if (choicesGrid.moveBefore) choicesGrid.moveBefore(column, null);
            else choicesGrid.appendChild(column);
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

    function attemptId() {
        if (crypto.randomUUID) return crypto.randomUUID();

        // Classroom PCs may open the site over plain HTTP.
        const bytes = crypto.getRandomValues(new Uint8Array(16));
        bytes[6] = (bytes[6] & 0x0f) | 0x40;
        bytes[8] = (bytes[8] & 0x3f) | 0x80;
        const hex = Array.from(bytes, b => b.toString(16).padStart(2, '0')).join('');
        return [hex.slice(0, 8), hex.slice(8, 12), hex.slice(12, 16),
            hex.slice(16, 20), hex.slice(20)].join('-');
    }

    function warnBeforeLeaving(event) {
        event.preventDefault();
        event.returnValue = true;
    }

    function clearPendingAttempt() {
        pendingAttempt = null;
        window.removeEventListener('beforeunload', warnBeforeLeaving);
    }

    async function saveAssessmentResult() {
        if (savingResult || !pendingAttempt) return;
        savingResult = true;
        retrySave.classList.add('d-none');
        startOver.classList.add('d-none');
        saveStatus.textContent = 'Saving your result...';
        saveStatus.classList.remove('text-danger');

        const controller = new AbortController();
        const timeout = setTimeout(() => controller.abort(), 20000);
        try {
            const response = await fetch(saveUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify(pendingAttempt),
                signal: controller.signal,
                keepalive: true
            });

            if ([401, 403, 419].includes(response.status)) {
                clearPendingAttempt();
                saveStatus.textContent = 'Your session ended. Log in and try the assessment again.';
                saveStatus.classList.add('text-danger');
                login.classList.remove('d-none');
                return;
            }

            const body = await response.json();
            if (!response.ok || !body.success || !Number.isInteger(body.result?.score)) {
                throw new Error('Save not confirmed');
            }

            clearPendingAttempt();
            saveStatus.textContent = 'Your result has been saved! Score: ' + body.result.score + '%';
            saveStatus.classList.add('text-success');
            resultActions.classList.replace('d-none', 'd-flex');
        } catch {
            saveStatus.textContent = 'We could not confirm your result. Tap Retry Save to try again.';
            saveStatus.classList.add('text-danger');
            retrySave.classList.remove('d-none');
            startOver.classList.remove('d-none');
        } finally {
            clearTimeout(timeout);
            savingResult = false;
        }
    }

    function chooseAssessmentStep(button) {

        if (currentIndex >= totalSteps || button.closest('.is-picked')) return;

        const chosenStep = Number(button.dataset.step);

        const expectedStep = currentIndex + 1;

        taps.push(button.dataset.pictureId);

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

                choicesGrid.querySelector('.choice-col:not(.is-picked) .assessment-choice-card')
                    ?.focus({ preventScroll: true });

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

                // Keep the same choices, time and UUID if the connection drops.
                pendingAttempt = {
                    attemptId: attemptId(),
                    routineId,
                    objectId,
                    taps,
                    durationSeconds: Math.min(86400, Math.max(0, Math.round((Date.now() - startedAt) / 1000)))
                };
                window.addEventListener('beforeunload', warnBeforeLeaving);
                resultCard.focus({ preventScroll: true });
                saveAssessmentResult();

            }

        }

        // Incorrect selection
        else {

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

        taps = [];
        clearPendingAttempt();
        stopLessonAudio();
        resultActions.classList.replace('d-flex', 'd-none');
        retrySave.classList.add('d-none');
        login.classList.add('d-none');
        startOver.classList.add('d-none');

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

        // Show assessment again.
        promptBubble.classList.remove('d-none');

        resultCard.classList.add('d-none');

        updatePrompt(true);
        promptSoundButton.focus();

    }


    // =========================================
    // RESTART BUTTON
    // =========================================

    restartButton.addEventListener('click', resetAssessment);
    retrySave.addEventListener('click', saveAssessmentResult);
    startOver.addEventListener('click', () => {
        if (confirm('Start again without retrying this result?')) resetAssessment();
    });

    shuffleChoices();
    welcomeTimer = setTimeout(playCurrentPromptVoice, 400);
});
