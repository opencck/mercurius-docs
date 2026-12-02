---
title: Mercurius — your own autonomous agent on your own server
description: Mercurius is an open-source autonomous agent you run on your own server with Docker Compose and talk to through Telegram. Anything irreversible waits for your approval.
source: references/mercurius/README.md@0fc19d22
---
<!-- spec: BRIEF §4.1 — главная: блоки в порядке брифа; факты — README Меркурия; оформление — DESIGN.md -->

::m-hero
---
install:
  label: Install on your server
  to: /en/getting-started/installation
github:
  label: Source on GitHub
  to: https://github.com/opencck/mercurius
imageAlt: A winged titanium sandal, the Mercurius emblem
tabsLabel: Install commands
tabs:
  - label: Server
    lines:
      - cmd: git clone https://github.com/opencck/mercurius.git
      - cmd: cd mercurius && cp .env.example .env
      - cmd: chmod 600 .env
        comment: then add bot token, your id, a model key
      - cmd: docker compose up -d --build
  - label: Modules
    lines:
      - cmd: git submodule update --init --depth 1 services/browser services/media-docs
      - cmd: echo "COMPOSE_PROFILES=browser,media-docs" >> .env
        comment: plus BROWSER_TOKEN, MEDIA_DOCS_TOKEN
      - cmd: docker compose up -d --build
facts:
  - MIT license
  - Speaks English, Russian and Chinese
  - OpenRouter, OpenAI, Anthropic, Gemini and 30+ providers
  - Docs for AI agents over MCP
---
#title
Your own agent. Your own server.

#description
Mercurius runs in Docker Compose on a machine you control and works through a Telegram bot: searches the web, writes code, manages servers over SSH, plans and tests. Anything irreversible waits for your approval.
::

::m-dialog
---
chatLabel: Example conversation with Mercurius in Telegram
bot:
  name: Mercurius
  status: working on a task
task: Update nginx on prod and check the site still answers.
plan: "Plan: check the current version, upgrade the package, reload nginx, request the home page. The upgrade needs SSH on prod."
approval:
  title: Approval needed
  command: ssh prod — apt-get install --only-upgrade nginx
  allow: Allow
  always: Allow always
  deny: Deny
result: Done. nginx is upgraded and reloaded, the home page answers 200. The command and its output are in the server log.
points:
  - "git push, ssh, uploads, non-GET HTTP, channel posts and requests with a secret wait for your card."
  - "“Allow always” saves a grant for that exact action and target."
  - "Every SSH command goes through a command policy and into a log."
---
#title
It asks before it acts

#description
You give Mercurius work in plain words. It plans, runs what is safe on its own and stops at a card when an action cannot be undone.
::

::m-features
---
more:
  label: Read the introduction
  to: /en/getting-started/introduction
items:
  - icon: i-lucide-repeat
    title: Agent loop
    text: Tools, limits on turns, tokens and time enforced in code; runs survive a restart; context is compacted when it grows.
  - icon: i-lucide-brain
    title: Memory
    text: Layers of facts with sources, search by meaning, /memory and /forget, a nightly check of what it remembers.
  - icon: i-lucide-server
    title: Servers
    text: A vault of secrets, a registry of servers, SSH with a command policy and a log, routes through VLESS.
  - icon: i-lucide-globe
    title: Internet
    text: Search through SearXNG, Brave, Tavily or a model with web search; reads pages and documents; a browser in its own container.
  - icon: i-lucide-puzzle
    title: Skills and MCP
    text: A skill catalog you approve, SKILL.md skills from GitHub, MCP servers over HTTP and stdio installed into a sandbox.
  - icon: i-lucide-calendar-clock
    title: Scheduler and projects
    text: Jobs on a schedule or a signed webhook, quiet hours; projects with a card, a folder, skills and jobs.
  - icon: i-lucide-users
    title: Participants
    text: Strangers wait for your decision; each participant has their own tools, limits, projects and memory.
  - icon: i-lucide-git-fork
    title: Delegation
    text: Workers with a clean context and their own rights, a model per part, a verifier for costly parts, background work.
  - icon: i-lucide-sparkles
    title: Self-improvement
    text: It reviews its traces and proposes changes; each passes an evaluation set and your card, and can be rolled back.
---
#title
What it can do

#description
One agent for the work you would otherwise do by hand in a terminal and a browser.
::

::m-route
---
diagramLabel: "How Mercurius works: you write in Telegram or over the WebSocket API; Mercurius plans and works; irreversible actions pass your approval; it works in a sandbox, on your servers, on the web and with models of your choice."
you:
  title: You
  text: Telegram or the WebSocket API
core:
  title: Mercurius
  text: plans, remembers, delegates
