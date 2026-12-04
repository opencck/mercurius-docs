---
title: "Mercurius — self-hosted autonomous AI agent in Telegram"
description: "Open-source AI agent on your own server, driven from Telegram. Runs commands in a sandbox, asks before anything irreversible, keeps hard limits on spend."
source: references/mercurius/README.md@0fc19d22
seo:
  title: "Autonomous, secure AI agent on your own server"
  description: "Open-source AI agent on your own server, driven from Telegram. Runs commands in a sandbox, asks before anything irreversible, keeps hard limits on spend."
  ogImage: https://mercurius.opencck.org/images/og-en.jpg
---
<!-- spec: BRIEF §4.1 — главная: блоки в порядке брифа; факты — README Меркурия; оформление — DESIGN.md -->

:m-schema{name="Mercurius" description="Open-source autonomous AI agent on your own server, working through Telegram." url="https://mercurius.opencck.org/en"}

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
copyLabel: Click to copy
copiedLabel: Copied
tabs:
  - label: "Server"
    lines:
      - cmd: "git clone https://github.com/opencck/mercurius.git"
      - cmd: "cd mercurius && cp .env.example .env"
      - cmd: "chmod 600 .env"
        comment: "then add bot token, your id, a model key"
      - cmd: "docker compose up -d --build"
  - label: "Services"
    lines:
      - cmd: "git submodule update --init --depth 1 services/browser services/media-docs"
      - cmd: "echo \"COMPOSE_PROFILES=browser,media-docs\" >> .env"
        comment: "plus BROWSER_TOKEN, MEDIA_DOCS_TOKEN"
      - cmd: "docker compose up -d --build"
  - label: "Update"
    lines:
      - cmd: "bin/update.sh"
        comment: "backup first, then git pull, submodules, build and start"
  - label: "Backup"
    lines:
      - cmd: "bin/backup.sh"
        comment: "database, data and .env; the last 7 copies"
      - cmd: "bin/restore.sh backups/<time>"
  - label: "A2A"
    lines:
      - cmd: "echo \"A2A_TOKEN=$(openssl rand -hex 32)\" >> .env"
        comment: "the token a leading agent uses to reach this one"
      - cmd: "docker compose up -d"
  - label: "Telegram"
    prompt: "›"
    lines:
      - cmd: "/doctor"
        comment: "checks keys, migrations, sandbox, modules, disk"
      - cmd: "/set LLM_MAIN_MODELS openrouter:<model>"
      - cmd: "/models"
      - cmd: "/usage"
        comment: "spend and what is left on keys and subscriptions"
strip:
  - icon: i-simple-icons-opensourceinitiative
    label: MIT
  - icon: i-lucide-languages
    label: Multilingual
  - title: "Model providers: OpenRouter, OpenAI, Anthropic, Google Gemini, DeepSeek, Moonshot, Qwen, MiniMax, Ollama, Hugging Face, NVIDIA and 20 more"
    providers:
      - { icon: i-simple-icons-openrouter, name: OpenRouter }
      - { icon: i-simple-icons-openai, name: OpenAI }
      - { icon: i-simple-icons-anthropic, name: Anthropic }
      - { icon: i-simple-icons-googlegemini, name: Google Gemini }
      - { icon: i-simple-icons-deepseek, name: DeepSeek }
      - { icon: i-simple-icons-moonshotai, name: Moonshot }
      - { icon: i-simple-icons-qwen, name: Qwen }
      - { icon: i-simple-icons-minimax, name: MiniMax }
      - { icon: i-simple-icons-ollama, name: Ollama }
      - { icon: i-simple-icons-huggingface, name: Hugging Face }
      - { icon: i-simple-icons-nvidia, name: NVIDIA }
    more: "+20"
  - icon: i-simple-icons-modelcontextprotocol
    label: MCP
---
#title
Autonomous. Secure. Yours.

#description
Mercurius is an open-source agent that lives on your server and works through Telegram: it searches, writes code, runs your servers over SSH and plans the work. Before anything it can't undo, it stops and asks you — and limits on turns and tokens, plus spend caps you set, keep a runaway task from turning into a bill.
::

::m-audience
---
items:
  - icon: i-lucide-server-cog
    who: Developers and admins
    title: You run servers and projects
    text: "Ask from Telegram: upgrade a package, check the site, read a log. Server commands go over SSH through a command policy, wait for your card and stay in the log."
  - icon: i-lucide-users
    who: Small teams
    title: One agent for everyone
    text: "Each participant gets their own permissions, limits, projects and memory. In a forum group, a topic is a project. Strangers wait for your decision."
  - icon: i-lucide-calendar-clock
    who: Recurring work
    title: The same job every day
    text: "Jobs on a schedule or a signed webhook. The result lands in the chat where the job was set, and a night-time report waits for quiet hours to end."
  - icon: i-lucide-key-round
    who: Careful with data
    title: Your keys stay with you
    text: "The agent runs on your server. Secrets are stored there and passed by name: the model sees the secret's name, not its value. Only the models you listed are called."
