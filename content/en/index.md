---
title: "Mercurius — a personal AI agent in Telegram on your own server"
description: "Hand off search, documents, posts, reminders and servers with a Telegram message. Runs on your own server and asks before important steps."
source: references/mercurius/README.md@0fc19d22
seo:
  title: "A personal AI agent in Telegram on your own server"
  description: "Hand off search, documents, posts, reminders and servers with a Telegram message. Runs on your own server and asks before important steps."
  ogImage: https://mercurius.opencck.org/images/og-en.jpg
---
<!-- spec: BRIEF §4.1 — главная: блоки в порядке брифа; факты — README Меркурия; оформление — DESIGN.md -->

:m-schema{name="Mercurius" description="A personal AI agent on your own server: works through Telegram and asks before important steps." url="https://mercurius.opencck.org/en"}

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
    label: "Free, open source"
  - icon: i-lucide-languages
    label: "Speaks your language"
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
    label: "Connects your services"
---
#title
A personal AI agent. Works for you — by your rules

#description
Message Mercurius in Telegram the way you would an assistant: find and compare, go through a document, remind you of something, draft a post, check a website. It sees the job through, asks before every important step and spends exactly as much as you allow.
::

::m-audience
---
items:
  - icon: i-lucide-briefcase
    who: "Business owners"
    title: "The business under watch"
    text: "A morning report in the work chat on schedule, a team where everyone has their own permissions and spending ceiling, channel posts only after your yes."
  - icon: i-lucide-megaphone
    who: "Marketers"
    title: "From idea to publication"
    text: "Find and compare competitors, build a spreadsheet or slides, draft a post and publish it in the channel once you approve."
  - icon: i-lucide-palette
    who: "Designers"
    title: "References and briefs"
    text: "Go through websites and take page snapshots, take apart a client brief from a PDF, gather examples into one document."
  - icon: i-lucide-code
    who: "Developers"
    title: "Servers and code from the chat"
    text: "Update a program, check a website, dig into an error. Every command on your servers waits for confirmation and stays in the log."
  - icon: i-lucide-graduation-cap
    who: "Students and researchers"
    title: "Answers with sources"
    text: "Search across several search services at once, read articles and documents, get a summary of a topic — and memory of what was already found."
  - icon: i-lucide-house
    who: "You and your family"
    title: "Fewer small chores"
    text: "A reminder about what matters at the right time, finding and comparing products, going through a voice message, filling in a form on a website."
notFor:
  text: "Not a fit if you need an assistant without your own server or in another messenger: Mercurius runs on a server and talks through Telegram."
  link:
    label: "How Mercurius differs from OpenClaw and Hermes Agent"
    to: /en/compare/agents
---
#title
An assistant for any kind of work

#description
Business owner, marketer, designer, developer or someone who simply wants a lighter day — Mercurius takes on what is not worth your time. Just write in Telegram.
::

::m-features
---
more:
  label: "How it works"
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
Hand it off — and get on with your day

#description
Mercurius breaks a task into steps, picks the tools and comes back with the result. Here is what it can do.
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
    title: "Remembers facts, not retellings"
    text: "Each statement is stored on its own: where it came from, how far it can be trusted and how it changed. What you said weighs more than what the agent inferred, and a fact that let it down loses trust."
  - icon: i-lucide-users
    title: "Separate for people and projects"
    text: "Each person and each project has its own memory area. What the agent learned in one conversation does not surface in someone else's."
  - icon: i-lucide-filter
    title: "Assembles only what the task needs"
    text: "Before every step the agent puts together your rules, profile, the project card and only the facts and past conversations that relate to the job. It searches by words and by meaning in a database on your server — memory texts are not sent to an outside service."
  - icon: i-lucide-moon-star
    title: "Locks in what matters at night"
    text: "With nightly sleep on, the agent finds duplicates and contradictions — say, two different cities for one person — and moves into long-term memory what you repeated on different days. You decide what to remove or fix; its rules are left untouched."