gate: your approval
targets:
  - title: Sandbox
    text: commands and files, in limits
  - title: Your servers
    text: SSH with a policy and a log
  - title: Web
    text: search, pages, browser
  - title: Models
    text: by role, cheap to strong
---
#title
How it works

#description
Everything runs on your server: the agent, its PostgreSQL database and a sandbox for commands. Heavy parts — browser, documents, video, speech — are optional modules you switch on.
::

::m-providers
---
groups:
  - title: Model providers by key
    names: [OpenRouter, OpenAI, Anthropic, Google Gemini, Vertex AI, AWS Bedrock, Moonshot, DeepSeek, xAI, Z.ai, DashScope, MiniMax, Groq, Nous, NVIDIA, Hugging Face, Fireworks, DeepInfra, Novita, Ollama, any OpenAI-compatible]
  - title: Subscriptions
    names: [Claude via Claude Code, Kimi Code, Antigravity, ChatGPT via Codex, GitHub Copilot]
---
#title
Models of your choice

#description
Mercurius picks a cheap, main or strong model for each request from the lists you set, and shows what is left on your keys and subscriptions in /usage.
::

::m-compare
---
more:
  label: Read the full comparison
  to: /en/compare/agents
criterionLabel: Comparison of Mercurius, OpenClaw and Hermes Agent
checkedLabel: Checked on
sourcesLabel: Sources
---
#title
Mercurius, OpenClaw and Hermes Agent

#description
Three open-source agents you run yourself. They differ in where they live and what they put first: OpenClaw and Hermes reach more chat apps and install in one command; Mercurius is a server agent built around your approval.
::

::m-agents
---
commands:
  - label: Claude Code
    cmd: claude mcp add --transport http mercurius-docs https://mercurius.opencck.org/mcp
  - label: Any MCP client
    cmd: https://mercurius.opencck.org/mcp
links:
  - label: /llms.txt
    to: /llms.txt
  - label: /llms-full.txt
    to: /llms-full.txt
---
#title
Docs your AI assistant can read

#description
This documentation is an MCP server: list pages, read a page or search all three languages. Connect it to your coding assistant and ask how to set Mercurius up.
::

::m-modules
---
groups:
  - title: Modules and bundled MCP
    repos:
      - name: mercurius-browser
        text: Chromium — pages, clicks, scripts, screenshots
        to: https://github.com/opencck/mercurius-browser
      - name: mercurius-media-docs
        text: text of office documents and PDF; new docx, xlsx, pptx
        to: https://github.com/opencck/mercurius-media-docs
      - name: mercurius-media-video
        text: frames and sound of video for models that do not watch video
        to: https://github.com/opencck/mercurius-media-video
      - name: mercurius-whisper
        text: speech recognition on your own machine
        to: https://github.com/opencck/mercurius-whisper
      - name: mercurius-claude-code
        text: Claude on the owner’s subscription through Claude Code
        to: https://github.com/opencck/mercurius-claude-code
      - name: mercurius-telegram-bot-api
        text: files up to 2000 MB in Telegram
        to: https://github.com/opencck/mercurius-telegram-bot-api
      - name: mercurius-mcp-ssh, mercurius-mail-mcp
        text: SSH and mail (IMAP and SMTP) as bundled MCP servers
        to: https://github.com/opencck/mercurius-mcp-ssh
  - title: Packages
    repos:
      - name: mercurius-llm
        text: one interface to language models — tools, streaming, tokens and cost
        to: https://github.com/opencck/mercurius-llm
      - name: mercurius-memory
        text: facts with versions and origin, recall by keys and vectors
        to: https://github.com/opencck/mercurius-memory
      - name: mercurius-messenger
        text: a channel interface and a Telegram Bot API adapter
        to: https://github.com/opencck/mercurius-messenger
      - name: mercurius-search
        text: web search behind one interface with order and cache
        to: https://github.com/opencck/mercurius-search
      - name: mercurius-peer
        text: agents talk over A2A with P-256 keys and signatures
        to: https://github.com/opencck/mercurius-peer
      - name: mercurius-mcp-client
        text: an MCP client over Streamable HTTP
        to: https://github.com/opencck/mercurius-mcp-client
---
#title
Open all the way down

#description
Heavy and optional parts live in their own repositories and switch on with a compose profile. Components useful outside Mercurius are packages you can use on their own.
::

::m-cta
---
install:
  label: Install on your server
  to: /en/getting-started/installation
github:
  label: Source on GitHub
  to: https://github.com/opencck/mercurius
note: A server with Docker Compose, about 4 GB of RAM, a Telegram bot and one model key.
---
#title
Put your own agent to work

#description
Clone, fill in .env, start the containers, write to your bot. /doctor tells you what to fix.
::
