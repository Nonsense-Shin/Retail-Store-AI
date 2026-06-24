# ⚡ Shin's Marketplace — AI-Powered Retail Infrastructure

An ultra-modern, interactive retail platform featuring a conversational Gen-Z style AI shopping assistant, robust relational user authentication pipelines, and dynamic catalog discovery. 

Built with an asynchronous backend architecture designed to bridge low-latency generative models with scalable database systems.

---

## 🚀 Key Features

* **⚡ Vibe Check AI Assistant:** A custom-engineered shopping concierge powered by Google's state-of-the-art **Gemini-2.5-Flash** engine. Communicates using a fluid, engaging Gen-Z tone rather than rigid corporate scripts.
* **🛒 Core E-Commerce Flows:** Fully modular user onboarding framework with end-to-end data validation pipelines across user registration and session management.
* **🔒 Hardened DB Layer:** Configured to dynamically map custom infrastructure network sockets (bypassing native service blocks smoothly via port-isolation controls).
* **⚡ Hybrid Async Engine:** Combines standard LAMP-style front-facing operations with a standalone Python ASGI server engine for asynchronous text streaming.

---

## 🛠️ Tech Stack & Architecture

### **Backend Core & AI Orchestration**
* **Python 3.10+** — Core scripting and background orchestration engine.
* **FastAPI** — High-performance, low-latency asynchronous web framework utilizing ASGI specifications.
* **Google Gemini SDK** — Deep integration with Google's LLM ecosystem using generative AI inference engines.
* **Uvicorn** — Lightning-fast ASGI server implementation for concurrent socket handling.

### **Database & Session Security**
* **MariaDB / MySQL** — Relational database management system handling transactional customer schemas.
* **PDO (PHP Data Objects)** — Secure abstraction layer utilizing prepared statement compilation to safeguard against SQL Injection (SQLi).
* **Dotenv (.env)** — Isolated environment variable containment ensuring zero-exposure of critical API credentials.

### **Frontend Interface**
* **HTML5 / CSS3** — Fully customized, responsive grid-and-table catalog architecture featuring interactive aesthetic UI elements.
* **JavaScript (Async/Fetch API)** — Asynchronous client-side runtime handling asynchronous network requests to eliminate UI-blocking rendering loops.
* **Marked.js** — Real-time Client-side Markdown parser for beautiful rendering of raw AI responses.

---

## 📐 Infrastructure Topology

```text
  [ Client Browser UI ] 
        │         │
        │ (XAMPP Port 80)
        ▼
  [ PHP Session Layer ] <───────> [ MariaDB Engine ] (Port 3307 isolated)
        │
        │ (Async Fetch API JSON)
        ▼
  [ FastAPI Server ] ──(Port 8000)──> [ Google Gemini-2.5 API Gateway ]