---
title: "Mercurius — 部署在自己服务器上的自主 AI 智能体"
description: "开源 AI 智能体，运行在你自己的服务器上。通过 Telegram 工作，在沙箱中执行代码和命令，不可逆操作前先征求确认。对令牌和金额有硬性限额。"
source: references/mercurius/README.cn.md@0fc19d22
seo:
  title: "自主且安全的 AI 智能体，部署在你自己的服务器上"
  description: "开源 AI 智能体，运行在你自己的服务器上。通过 Telegram 工作，在沙箱中执行代码和命令，不可逆操作前先征求确认。对令牌和金额有硬性限额。"
  ogImage: https://mercurius.opencck.org/images/og-zh.jpg
---
<!-- spec: BRIEF §4.1 — главная: блоки в порядке брифа; факты — README Меркурия; оформление — DESIGN.md -->

:m-schema{name="Mercurius" description="运行在你自己服务器上的开源自主 AI 智能体，通过 Telegram 工作。" url="https://mercurius.opencck.org/zh-cn"}

::m-hero
---
install:
  label: 部署到你的服务器
  to: /zh-cn/getting-started/installation
github:
  label: GitHub 源码
  to: https://github.com/opencck/mercurius
imageAlt: 带翅膀的钛合金凉鞋，Mercurius 的标志
tabsLabel: 安装命令
copyLabel: 点击复制
copiedLabel: 已复制
tabs:
  - label: "服务器"
    lines:
      - cmd: "git clone https://github.com/opencck/mercurius.git"
      - cmd: "cd mercurius && cp .env.example .env"
      - cmd: "chmod 600 .env"
        comment: "然后填写机器人令牌、你的 id、模型密钥"
      - cmd: "docker compose up -d --build"
  - label: "服务"
    lines:
      - cmd: "git submodule update --init --depth 1 services/browser services/media-docs"
      - cmd: "echo \"COMPOSE_PROFILES=browser,media-docs\" >> .env"
        comment: "以及 BROWSER_TOKEN、MEDIA_DOCS_TOKEN"
      - cmd: "docker compose up -d --build"
  - label: "更新"
    lines:
      - cmd: "bin/update.sh"
        comment: "先备份，再 git pull、子模块、构建并启动"
  - label: "备份"
    lines:
      - cmd: "bin/backup.sh"
        comment: "数据库、数据和 .env；保留最近 7 份"
      - cmd: "bin/restore.sh backups/<时间>"
  - label: "A2A"
    lines:
      - cmd: "echo \"A2A_TOKEN=$(openssl rand -hex 32)\" >> .env"
        comment: "主导智能体连接到本智能体所用的令牌"
      - cmd: "docker compose up -d"
  - label: "Telegram"
    prompt: "›"
    lines:
      - cmd: "/doctor"
        comment: "检查密钥、迁移、沙箱、模块、磁盘"
      - cmd: "/set LLM_MAIN_MODELS openrouter:<模型>"
      - cmd: "/models"
      - cmd: "/usage"
        comment: "支出以及密钥和订阅的剩余额度"
strip:
  - icon: i-simple-icons-opensourceinitiative
    label: MIT
  - icon: i-lucide-languages
    label: 多语言
  - title: "模型提供商：OpenRouter、OpenAI、Anthropic、Google Gemini、DeepSeek、Moonshot、Qwen、MiniMax、Ollama、Hugging Face、NVIDIA 等 20 多家"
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
自主。安全。属于你。

#description
Mercurius 是一个开源智能体，运行在你的服务器上，通过 Telegram 工作：搜索、写代码、通过 SSH 管理服务器、规划工作。遇到无法撤销的操作，它会停下来先问你；对轮次和令牌的限额，加上你设定的支出上限，让失控的任务不会变成一张账单。
::

::m-audience
---
items:
  - icon: i-lucide-server-cog
    who: 开发者和运维
    title: 你在维护服务器和项目
    text: "在 Telegram 里交代：升级软件包、检查网站、分析日志。服务器命令经 SSH 并受命令策略约束，等待你的确认卡片，并记入日志。"
  - icon: i-lucide-users
    who: 小团队
    title: 一个智能体，全员共用
    text: "每位参与者有各自的权限、限额、项目和记忆。在论坛群组里，一个话题就是一个项目。陌生人需等待你的决定。"
  - icon: i-lucide-calendar-clock
    who: 例行工作
    title: 每天重复的事
    text: "按计划或签名 webhook 执行任务。结果发回布置任务的聊天，夜间的报告会等到免打扰时段结束再送达。"
  - icon: i-lucide-key-round
    who: 重视数据安全
    title: 密钥不交给别人的服务
    text: "智能体运行在你的服务器上。密钥也存放在那里并按名称调用：模型只看到密钥名，看不到密钥值。只调用你指定的模型。"
