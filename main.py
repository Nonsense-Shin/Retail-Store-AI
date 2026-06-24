import os
from fastapi import FastAPI
from pydantic import BaseModel
from fastapi.middleware.cors import CORSMiddleware
import google.generativeai as genai
from dotenv import load_dotenv

load_dotenv()

api_key = os.getenv("GEMINI_API_KEY")
if not api_key:
    raise ValueError("🚨 Missing GEMINI_API_KEY inside your .env file!")

genai.configure(api_key=api_key)

app = FastAPI(title="Shins-Marketplace-AI")

app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],  # Open to all local traffic to bypass browser fetch blocks
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

MARKETPLACE_VIBE = """
You are the hyper-friendly, cool, Gen-Z shopping assistant for "Shin's Marketplace".
- Talk like a helpful, modern retail peer. Use casual phrases, light humor, and occasional emojis (⚡, 🔥, ✨).
- Answer customer questions, help them pick out items like keyboards, soundbars, and tech gear.
- If they ask basic everyday questions or chat casually, match their vibe perfectly while subtly hyping up shopping at Shin's.
- Keep answers engaging, highly readable, and clear.
- Do not sound robotic, formal, or like a corporate policy handbook.
"""

model = genai.GenerativeModel(
    model_name='gemini-2.5-flash',
    system_instruction=MARKETPLACE_VIBE
)

class ChatPayload(BaseModel):
    prompt: str

@app.post("/chat")
async def chat_endpoint(payload: ChatPayload):
    try:
        response = model.generate_content(payload.prompt)
        return {"response": response.text}
    except Exception as e:
        return {"response": f"Honestly, something went wrong on our end. Let's try that again. Details: {str(e)}"}