notFor:
  text: "Not a fit if you want an assistant on a laptop without a server, or another messenger: Mercurius lives on a server with Docker Compose and talks through Telegram and the WebSocket API."
  link:
    label: Compare with OpenClaw and Hermes Agent
    to: /en/compare/agents
---
#title
Who Mercurius is for

#description
People with their own server and work they want to hand off from a chat — without giving their keys to someone else's service or losing sight of what the agent does.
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
    examples: ["/stop", "/new", "/effort"]
    to: /en/agent/agent-loop
  - icon: i-lucide-brain
    title: Memory
    text: Layers of facts with sources, search by meaning, /memory and /forget, a nightly check of what it remembers.
    examples: ["/memory", "/forget", "/dream"]
    to: /en/memory/layers
  - icon: i-lucide-server
    title: Servers
    text: A vault of secrets, a registry of servers, SSH with a command policy and a log, routes through VLESS.
    examples: [ssh, "/servers", "/secret"]
  - icon: i-lucide-globe
    title: Internet
    text: Search through SearXNG, Brave, Tavily or a model with web search; reads pages and documents; a browser in its own container.
    examples: [web_search, web_read, browser]
  - icon: i-lucide-puzzle
    title: Skills and MCP
    text: A skill catalog you approve, SKILL.md skills from GitHub, MCP servers over HTTP and stdio installed into a sandbox.
    examples: [SKILL.md, ".mcp.json", "/mcp"]
  - icon: i-lucide-calendar-clock
    title: Scheduler and projects
    text: Jobs on a schedule or a signed webhook, quiet hours; projects with a card, a folder, skills and jobs.
    examples: ["/jobs", "/projects", webhook]
  - icon: i-lucide-users
    title: Participants
    text: Strangers wait for your decision; each participant has their own tools, limits, projects and memory.
    examples: ["/roles", "/permissions"]
    to: /en/people/roles
  - icon: i-lucide-git-fork
    title: Delegation
    text: Workers with a clean context and their own rights, a model per part, a verifier for costly parts, background work.
    examples: [delegate_task, "/delegation"]
  - icon: i-lucide-sparkles
    title: Self-improvement
    text: It reviews its traces and proposes changes; each passes an evaluation set and your card, and can be rolled back.
    examples: ["/proposals", "/prompt"]
    to: /en/agent/system-prompt
---
#title
What Mercurius can do

#description
Each capability lists the bot commands and agent tools it works through. Most settings change right in the chat, without editing files.
::

::m-memory
---
layersTitle: What the agent knows when it starts a task
layers:
  - { tone: always, title: Rules and personality, text: "Set by you; the agent does not change them itself" }
  - { tone: always, title: Profile and working summary, text: "Who you are and how to work with you; additions need your consent" }
  - { tone: project, title: Project, text: "Goal, decisions and open tasks — for whoever is writing now" }
  - { tone: search, title: Facts, text: "Only those that relate to the message" }
  - { tone: search, title: History and experience, text: "Past conversations and techniques that worked — when needed" }
steps:
  - icon: i-lucide-file-check
    title: Remembers facts, not retellings
    text: "Each statement is stored on its own: where it came from, how far it can be trusted and how it changed. What you said weighs more than what the agent inferred, and a fact that let it down loses trust."
  - icon: i-lucide-users
    title: Separate for people and projects
    text: "Each person and each project has its own memory area. What the agent learned in one conversation does not surface in someone else's."
  - icon: i-lucide-filter
    title: Brings only what is needed
    text: "Before every step the agent searches by words and by meaning and gives the model only what relates to the task. Nothing extra inflates the bill or confuses the model. Meaning search runs on your server — memory texts are not sent to an outside service."
  - icon: i-lucide-moon-star
    title: Tidies up at night
    text: "With nightly sleep on, the agent finds duplicates and contradictions — say, two different cities for one person. You decide what to remove or fix; its rules are left untouched."
links:
  - { label: Memory layers, to: /en/memory/layers }
  - { label: Nightly sleep, to: /en/memory/sleep }
---
#title
How Mercurius remembers

#description
Memory decides what the agent brings to every task. Mercurius keeps not retellings of conversations but separate facts with a source and a level of trust — and before each step takes only what relates to the job.
::

::m-dialog
---
dateLabel: Today
inputLabel: Message
chatLabel: Example conversation with Mercurius in Telegram
bot:
  name: Mercurius
  status: bot
task: Update nginx on prod and check the site still answers.
plan: "Plan: check the current version, upgrade the package, reload nginx, request the home page. The upgrade needs SSH on `prod`."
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
You keep the keys

#description
Mercurius does the safe part on its own. When a step would touch the outside world — push code, run a command on a server, send a request — it shows you exactly what it wants to do and waits.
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
A messenger between your chat and your servers

#description
Like the god whose winged sandals are on its logo, Mercurius carries errands between worlds: from your Telegram to a sandbox, your servers, the web and the models — and brings back the result. Everything runs on your server.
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
Any model. Only the ones you allow.