notFor:
  text: "如果你需要不依赖服务器的笔记本助手，或其他即时通讯工具，它并不合适：Mercurius 运行在装有 Docker Compose 的服务器上，通过 Telegram 和 WebSocket API 交流。"
  link:
    label: 与 OpenClaw 和 Hermes Agent 对比
    to: /zh-cn/compare/agents
---
#title
Mercurius 适合谁

#description
适合拥有自己服务器、想在聊天里交代工作的人——无需把密钥交给别人的服务，也始终清楚智能体在做什么。
::

::m-features
---
more:
  label: 阅读简介
  to: /zh-cn/getting-started/introduction
items:
  - icon: i-lucide-repeat
    title: 智能体循环
    text: 工具调用；轮次、令牌和时间的限额由代码强制执行；运行可在重启后继续；上下文过长时自动压缩。
    examples: ["/stop", "/new", "/effort"]
    to: /zh-cn/agent/agent-loop
  - icon: i-lucide-brain
    title: 记忆
    text: 带来源的分层事实、语义搜索、/memory 和 /forget，以及对记忆内容的夜间检查。
    examples: ["/memory", "/forget", "/dream"]
    to: /zh-cn/memory/layers
  - icon: i-lucide-server
    title: 服务器
    text: 密钥保险库、服务器登记、带命令策略和日志的 SSH、经 VLESS 的路由。
    examples: [ssh, "/servers", "/secret"]
  - icon: i-lucide-globe
    title: 互联网
    text: 通过 SearXNG、Brave、Tavily 或具备联网搜索的模型进行搜索；阅读网页和文档；独立容器中的浏览器。
    examples: [web_search, web_read, browser]
  - icon: i-lucide-puzzle
    title: 技能与 MCP
    text: 经你批准的技能目录、来自 GitHub 的 SKILL.md 技能、在沙箱中通过 HTTP 和 stdio 运行的 MCP 服务器。
    examples: [SKILL.md, ".mcp.json", "/mcp"]
  - icon: i-lucide-calendar-clock
    title: 调度与项目
    text: 按计划或经签名的 webhook 执行任务，支持免打扰时段；项目带有卡片、文件夹、技能和任务。
    examples: ["/jobs", "/projects", webhook]
  - icon: i-lucide-users
    title: 参与者
    text: 陌生人需等你决定；每个参与者都有自己的工具、限额、项目和记忆。
    examples: ["/roles", "/permissions"]
    to: /zh-cn/people/roles
  - icon: i-lucide-git-fork
    title: 任务委派
    text: 拥有干净上下文和独立权限的工作者，按部分选择模型，为高成本部分配备校验者，支持后台运行。
    examples: [delegate_task, "/delegation"]
  - icon: i-lucide-sparkles
    title: 自我改进
    text: 分析自己的运行轨迹并提出修改；每项修改都要通过评测任务集和你的确认，并可回滚。
    examples: ["/proposals", "/prompt"]
    to: /zh-cn/agent/system-prompt
---
#title
Mercurius 能做什么

#description
每项能力都列出了它所用的机器人命令和智能体工具。大多数设置可直接在对话中修改，无需编辑文件。
::

::m-memory
---
layersTitle: 智能体开始任务时知道什么
layers:
  - { tone: always, title: 规则与个性, text: "由你设定；智能体不会自行修改" }
  - { tone: always, title: 个人资料与工作摘要, text: "你是谁、如何与你合作；新增内容需经你同意" }
  - { tone: project, title: 项目, text: "目标、决定和待办任务——提供给当前发消息的人" }
  - { tone: search, title: 事实, text: "只取与消息相关的部分" }
  - { tone: search, title: 历史与经验, text: "过往对话和有效做法——需要时才调取" }
