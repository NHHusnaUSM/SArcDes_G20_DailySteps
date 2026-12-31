import asyncio
import json
from pathlib import Path
import edge_tts

# Friendly kid voice
VOICE = "en-US-AnaNeural"
RATE = "-5%"   # slightly slower so kids can follow easily
PITCH = "+5Hz" # cheerful, slightly higher pitch

# Adjust this path if your daily_routines.json is stored somewhere else
JSON_PATH = Path("storage/app/dummy/daily_routines.json")
PUBLIC_DIR = Path("public")

# Extra feedback voices used in ObjUsage & Practice Blade files
FEEDBACK_AUDIO = {
    "audio/feedback/step_done.mp3": "Great job! Next step.",
    "audio/feedback/great_job.mp3": "Great job! You finished all the steps!",
    "audio/feedback/correct.mp3": "Awesome! You got it right!",
    "audio/feedback/try_again.mp3": "Good try! Tap a different picture.",
    "audio/feedback/you_did_it.mp3": "Yay! You did it!",
    "audio/feedback/prompt_first.mp3": "What do we do first?",
    "audio/feedback/prompt_next.mp3": "Great! What comes next?",
    "audio/feedback/prompt_last.mp3": "What do we do last?",
}


async def generate_mp3(text: str, output_path: Path):
    output_path.parent.mkdir(parents=True, exist_ok=True)
    communicate = edge_tts.Communicate(
        text=text,
        voice=VOICE,
        rate=RATE,
        pitch=PITCH,
    )
    await communicate.save(str(output_path))
    print(f"Saved: {output_path}")


async def main():
    if not JSON_PATH.exists():
        print(f"Error: Could not find {JSON_PATH}")
        print("Update JSON_PATH in the script to point to your daily_routines.json.")
        return

    with JSON_PATH.open("r", encoding="utf-8") as f:
        data = json.load(f)

    # 1. Generate all step voices from daily_routines.json
    count = 0
    for period, routines in data.items():
        for routine in routines:
            for obj in routine.get("objects", []):
                obj_id = obj.get("id")
                for step in obj.get("steps", []):
                    step_num = step.get("step")
                    instruction = step.get("instruction", "").strip()
                    audio_rel = step.get("audio") or f"audio/steps/{obj_id}_step{step_num}.mp3"

                    if instruction:
                        await generate_mp3(instruction, PUBLIC_DIR / audio_rel)
                        count += 1

    # 2. Generate feedback & prompt voices
    for audio_rel, text in FEEDBACK_AUDIO.items():
        await generate_mp3(text, PUBLIC_DIR / audio_rel)

    print(f"\nDone! Generated {count} step voices + {len(FEEDBACK_AUDIO)} feedback voices.")


if __name__ == "__main__":
    asyncio.run(main())