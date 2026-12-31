import asyncio
import json
import os
import edge_tts

# Cheerful child-like English voice
VOICE = "en-US-AnaNeural"
RATE = "-5%"
PITCH = "+5Hz"

JSON_PATH = "storage/app/dummy/daily_routines.json"  # <-- change to your JSON file path if different
OUTPUT_DIR = "public/audio/routines"
os.makedirs(OUTPUT_DIR, exist_ok=True)

async def main():
    with open(JSON_PATH, "r", encoding="utf-8") as f:
        data = json.load(f)

    for period, routines in data.items():
        for routine in routines:
            rid = routine["id"]
            name = routine["name"]
            out_path = os.path.join(OUTPUT_DIR, f"{rid}.mp3")

            communicate = edge_tts.Communicate(f"{name}!", VOICE, rate=RATE, pitch=PITCH)
            await communicate.save(out_path)
            print(f"Saved: {out_path} ({name})")

asyncio.run(main())