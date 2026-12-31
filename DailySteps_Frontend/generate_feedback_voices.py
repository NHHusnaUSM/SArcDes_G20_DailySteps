import asyncio
import os
import edge_tts

VOICE = "en-US-AnaNeural"
RATE = "-5%"
PITCH = "+6Hz"

OUTPUT_DIR = "public/audio/feedback"
os.makedirs(OUTPUT_DIR, exist_ok=True)

CLIPS = {
    "got_it.mp3": "Awesome! Got it!",
    "all_ready.mp3": "Yay! All ready! Let's learn the steps!",
    "step_done.mp3": "Nice job! Let's do the next step!",
    "great_job.mp3": "Yay! Great job! You finished all the steps!",
    "correct.mp3": "Yay! That's right! Awesome!",
    "try_again.mp3": "Good try! Let's pick a different one.",
    "you_did_it.mp3": "Woohoo! You did it! Amazing job!",
}

async def main():
    for filename, text in CLIPS.items():
        out_path = os.path.join(OUTPUT_DIR, filename)
        communicate = edge_tts.Communicate(text, VOICE, rate=RATE, pitch=PITCH)
        await communicate.save(out_path)
        print(f"Saved: {out_path} ({text})")

asyncio.run(main())