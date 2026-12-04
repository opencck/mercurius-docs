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
    label: Service connectors (MCP)
---
#title
Autonomous. Secure. Yours.

#description
Mercurius is an open-source agent that lives on your server and works through Telegram: it researches, writes code, looks after servers and projects, and runs jobs on a schedule. Before anything that cannot be undone it asks you, and the task and spending limits you set keep a stuck task from turning into a bill.
::

::m-audience
---
items:
  - icon: i-lucide-server-cog
    who: Developers and admins
    title: You run servers and projects
    text: "Ask from Telegram: update software on a server, check the site, get to the bottom of an error. Every command on your servers waits for your confirmation and stays in the log."
  - icon: i-lucide-users
    who: Small teams
    title: One agent for everyone
    text: "Each participant gets their own permissions, limits, projects and memory. In a group chat a project can have its own topic. Strangers wait for your decision."
  - icon: i-lucide-calendar-clock
    who: Recurring work
    title: The same job every day
    text: "Jobs on a schedule or on a signal from another system. The result lands in the chat where the job was set, and a night-time report will not wake you — it waits for quiet hours to end."
  - icon: i-lucide-key-round
    who: Careful with data
    title: Your keys stay with you
    text: "The agent runs on your server. Passwords and keys are stored there too, and the model sees only their names, not their values. Only the models you chose are used."
notFor:
  text: "Not a fit if you want a helper on a laptop without a server, or in another messenger: Mercurius runs on a server and talks through Telegram and its own programming interface."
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
    title: Sees a task through
    text: Breaks the work into steps and carries them out within the time and spending limits you set. A started task carries on even after the server restarts.
    to: /en/agent/agent-loop
  - icon: i-lucide-brain
    title: Remembers what matters
    text: Keeps facts with a source and a level of trust — separately for each person and project — and checks its memory for duplicates and contradictions at night.
    to: /en/memory/layers
  - icon: i-lucide-server
    title: Works with your servers
    text: Connects to servers over a secure channel, runs only permitted commands and logs every one. Passwords live in a separate vault.
  - icon: i-lucide-globe
    title: Searches and reads the web
    text: Searches through several search services, reads pages and documents, and uses its own browser on sites where it has to click and fill in forms.
  - icon: i-lucide-puzzle
    title: Picks up new skills and services
    text: Installs skills and connects outside tools by itself, and they reach its work only after your approval.
  - icon: i-lucide-calendar-clock
    title: Runs on a schedule and keeps projects
    text: Runs jobs on a schedule or on a signal from another system and respects quiet hours; each project has its own card, folder, skills and jobs.
  - icon: i-lucide-users
    title: Works with a team
    text: Strangers wait for your decision; each participant has their own permissions, limits, projects and memory.
    to: /en/people/roles
  - icon: i-lucide-git-fork
    title: Shares work among helpers
    text: Hands parts of a task to helpers with their own permissions, picks a model for each part and sends expensive results for review.
  - icon: i-lucide-sparkles
    title: Learns from its own work
    text: Reviews past tasks and suggests improvements. A separate model checks each one on test tasks; it is switched on with your approval and can be rolled back.
    to: /en/agent/system-prompt
---
#title
What Mercurius can do

#description
The main things the agent does for you. How to set them up is in the documentation.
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
plan: "Plan: check the current version, upgrade the package, reload nginx, request the home page. The upgrade needs access to the `prod` server."
approval:
  title: Approval needed
  command: ssh prod — apt-get install --only-upgrade nginx
  allow: Allow
  always: Allow always
  deny: Deny
result: Done. nginx is upgraded and reloaded, the home page answers 200. The command and its output are in the server log.
points:
  - "Pushing code, commands on servers, uploads, channel posts and requests with passwords wait for your confirmation."
  - "“Allow always” remembers the permission only for that action and that target."
  - "Every command on a server is checked against rules and written to a log."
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
    text: commands by rules, with a log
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
Put models into categories — cheap, main, strong, vision, speech, search. Mercurius picks inside your lists for each request and never calls a model you did not name. What is left on your keys and subscriptions is visible right in the chat.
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
Agents get access to servers, money and other people. We compared Mercurius with OpenClaw and Hermes Agent on the same questions — from confirming risky actions to memory. Where we did not find something in another agent's documentation, we say so: “not described”.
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
Connect the documentation to your assistant

#description
Mercurius has detailed documentation, and you can connect it to your AI assistant through MCP — the common way to give assistants outside sources. Then your assistant finds on its own how to install and set up Mercurius.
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
