// Only the latest narration can advance the lesson.
let currentVoice;
let voiceTimeout;

function stopLessonAudio() {
    clearTimeout(voiceTimeout);
    currentVoice?.pause();
    currentVoice = null;
}

function playLessonAudio(url, onFinish) {
    stopLessonAudio();
    if (!url) {
        onFinish?.();
        return;
    }
    const voice = new Audio(url);
    currentVoice = voice;

    function finish() {
        if (voice !== currentVoice) return;
        clearTimeout(voiceTimeout);
        currentVoice = null;
        voice.pause();
        onFinish?.();
    }

    voice.onended = finish;
    voice.onerror = finish;
    // A stalled narration must not block navigation.
    if (onFinish) voiceTimeout = setTimeout(finish, 6000);
    voice.play().catch(finish);
}

window.addEventListener('pagehide', stopLessonAudio);
