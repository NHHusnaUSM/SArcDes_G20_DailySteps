document.querySelectorAll('.routine-stop a[data-audio]').forEach(link => {
    link.addEventListener('click', event => {
        if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        event.preventDefault();
        playLessonAudio(link.dataset.audio, () => window.location.assign(link.href));
    });
});

document.querySelectorAll('.routine-sound-btn').forEach(button => {
    button.addEventListener('click', () => playLessonAudio(button.dataset.audio));
});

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
