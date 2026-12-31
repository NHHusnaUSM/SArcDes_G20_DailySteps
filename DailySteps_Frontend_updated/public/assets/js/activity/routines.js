
let activeRoutineAudio = null;

/**
 * Stop the currently playing routine audio.
 */
function stopActiveAudio() {
    if (activeRoutineAudio) {
        activeRoutineAudio.pause();
        activeRoutineAudio.currentTime = 0;
        activeRoutineAudio = null;
    }
}

/**
 * Play routine audio without leaving the page.
 * Used by the speaker button.
 */
function playRoutineVoiceOnly(event, audioUrl) {
    event.preventDefault();
    event.stopPropagation();

    stopActiveAudio();

    activeRoutineAudio = new Audio(audioUrl);
    activeRoutineAudio.volume = 1;

    activeRoutineAudio.play().catch(error => {
        console.error('Routine audio error:', error);
    });
}

/**
 * Play routine audio and then navigate to the next page.
 */
function playRoutineVoiceAndGo(event, url, audioUrl) {
    event.preventDefault();

    stopActiveAudio();

    let navigated = false;

    const goNext = () => {
        if (!navigated) {
            navigated = true;
            window.location.href = url;
        }
    };

    activeRoutineAudio = new Audio(audioUrl);
    activeRoutineAudio.volume = 1;

    activeRoutineAudio.onended = goNext;
    activeRoutineAudio.onerror = goNext;

    // Safety fallback so the learner is not stuck waiting.
    const fallbackTimer = setTimeout(goNext, 5000);

    activeRoutineAudio.play().catch(() => {
        clearTimeout(fallbackTimer);
        goNext();
    });
}

/**
 * Draw the winding path connecting routine cards.
 */
function drawWindingTrail() {
    const wrapper = document.querySelector('.routine-path-wrapper');
    const stops = document.querySelectorAll(
        '.routine-stop .routine-card'
    );

    const shadowPath = document.getElementById(
        'winding-trail-shadow'
    );

    const linePath = document.getElementById(
        'winding-trail-line'
    );

    if (!wrapper || !shadowPath || !linePath || stops.length < 2) {
        if (shadowPath) shadowPath.setAttribute('d', '');
        if (linePath) linePath.setAttribute('d', '');
        return;
    }

    const wrapperRect = wrapper.getBoundingClientRect();

    const points = Array.from(stops).map(card => {
        const rect = card.getBoundingClientRect();

        return {
            x: rect.left - wrapperRect.left + rect.width / 2,
            y: rect.top - wrapperRect.top + rect.height / 2
        };
    });

    let pathData = `M ${points[0].x} ${points[0].y}`;

    for (let i = 1; i < points.length; i++) {
        const previous = points[i - 1];
        const current = points[i];

        const controlX = (previous.x + current.x) / 2;

        pathData += `
            C ${controlX} ${previous.y},
              ${controlX} ${current.y},
              ${current.x} ${current.y}
        `;
    }

    shadowPath.setAttribute('d', pathData);
    linePath.setAttribute('d', pathData);
}

/**
 * Initialise the routines page.
 */
document.addEventListener('DOMContentLoaded', () => {
    drawWindingTrail();
});

/**
 * Redraw the path after the page and animations load.
 */
window.addEventListener('load', drawWindingTrail);
window.addEventListener('resize', drawWindingTrail);

// Make functions available to the Blade inline event handlers.
window.playRoutineVoiceOnly = playRoutineVoiceOnly;
window.playRoutineVoiceAndGo = playRoutineVoiceAndGo;
window.stopActiveAudio = stopActiveAudio;
