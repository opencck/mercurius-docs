---
title: Mercurius — 运行在你自己服务器上的自主智能体
description: Mercurius 是开源的自主智能体：通过 Docker Compose 部署在你自己的服务器上，通过 Telegram 交流。所有不可逆的操作都要等你确认。
source: references/mercurius/README.cn.md@0fc19d22
---
<!-- spec: BRIEF §4.1 — главная: блоки в порядке брифа; факты — README Меркурия; оформление — DESIGN.md -->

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
tabs:
  - label: 服务器
    lines:
      - cmd: git clone https://github.com/opencck/mercurius.git
      - cmd: cd mercurius && cp .env.example .env
      - cmd: chmod 600 .env
        comment: 然后填写机器人令牌、你的 id、模型密钥
      - cmd: docker compose up -d --build
  - label: 模块
    lines:
      - cmd: git submodule update --init --depth 1 services/browser services/media-docs
      - cmd: echo "COMPOSE_PROFILES=browser,media-docs" >> .env
        comment: 以及 BROWSER_TOKEN、MEDIA_DOCS_TOKEN
      - cmd: docker compose up -d --build
facts:
  - MIT 许可证
  - 支持中文、英文和俄文
  - OpenRouter、OpenAI、Anthropic、Gemini 等 30 多家提供商
  - 通过 MCP 为 AI 智能体提供文档
---
#title
你自己的智能体，运行在你自己的服务器上。

#description
Mercurius 在你掌控的机器上以 Docker Compose 运行，通过 Telegram 机器人为你工作：搜索网络、编写代码、通过 SSH 管理服务器、规划和测试。所有不可逆的操作都要等你确认。
::

::m-dialog
---
chatLabel: 在 Telegram 中与 Mercurius 对话的示例
bot:
  name: Mercurius
  status: 正在执行任务
task: 更新 prod 上的 nginx，并检查网站是否仍能访问。
plan: 计划：检查当前版本，升级软件包，重新加载 nginx，请求首页。升级需要通过 SSH 连接 prod。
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
先问你，再动手

#description
你用平常的话给 Mercurius 布置任务。它制定计划，自己完成安全的部分，遇到无法撤销的操作就停下来发确认卡片。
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
  - icon: i-lucide-brain
    title: 记忆
    text: 带来源的分层事实、语义搜索、/memory 和 /forget，以及对记忆内容的夜间检查。
  - icon: i-lucide-server
    title: 服务器
    text: 密钥保险库、服务器登记、带命令策略和日志的 SSH、经 VLESS 的路由。
  - icon: i-lucide-globe
    title: 互联网
    text: 通过 SearXNG、Brave、Tavily 或具备联网搜索的模型进行搜索；阅读网页和文档；独立容器中的浏览器。
  - icon: i-lucide-puzzle
    title: 技能与 MCP
    text: 经你批准的技能目录、来自 GitHub 的 SKILL.md 技能、在沙箱中通过 HTTP 和 stdio 运行的 MCP 服务器。
  - icon: i-lucide-calendar-clock
    title: 调度与项目
    text: 按计划或经签名的 webhook 执行任务，支持免打扰时段；项目带有卡片、文件夹、技能和任务。
  - icon: i-lucide-users
    title: 参与者
    text: 陌生人需等你决定；每个参与者都有自己的工具、限额、项目和记忆。
  - icon: i-lucide-git-fork
    title: 任务委派
    text: 拥有干净上下文和独立权限的工作者，按部分选择模型，为高成本部分配备校验者，支持后台运行。
  - icon: i-lucide-sparkles
    title: 自我改进
    text: 分析自己的运行轨迹并提出修改；每项修改都要通过评测任务集和你的确认，并可回滚。
---
#title
它能做什么

#description
一个智能体，替你完成原本要在终端和浏览器里手动做的工作。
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
工作原理

#description
一切都运行在你的服务器上：智能体、它的 PostgreSQL 数据库和执行命令的沙箱。浏览器、文档、视频、语音等重量级部分是可选模块，由你自行开启。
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
模型由你选择

#description
Mercurius 会根据你设定的列表，为每个请求选择经济、主力或强力模型，并在 /usage 中显示密钥和订阅的剩余额度。
::

::m-compare
---
more:
  label: 查看完整对比
  to: /zh-cn/compare/agents
criterionLabel: Mercurius、OpenClaw 与 Hermes Agent 对比
checkedLabel: 核对日期
sourcesLabel: 来源
---
#title
Mercurius、OpenClaw 与 Hermes Agent

#description
三个可以自行部署的开源智能体。它们的区别在于运行位置和侧重点：OpenClaw 和 Hermes 支持更多聊天应用，并可一条命令安装；Mercurius 是一个以你的确认为核心的服务器端智能体。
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
你的 AI 助手能读懂的文档

#description
这份文档本身就是一个 MCP 服务器：可以列出页面、读取页面，并在三种语言中搜索。把它接入你的编程助手，直接询问如何配置 Mercurius。
::

::m-modules
---
groups:
  - title: 模块与内置 MCP
    repos:
      - name: mercurius-browser
        text: Chromium：网页、点击、脚本、截图
        to: https://github.com/opencck/mercurius-browser
      - name: mercurius-media-docs
        text: 办公文档和 PDF 的文本；生成新的 docx、xlsx、pptx
        to: https://github.com/opencck/mercurius-media-docs
      - name: mercurius-media-video
        text: 为不能看视频的模型提取视频画面和声音
        to: https://github.com/opencck/mercurius-media-video
      - name: mercurius-whisper
        text: 在你自己的机器上进行语音识别
        to: https://github.com/opencck/mercurius-whisper
      - name: mercurius-claude-code
        text: 通过 Claude Code 使用所有者订阅的 Claude
        to: https://github.com/opencck/mercurius-claude-code
      - name: mercurius-telegram-bot-api
        text: 在 Telegram 中收发最大 2000 MB 的文件
        to: https://github.com/opencck/mercurius-telegram-bot-api
      - name: mercurius-mcp-ssh, mercurius-mail-mcp
        text: SSH 和邮件（IMAP 与 SMTP），作为内置 MCP 服务器
        to: https://github.com/opencck/mercurius-mcp-ssh
  - title: 软件包
    repos:
      - name: mercurius-llm
        text: 统一的大语言模型接口：工具、流式输出、令牌和成本
        to: https://github.com/opencck/mercurius-llm
      - name: mercurius-memory
        text: 带版本和来源的事实，按键和向量回忆
        to: https://github.com/opencck/mercurius-memory
      - name: mercurius-messenger
        text: 通信渠道接口和 Telegram Bot API 适配器
        to: https://github.com/opencck/mercurius-messenger
      - name: mercurius-search
        text: 统一接口下的网络搜索，带顺序和缓存
        to: https://github.com/opencck/mercurius-search
      - name: mercurius-peer
        text: 智能体之间通过 A2A 通信，使用 P-256 密钥和签名
        to: https://github.com/opencck/mercurius-peer
      - name: mercurius-mcp-client
        text: 基于 Streamable HTTP 的 MCP 客户端
        to: https://github.com/opencck/mercurius-mcp-client
---
#title
从里到外完全开源

#description
重量级和可选的部分各有独立仓库，通过 compose 配置文件开启。在 Mercurius 之外也有用的组件是可以单独使用的软件包。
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
让你自己的智能体开始工作

#description
克隆仓库，填写 .env，启动容器，给你的机器人发消息。/doctor 会告诉你需要修复什么。
::
