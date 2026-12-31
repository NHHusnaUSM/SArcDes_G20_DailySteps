import asyncio
import os
import edge_tts

# AnaNeural is a cheerful child-like English voice
VOICE = "en-US-AnaNeural"
RATE = "-5%"      # Slightly slower for kids
PITCH = "+5Hz"    # Slightly brighter

OUTPUT_DIR = "public/audio/periods"
os.makedirs(OUTPUT_DIR, exist_ok=True)

# Add as many scenarios as you want here!
LINES = {
    "morning": "Morning!",
    "afternoon": "Afternoon!",
    "evening": "Evening!",
    "night": "Night!",
}

async def main():
    for filename, text in LINES.items():
        path = os.path.join(OUTPUT_DIR, f"{filename}.mp3")
        communicate = edge_tts.Communicate(text, VOICE, rate=RATE, pitch=PITCH)
        await communicate.save(path)
        print(f"Saved: {path}")

asyncio.run(main())