steps:
  - icon: i-lucide-file-check
    title: 记住事实，而不是复述
    text: "每条陈述单独保存：来源、可信程度以及如何变化。你说过的话比智能体的推断更有分量，出过错的事实会失去可信度。"
  - icon: i-lucide-users
    title: 按人和项目分开
    text: "每个人、每个项目都有自己的记忆区域。智能体在一次对话中了解到的内容，不会出现在别人的对话里。"
  - icon: i-lucide-filter
    title: 只带上需要的内容
    text: "每一步之前，智能体按词语和语义搜索，只把与任务相关的内容交给模型。多余的内容既不会推高账单，也不会干扰模型。语义搜索在你的服务器上运行——记忆文本不会发给外部服务。"
  - icon: i-lucide-moon-star
    title: 夜间整理
    text: "开启夜间睡眠后，智能体会找出重复和矛盾——例如同一个人对应两个不同的城市。删除或修改什么由你决定；它的规则不会被改动。"
links:
  - { label: 记忆层, to: /zh-cn/memory/layers }
  - { label: 夜间睡眠, to: /zh-cn/memory/sleep }
---
#title
Mercurius 如何记忆

#description
记忆决定了智能体带着什么开始每项任务。Mercurius 保存的不是对话复述，而是带来源和可信度的独立事实——每一步之前只取与工作相关的内容。
::

::m-dialog
---
dateLabel: 今天
inputLabel: 消息
chatLabel: 在 Telegram 中与 Mercurius 对话的示例
bot:
  name: Mercurius
  status: 机器人
task: 更新 prod 上的 nginx，并检查网站是否仍能访问。
plan: 计划：检查当前版本，升级软件包，重新加载 nginx，请求首页。升级需要通过 SSH 连接 `prod`。
approval:
  title: 需要确认
  command: ssh prod — apt-get install --only-upgrade nginx
  allow: 允许
  always: 始终允许
  deny: 拒绝
result: 完成。nginx 已升级并重新加载，首页返回 200。命令及其输出已记入服务器日志。
points:
  - git push、ssh、上传、非 GET 的 HTTP 请求、频道发帖以及携带密钥的请求，都要等你的确认卡片。
  - “始终允许”会为这一具体操作和目标保存授权。
  - 每条 SSH 命令都经过命令策略检查并记入日志。
---
#title
钥匙在你手里

#description
安全的部分由 Mercurius 自己完成。一旦某一步要触及外部——推送代码、在服务器上执行命令、发送请求——它会把要做的事原样展示给你，然后等待。
::

::m-route
---
diagramLabel: Mercurius 的工作方式：你在 Telegram 或通过 WebSocket API 发消息；Mercurius 规划并执行；不可逆的操作需经你确认；它在沙箱、你的服务器、互联网上工作，并使用你选择的模型。
you:
  title: 你
  text: Telegram 或 WebSocket API
core:
  title: Mercurius
  text: 规划、记忆、委派
gate: 你的确认
targets:
  - title: 沙箱
    text: 命令与文件，受限额约束
  - title: 你的服务器
    text: 带策略和日志的 SSH
  - title: 互联网
    text: 搜索、网页、浏览器
  - title: 模型
    text: 按角色，从经济到强大
---
#title
在聊天与服务器之间传信的使者

#description
就像标志上那双飞翼凉鞋的主人——信使之神，Mercurius 在不同世界之间传递差事：从你的 Telegram 到沙箱、你的服务器、互联网和模型，再把结果带回来。一切都运行在你的服务器上。
::

::m-providers
---
groups:
  - title: 通过密钥接入的模型提供商
    names: [OpenRouter, OpenAI, Anthropic, Google Gemini, Vertex AI, AWS Bedrock, Moonshot, DeepSeek, xAI, Z.ai, DashScope, MiniMax, Groq, Nous, NVIDIA, Hugging Face, Fireworks, DeepInfra, Novita, Ollama, 任何兼容 OpenAI 的接口]
  - title: 订阅
    names: [通过 Claude Code 使用 Claude, Kimi Code, Antigravity, 通过 Codex 使用 ChatGPT, GitHub Copilot]
---
#title
任何模型，只用你允许的

#description
把模型分门别类——经济、主力、强力、视觉、语音、搜索。Mercurius 针对每个请求在你的列表内挑选，绝不调用你没有指定的模型。/usage 显示你的密钥和订阅的剩余额度。
::

::m-compare
---
more:
  label: 查看完整对比
  to: /zh-cn/compare/agents
criterionLabel: Mercurius、OpenClaw 与 Hermes Agent 对比
---
#title
智能体真正的差别在哪里

#description
智能体如今可以访问服务器、资金和其他人。买家最先问的是：谁批准高风险操作、命令在哪里运行、支出如何封顶、还有谁能使用这个智能体，以及事后能审计什么。
::

