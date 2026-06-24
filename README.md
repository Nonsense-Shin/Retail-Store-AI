# ⚡ Shin's Marketplace — AI-Powered Retail Infrastructure

An ultra-modern, interactive retail platform featuring a conversational Gen-Z style AI shopping assistant, robust relational user authentication pipelines, and dynamic catalog discovery. 

<img width="900" height="700" alt="Full_StackAI" src="https://github.com/user-attachments/assets/6a51eaaa-ee0f-4f9a-8f83-62fc23f0994a" />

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
```
---

### 🛠️ Quick Installation & Setup

1. Database Alignment

- Modify XAMPP to map traffic past active network socket overlaps by switching to an alternative port (3307), and update your connection parameters:

`$dsn = "mysql:host=127.0.0.1;port=3307;dbname=retail_db;charset=utf8mb4";`

2. Environment Configurations

Deploy a `.env` payload securely inside the root directory:

`GEMINI_API_KEY="AIzaSyYourSecretAPIKeyGoesHere"`

3. Spin Up the Async AI Cluster
Initialize the Python application server globally or within your environment shell:

`python3 -m uvicorn main:app --port 8000`

***Preview:***

<img width="300" height="200" alt="Screenshot 2026-06-23 213046" src="https://github.com/user-attachments/assets/c60ae98e-202c-483d-b892-cefb0bec0341" />     <img width="300" height="200" alt="Screenshot 2026-06-23 213242" src="https://github.com/user-attachments/assets/eb649090-f374-4198-b092-91167c1640f2" />   <img width="300" height="200" alt="Screenshot 2026-06-23 213148" src="https://github.com/user-attachments/assets/67090e2c-69f4-41a0-8161-b6564b2cdbb1" />  <img width="300" height="200" alt="Screenshot 2026-06-23 213546" src="https://github.com/user-attachments/assets/09350540-843e-4c0e-ba2b-d4bce320cc1a" />