compare:
  caption: "How memory works in different agents"
  products: ["Mercurius", "OpenClaw", "Hermes Agent"]
  rows:
    - label: "How it is stored"
      values: ["Separate facts with a source, trust and change history", "Notes in files and daily entries", "Two small files — notes and a profile; separate facts only through outside plugins"]
    - label: "Separate for people and projects"
      values: ["Yes: every person and project has its own memory", "Not described", "Not described"]
    - label: "What reaches the model"
      values: ["Rules, profile, project and only the facts that relate to the message", "Note fragments found by search", "Both files in full in every request, plus search over past conversations"]
    - label: "Search by meaning"
      values: ["On your server, no outside service", "Through an outside service by default; can run on your own server", "Only through outside plugins"]
    - label: "Nightly processing"
      values: ["Finds duplicates and contradictions; you settle disputed changes", "On by default, moves what matters into the memory file", "Through a separate plugin"]
links:
  - { label: Memory layers, to: /en/memory/layers }
  - { label: Nightly sleep, to: /en/memory/sleep }
---
#title
Remembers you, your work and what you agreed

#description
No need to repeat yourself. Mercurius remembers facts about you and your projects, takes only what is needed into each task and tidies its memory at night. Memory decides how accurately the agent works — so it is built deeper than in other agents.
::

::m-dialog
---
dateLabel: Today
inputLabel: Message
chatLabel: Example conversation with Mercurius in Telegram
bot:
  name: Mercurius
  status: bot
task: "Write a post about 20% off until Sunday and publish it in the shop channel."
plan: "Plan: write the text, pick a headline and publish it in the “Shop” channel. Publishing happens only after your confirmation."
approval:
  title: Approval needed
  command: "Post to the “Shop” channel: “20% off everything until Sunday…”"
  allow: Allow
  always: Allow always
  deny: Deny
result: "Done. The post is published in the “Shop” channel."
points:
  - "Posts, sending files and code, commands on servers and requests with passwords wait for your confirmation."
  - "“Always allow” covers only this action and this target, not everything at once."
  - "Every command on your servers is checked against rules and written to a log."
---
#title
Important steps — only with your consent

#description
Mercurius does routine work on its own. Before anything that cannot be undone — publishing, sending, changing something on a server — it shows exactly what it is about to do and waits for your answer.
::

::m-route
---
diagramLabel: "How Mercurius works: you write in Telegram or in your own app; Mercurius plans and works; irreversible steps wait for your confirmation; the work happens in the agent’s own workspace, on your servers, on the web and with the AI models you chose."
you:
  title: "You"
  text: "Telegram or your own app"
core:
  title: "Mercurius"
  text: "plans, remembers, shares out work"
gate: "your confirmation"
targets:
  - title: "Agent workspace"
    text: "separate and protected, within your limits"
  - title: "Your servers"
    text: "only allowed commands, all logged"
  - title: "The web"
    text: "search, websites, documents"
  - title: "AI models"
    text: "simple jobs to cheap ones, hard ones to strong ones"
---
#title
The messenger between you and your work

#description
Like the god whose winged sandals are on its logo, Mercurius carries errands back and forth: you write in Telegram, it decides what is needed — search the web, work with files, go to your server or ask a suitable AI model — and brings back the result.
::

::m-providers
---
groups:
  - title: "With a key"
    names: [OpenRouter, OpenAI, Anthropic, Google Gemini, Vertex AI, AWS Bedrock, Moonshot, DeepSeek, xAI, Z.ai, DashScope, MiniMax, Groq, Nous, NVIDIA, Hugging Face, Fireworks, DeepInfra, Novita, Ollama, and other compatible services]
  - title: "With your subscription"
    names: [Claude via Claude Code, Kimi Code, Antigravity, ChatGPT via Codex, GitHub Copilot]
---
#title
The best AI models — your choice

#description
ChatGPT, Claude, Gemini, DeepSeek and many more — with a key or with a subscription you already have. Mercurius gives simple tasks to inexpensive models and hard ones to strong models, never uses a model you did not choose, and shows in the chat how much is left on your account.
::

::m-compare
---
more:
  label: Read the full comparison
  to: /en/compare/agents
criterionLabel: Comparison of Mercurius, OpenClaw and Hermes Agent
---
#title
Why Mercurius and not another agent

#description
An agent is trusted with money, data and server access. We compared Mercurius with OpenClaw and Hermes Agent on the same questions. Where we did not find something in another agent, we say so honestly: “not described”.
::