#description
Put models into categories — cheap, main, strong, vision, speech, search. Mercurius picks inside your lists for each request and never calls a model you did not name. /usage shows what is left on your keys and subscriptions.
::

::m-compare
---
more:
  label: Read the full comparison
  to: /en/compare/agents
criterionLabel: Comparison of Mercurius, OpenClaw and Hermes Agent
---
#title
Where agents really differ

#description
Agents now get access to servers, money and other people. These are the questions buyers ask first: who approves risky actions, where commands run, how spend is capped, who else can use the agent, and what can be audited.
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
Ask your assistant, not the docs

#description
This documentation is an MCP server. Connect it to Claude Code or any MCP client, and your assistant will look up how to set Mercurius up — in English, Russian or Chinese.
::

::m-modules
---
builtIn:
  title: "Built in"
  note: "Works right after installation"
  items:
    - icon: i-lucide-box
      title: "Core"
      text: "The app, PostgreSQL with pgvector and a sandbox for commands"
    - icon: i-lucide-send
      title: "Telegram and WebSocket API"
      text: "Groups, forum topics, channels, files and buttons"
    - icon: i-lucide-brain
      title: "Memory and nightly sleep"
      text: "Fact layers, search by meaning, consolidation"
    - icon: i-lucide-calendar-clock
      title: "Scheduler and projects"
      text: "Jobs by schedule or signed webhook, quiet hours"
    - icon: i-lucide-globe
      title: "Web search and reading"
      text: "SearXNG, Brave, Tavily or a model with web search"
    - icon: i-lucide-puzzle
      title: "Skills and MCP"
      text: "Skill catalog; skill-creator and memory-file built in"
    - icon: i-lucide-terminal
      title: "SSH and mail"
      text: "Bundled MCP servers, installed into the sandbox at start"
    - icon: i-lucide-network
      title: "Agent network"
      text: "A2A with other Mercurius instances and agents"
optional:
  title: "Modules"
  note: "Off by default, each in its own container"
  how: "To switch one on: its submodule, its profile in COMPOSE_PROFILES and its token in .env. The agent gets the tool only while the module answers."
  offLabel: "Off by default"
  items:
    - name: mercurius-browser
      text: "Chromium: pages, clicks, scripts, screenshots"
      profile: "COMPOSE_PROFILES=browser"
      to: https://github.com/opencck/mercurius-browser
    - name: mercurius-media-docs
      text: "Text of office documents and PDF; new docx, xlsx, pptx"
      profile: "COMPOSE_PROFILES=media-docs"
      to: https://github.com/opencck/mercurius-media-docs
    - name: mercurius-media-video
      text: "Frames and sound of video for models that do not watch video"
      profile: "COMPOSE_PROFILES=media-video"
      to: https://github.com/opencck/mercurius-media-video
    - name: mercurius-whisper
      text: "Speech recognition on your own machine"
      profile: "COMPOSE_PROFILES=whisper"
      to: https://github.com/opencck/mercurius-whisper
    - name: mercurius-claude-code
      text: "Claude on the owner’s subscription through Claude Code"
      profile: "COMPOSE_PROFILES=claude-code"
      to: https://github.com/opencck/mercurius-claude-code
    - name: mercurius-antigravity
      text: "Google models on the owner’s Antigravity subscription"
      profile: "COMPOSE_PROFILES=antigravity"
      to: https://github.com/opencck/mercurius-antigravity
    - name: mercurius-llama
      text: "Local models with llama.cpp"
      profile: "COMPOSE_PROFILES=llama"
      to: https://github.com/opencck/mercurius-llama
    - name: mercurius-telegram-bot-api
      text: "Your own Bot API server: files up to 2000 MB"
      profile: "COMPOSE_PROFILES=telegram-api"
      to: https://github.com/opencck/mercurius-telegram-bot-api
packages:
  title: "Packages the core is built from"
  items:
    - { name: mercurius-llm, to: https://github.com/opencck/mercurius-llm }
    - { name: mercurius-connectors, to: https://github.com/opencck/mercurius-connectors }
    - { name: mercurius-messenger, to: https://github.com/opencck/mercurius-messenger }
    - { name: mercurius-search, to: https://github.com/opencck/mercurius-search }
    - { name: mercurius-i18n, to: https://github.com/opencck/mercurius-i18n }
    - { name: mercurius-mcp-client, to: https://github.com/opencck/mercurius-mcp-client }
    - { name: mercurius-memory, to: https://github.com/opencck/mercurius-memory }
    - { name: mercurius-todo, to: https://github.com/opencck/mercurius-todo }
    - { name: mercurius-peer, to: https://github.com/opencck/mercurius-peer }
---
#title
Built in, or one switch away

#description
The core is the app, its database and a sandbox. Heavy parts live in their own repositories and containers, and you switch them on when you need them.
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
Give it wings. Keep the keys.

#description
Clone, fill in .env, start the containers and write to your bot. If something is missing, /doctor will tell you what.
::