::m-agents
---
commands:
  - label: Claude Code
    cmd: claude mcp add --transport http mercurius-docs https://mercurius.opencck.org/mcp
  - label: 任意 MCP 客户端
    cmd: https://mercurius.opencck.org/mcp
links:
  - label: /llms.txt
    to: /llms.txt
  - label: /llms-full.txt
    to: /llms-full.txt
---
#title
问你的助手，而不是翻文档

#description
这份文档本身就是 MCP 服务器。把它接入 Claude Code 或任何 MCP 客户端，你的助手就会自己查找如何配置 Mercurius——英文、俄文、中文都可以。
::

::m-modules
---
builtIn:
  title: "内置"
  note: "安装后即可使用"
  items:
    - icon: i-lucide-box
      title: "核心"
      text: "应用、带 pgvector 的 PostgreSQL 和执行命令的沙箱"
    - icon: i-lucide-send
      title: "Telegram 和 WebSocket API"
      text: "群组、论坛话题、频道、文件和按钮"
    - icon: i-lucide-brain
      title: "记忆与夜间睡眠"
      text: "事实分层、语义搜索、记忆整理"
    - icon: i-lucide-calendar-clock
      title: "调度与项目"
      text: "按计划或签名 webhook 执行任务，免打扰时段"
    - icon: i-lucide-globe
      title: "网络搜索与阅读"
      text: "SearXNG、Brave、Tavily 或具备联网搜索的模型"
    - icon: i-lucide-puzzle
      title: "技能与 MCP"
      text: "技能目录；内置 skill-creator 和 memory-file"
    - icon: i-lucide-terminal
      title: "SSH 与邮件"
      text: "随附的 MCP 服务器，启动时安装到沙箱"
    - icon: i-lucide-network
      title: "智能体网络"
      text: "与其他 Mercurius 实例和智能体通过 A2A 通信"
optional:
  title: "模块"
  note: "默认关闭，各自运行在独立容器中"
  how: "开启方法：拉取该模块的子模块，在 COMPOSE_PROFILES 中加入其配置文件，并在 .env 中设置令牌。只有模块正常响应时，智能体才会获得对应工具。"
  offLabel: "默认关闭"
  items:
    - name: mercurius-browser
      text: "Chromium：网页、点击、脚本、截图"
      profile: "COMPOSE_PROFILES=browser"
      to: https://github.com/opencck/mercurius-browser
    - name: mercurius-media-docs
      text: "办公文档和 PDF 的文本；生成新的 docx、xlsx、pptx"
      profile: "COMPOSE_PROFILES=media-docs"
      to: https://github.com/opencck/mercurius-media-docs
    - name: mercurius-media-video
      text: "为不能看视频的模型提取视频画面和声音"
      profile: "COMPOSE_PROFILES=media-video"
      to: https://github.com/opencck/mercurius-media-video
    - name: mercurius-whisper
      text: "在你自己的机器上进行语音识别"
      profile: "COMPOSE_PROFILES=whisper"
      to: https://github.com/opencck/mercurius-whisper
    - name: mercurius-claude-code
      text: "通过 Claude Code 使用所有者订阅的 Claude"
      profile: "COMPOSE_PROFILES=claude-code"
      to: https://github.com/opencck/mercurius-claude-code
    - name: mercurius-antigravity
      text: "通过所有者的 Antigravity 订阅使用 Google 模型"
      profile: "COMPOSE_PROFILES=antigravity"
      to: https://github.com/opencck/mercurius-antigravity
    - name: mercurius-llama
      text: "基于 llama.cpp 的本地模型"
      profile: "COMPOSE_PROFILES=llama"
      to: https://github.com/opencck/mercurius-llama
    - name: mercurius-telegram-bot-api
      text: "自建 Bot API 服务器：文件最大 2000 MB"
      profile: "COMPOSE_PROFILES=telegram-api"
      to: https://github.com/opencck/mercurius-telegram-bot-api
packages:
  title: "构成核心的软件包"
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
内置，或一键开启

#description
核心是应用、数据库和沙箱。重量级部分有各自的仓库和容器，需要时再开启。
::

::m-cta
---
install:
  label: 部署到你的服务器
  to: /zh-cn/getting-started/installation
github:
  label: GitHub 源码
  to: https://github.com/opencck/mercurius
note: 一台装有 Docker Compose 的服务器、约 4 GB 内存、一个 Telegram 机器人和一个模型密钥。
---
#title
给它翅膀，钥匙留给自己。

#description
克隆仓库，填写 .env，启动容器，给你的机器人发消息。如果缺了什么，/doctor 会告诉你。
::
