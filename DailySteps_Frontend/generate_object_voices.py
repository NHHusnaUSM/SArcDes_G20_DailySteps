import asyncio
import json
import os
import edge_tts

VOICE = "en-US-AnaNeural"
RATE = "-5%"
PITCH = "+5Hz"

JSON_PATH = "storage/app/dummy/daily_routines.json"  # Update if your JSON is elsewhere
OUTPUT_DIR = "public/audio/objects"
os.makedirs(OUTPUT_DIR, exist_ok=True)

async def main():
    with open(JSON_PATH, "r", encoding="utf-8") as f:
        data = json.load(f)

    for period, routines in data.items():
        for routine in routines:
            for obj in routine.get("objects", []):
                oid = obj["id"]
                name = obj["name"]
                desc = obj.get("description", "")
                text = f"{name}! {desc}" if desc else f"{name}!"
                out_path = os.path.join(OUTPUT_DIR, f"{oid}.mp3")

                communicate = edge_tts.Communicate(text, VOICE, rate=RATE, pitch=PITCH)
                await communicate.save(out_path)
                print(f"Saved: {out_path} ({name})")

asyncio.run(main())