::m-agents
---
commands:
  - label: Claude Code
    cmd: claude mcp add --transport http mercurius-docs https://mercurius.opencck.org/mcp
  - label: "Any assistant with MCP"
    cmd: https://mercurius.opencck.org/mcp
links:
  - label: "Docs for AI — short"
    to: /llms.txt
  - label: "Docs for AI — full"
    to: /llms-full.txt
---
#title
Questions about installing? Ask your own AI assistant

#description
Mercurius has detailed documentation. Connect it to your AI assistant and it will tell you how to install and set up the agent. Any assistant with MCP support works — MCP is a common standard for connecting outside sources.
::

::m-modules
---
builtIn:
  title: "Built in"
  note: "Works right after installation"
  items:
    - icon: i-lucide-box
      title: "The agent and its database"
      text: "The agent itself, its database and an isolated environment for commands"
    - icon: i-lucide-send
      title: "Telegram and your apps"
      text: "Groups, topics, channels, files and buttons; a way to connect your programs"
    - icon: i-lucide-brain
      title: "Memory and nightly sleep"
      text: "Facts with sources, meaning search, a nightly check"
    - icon: i-lucide-calendar-clock
      title: "Schedule and projects"
      text: "Jobs on a timer or on a signal, quiet hours"
    - icon: i-lucide-globe
      title: "Search and page reading"
      text: "Several search services or a model with search"
    - icon: i-lucide-puzzle
      title: "Skills and outside tools"
      text: "A skills catalogue and a way to connect your services"
    - icon: i-lucide-terminal
      title: "Servers and mail"
      text: "Ready-made tools for servers and a mailbox"
    - icon: i-lucide-network
      title: "Agent network"
      text: "Links with other agents — Mercurius and others"
optional:
  title: "Modules"
  note: "Added when you need them"
  how: "Modules are added on the server, in the agent’s shared configuration. Once a module is running, the agent gets its tool."
  howLink:
    label: "How to add a module"
    to: "https://github.com/opencck/mercurius#modules"
  items:
    - icon: i-lucide-app-window
      name: "Browser"
      text: "Opens sites, clicks, fills in forms and takes page snapshots"
      to: https://github.com/opencck/mercurius-browser
    - icon: i-lucide-file-text
      name: "Documents"
      text: "Reads office documents and PDFs, creates spreadsheets, texts and slides"
      to: https://github.com/opencck/mercurius-media-docs
    - icon: i-lucide-film
      name: "Video"
      text: "Splits video into frames and sound for models that cannot watch video"
      to: https://github.com/opencck/mercurius-media-video
    - icon: i-lucide-mic
      name: "Speech recognition"
      text: "Turns voice messages into text right on your server"
      to: https://github.com/opencck/mercurius-whisper
    - icon: i-simple-icons-anthropic
      name: "Claude by subscription"
      text: "Claude models on your subscription, no separate key"
      to: https://github.com/opencck/mercurius-claude-code
    - icon: i-simple-icons-googlegemini
      name: "Google by subscription"
      text: "Google models on your Antigravity subscription"
      to: https://github.com/opencck/mercurius-antigravity
    - icon: i-lucide-cpu
      name: "Local models"
      text: "Models that run on your own server"
      to: https://github.com/opencck/mercurius-llama
    - icon: i-lucide-paperclip
      name: "Large files in Telegram"
      text: "Your own Telegram server for files up to 2 GB"
      to: https://github.com/opencck/mercurius-telegram-bot-api
code:
  label: "Mercurius code on GitHub"
  to: https://github.com/opencck/mercurius
---
#title
The essentials at once. The rest when you need it

#description
The main features work right after installation. Add-on modules — a browser, documents, speech recognition, local models — are added on the server when you need them.
::

::m-cta
---
install:
  label: Install on your server
  to: /en/getting-started/installation
github:
  label: Source on GitHub
  to: https://github.com/opencck/mercurius
note: You will need your own server, a Telegram bot and a key for at least one AI model. Step-by-step instructions are in the docs.
---
#title
Give it wings. Keep the keys.

#description
Download the Mercurius code from GitHub, put your bot and model key into its settings and start the agent on your server. Then give it tasks in Telegram — it reports on progress and results.
::
