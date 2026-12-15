---
title: "Mercurius — 运行在你自己服务器上的私人 AI 智能体"
description: "发一条消息——在 Telegram、Slack 或你自己的应用里——就能交给它搜索、文档、发帖、提醒和服务器工作。运行在你自己的服务器上，重要步骤前先征求你的同意。"
source: references/mercurius/README.cn.md@c6732c4c
seo:
  title: "运行在你自己服务器上的私人 AI 智能体"
  description: "发一条消息——在 Telegram、Slack 或你自己的应用里——就能交给它搜索、文档、发帖、提醒和服务器工作。运行在你自己的服务器上，重要步骤前先征求你的同意。"
  ogImage: https://mercurius.opencck.org/images/og-zh.jpg
---
<!-- spec: BRIEF §4.1 — главная: блоки в порядке брифа; факты — README Меркурия; оформление — DESIGN.md -->

:m-schema{name="Mercurius" description="运行在你自己服务器上的私人 AI 智能体：在 Telegram、Slack 和你的应用中接收任务，重要步骤前先征求同意。" url="https://mercurius.opencck.org/zh-cn"}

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
  - label: "安装"
    lines:
      - cmd: "mkdir mercurius && cd mercurius"
        comment: "文件夹名称随意"
      - cmd: "git clone https://github.com/opencck/mercurius.git ."
      - cmd: "git submodule update --init --depth 1 packages/llm packages/connectors packages/messenger packages/messenger-slack packages/messenger-telegram packages/search packages/i18n packages/mcp-client packages/memory packages/peer packages/device packages/todo skills/skill-creator skills/memory-file skills/context-compact services/web"
      - cmd: "cp .env.example .env && chmod 600 .env"
        comment: "填入模型密钥；如需 Telegram，再填机器人令牌和你的 id"
      - cmd: "sed -i \"s/^POSTGRES_PASSWORD=.*/POSTGRES_PASSWORD=$(openssl rand -hex 24)/;s/^SANDBOX_TOKEN=.*/SANDBOX_TOKEN=$(openssl rand -hex 24)/\" .env"
        comment: "数据库和沙箱的密码"
      - cmd: "chmod 1777 storage/app storage/browser storage/whisper"
      - cmd: "docker compose up -d --build"
  - label: "服务"
    kind: services
    note: "勾选智能体需要的服务——下面的命令会自动生成。"
    empty: "至少勾选一项服务"
    tokensComment: "服务令牌"
    services:
      - id: web
        name: "网页应用"
        text: "在浏览器和 Telegram Mini App 中与智能体聊天"
        default: true
      - id: browser
        name: "浏览器"
        text: "打开网站、填写表单、截取页面"
        default: true
      - id: media-docs
        name: "文档"
        text: "读取 PDF 和办公文件，创建表格和演示文稿"
        default: true
      - id: media-video
        name: "视频"
        text: "把视频拆成画面和声音"
      - id: whisper
        name: "语音"
        text: "在服务器上把语音消息转成文字"
      - id: llama
        name: "本地模型"
        text: "运行在你服务器上的 AI 模型，约需 3.5 GB 内存"
  - label: "配置"
    kind: models
    prompt: "›"
    note: "简单、日常和复杂任务的模型：点击即可更换；每一行作为单独的消息发给智能体"
    search: "搜索模型"
    levels:
      - key: CHEAP
        label: "简单任务"
        default: "openrouter:nvidia/nemotron-3.5-lightning:free"
      - key: MAIN
        label: "日常任务"
        default: "openrouter:nvidia/nemotron-3.5-super-vl:free"
      - key: STRONG
        label: "复杂任务"
        default: "openrouter:nvidia/nemotron-3-ultra-550b-a55b:free"
channels:
  label: "沟通渠道"
  items:
    - { icon: i-simple-icons-telegram, name: Telegram }
    - { icon: i-simple-icons-slack, name: Slack }
    - { icon: i-lucide-app-window, name: 浏览器 }
    - { icon: i-lucide-monitor, name: 桌面客户端 }
  more: "以及通过 API 接入的自有应用"
strip:
  - icon: i-simple-icons-opensourceinitiative
    label: "免费、开源"
  - icon: i-lucide-server
    label: "运行在你的服务器上"
  - title: "模型提供商：OpenRouter、OpenAI、Anthropic、Google Gemini、DeepSeek、Moonshot、Qwen、MiniMax、Ollama、Hugging Face、NVIDIA 等"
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
  - icon: i-simple-icons-modelcontextprotocol
    label: "接入你的服务"
---
#title
自主。安全。属于你。

#description
像对助理一样给 Mercurius 发消息——在 Telegram、Slack 或你自己的应用里。它会查找和比较、梳理文档、提醒事项、起草帖子——每个重要步骤前先问你，花费绝不超过你允许的额度。
::

::m-audience
---
items:
  - icon: i-lucide-briefcase
    who: "企业主"
    title: "让业务有人照看"
    text: "设置定期的公司经营报告——智能体按你的时间表发到你选定的聊天里。员工有各自的权限和支出上限，频道帖子只有在你同意后才会发布。"
  - icon: i-lucide-megaphone
    who: "营销人员"
    title: "从创意到发布"
    text: "研究竞争对手的网站和资料，梳理文档和图片，把结论整理成表格或演示文稿，并起草帖子——经你批准后发布。"
  - icon: i-lucide-palette
    who: "设计师"
    title: "从参考到落地"
    text: "拆解设计稿或截图——结构、文案、元素——从网站收集视觉参考，并为开发者写好页面说明。提供 MCP 服务器（一种通用的接入标准）的设计工具，经你批准后智能体即可接入。"
  - icon: i-lucide-code
    who: "开发者"
    title: "代码、项目和服务器"
    text: "读懂陌生代码，找出错误原因并提出修复方案，在项目仓库中编写和改进代码。你服务器上的命令都要先经确认，并记入日志。"
  - icon: i-lucide-graduation-cap
    who: "学习和研究的人"
    title: "带来源的答案"
    text: "同时使用多个搜索服务，阅读文章和文档，整理主题摘要——并记住已经找到的内容。"
  - icon: i-lucide-house
    who: "个人和家庭"
    title: "少操心小事"
    text: "在合适的时间提醒重要事项，查找并比较商品，梳理语音消息，在网站上填写表单。"
notFor:
  text: "正在挑选 AI 智能体？"
  link:
    label: "比较 Mercurius 与 OpenClaw、Hermes Agent"
    to: /zh-cn/compare/agents
---
#title
适合任何工作的助手

#description
Mercurius 帮你处理工作和日常事务：查找和比较、梳理文档、起草文本、盯住期限。它分担一部分工作，让你把时间留给最重要的事。
::

::m-features
---
more:
  label: "工作原理"
  to: /zh-cn/getting-started/introduction
items:
  - icon: i-lucide-repeat
    title: 把任务做完
    text: 把工作拆成步骤，在你设定的时间和支出上限内完成。已开始的任务在服务器重启后也会继续。
    to: /zh-cn/agent/agent-loop
  - icon: i-lucide-brain
    title: 记住重要的事
    text: 保存带来源和可信度的事实——按人和项目分别保存——并在夜间检查记忆中的重复和矛盾。
    to: /zh-cn/memory/layers
  - icon: i-lucide-server
    title: 管理你的服务器
    text: 通过安全通道连接服务器，只执行被允许的命令，并记录每一条。密码保存在单独的保险库中。
  - icon: i-lucide-globe
    title: 在网上搜索和阅读
    text: 通过多个搜索服务查找，阅读网页和文档；在需要点击和填写的网站上使用自己的浏览器。
  - icon: i-lucide-puzzle
    title: 学习新技能、接入新服务
    text: 自行安装技能、接入外部工具，但只有经你批准后才会用于工作。
  - icon: i-lucide-calendar-clock
    title: 按计划工作并管理项目
    text: 按计划或按其他系统的信号执行任务，遵守免打扰时段；每个项目都有自己的卡片、文件夹、技能和任务。
  - icon: i-lucide-users
    title: 与团队协作
    text: 访客需等待你的决定；每位成员有各自的权限、限额、项目和记忆。
    to: /zh-cn/people/roles
  - icon: i-lucide-network
    title: 与其他智能体协同工作
    text: 把任务分给自己的助手，也能通过网络把部分工作交给其他智能体——Mercurius 或支持开放 A2A 协议的智能体——再汇总结果。智能体通过密钥互相识别，每个都遵守自己所有者的规则。
    to: /zh-cn/network/a2a
  - icon: i-lucide-sparkles
    title: 从自己的工作中学习
    text: 复盘过去的任务并提出改进。每项改进都由另一个模型在测试任务上检查；经你批准后启用，并可回滚。
    to: /zh-cn/agent/system-prompt
---
#title
交给它，你去忙自己的事

#description
Mercurius 会自己把任务拆成步骤、选择工具，并带着结果回来。它能做的事如下。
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
    title: "记住事实，而不是复述"
    text: "每条陈述单独保存：来源、可信程度以及如何变化。你说过的话比智能体的推断更有分量，出过错的事实会失去可信度。"
  - icon: i-lucide-users
    title: "按人和项目分开"
    text: "每个人、每个项目都有自己的记忆区域。智能体在一次对话中了解到的内容，不会出现在别人的对话里。"
  - icon: i-lucide-filter
    title: "只为任务汇集需要的内容"
    text: "每一步之前，智能体会把你的规则、个人资料、项目简介，以及与当前工作相关的事实和过往对话放在一起。它在你服务器上的数据库中按词语和语义搜索——记忆文本不会发给外部服务。"
  - icon: i-lucide-moon-star
    title: "夜间巩固重要内容"
    text: "开启夜间睡眠后，智能体会找出重复和矛盾——例如同一个人对应两个不同的城市——并把你在不同日子反复提到的内容转入长期记忆。删除或修改什么由你决定；它的规则不会被改动。"
compare:
  caption: "不同智能体的记忆是如何设计的"
  products: ["Mercurius", "OpenClaw", "Hermes Agent"]
  rows:
    - label: "如何保存"
      values: ["带来源、可信度和变更历史的独立事实", "文件中的笔记和每日记录", "两个小文件——笔记和个人资料；独立事实只能通过外部插件"]
    - label: "按人和项目分开"
      values: ["是：每个人和每个项目都有自己的记忆", "未说明", "未说明"]
    - label: "交给模型的内容"
      values: ["规则、个人资料、项目，以及只与消息相关的事实", "搜索到的笔记片段", "每次请求都带上两个完整文件，并可搜索过往对话"]
    - label: "语义搜索"
      values: ["在你的服务器上，无需外部服务", "默认通过外部服务，也可在自己的服务器上运行", "只能通过外部插件"]
    - label: "夜间处理"
      values: ["找出重复和矛盾；有争议的由你决定", "默认开启，把重要内容转入记忆文件", "通过单独的插件"]
links:
  - { label: 记忆层, to: /zh-cn/memory/layers }
  - { label: 夜间睡眠, to: /zh-cn/memory/sleep }
---
#title
记得你、你的事务和你们的约定

#description
不必反复说同样的话。Mercurius 记住关于你和你项目的事实，每项任务只带上需要的内容，夜间整理记忆。记忆决定了智能体工作的准确程度，所以它的设计比其他智能体更深入。
::

::m-dialog
---
dateLabel: 今天
inputLabel: 消息
chatLabel: 与 Mercurius 对话的示例
bot:
  name: Mercurius
  status: 机器人
task: "写一篇“周日前全场八折”的帖子，并发布到店铺频道。"
plan: "计划：撰写文案、拟定标题，发布到“店铺”频道。发布只在你确认后进行。"
approval:
  title: 需要确认
  command: "发布到“店铺”频道：“周日前全场八折……”"
  allow: 允许
  always: 始终允许
  deny: 拒绝
result: "完成。帖子已发布到“店铺”频道。"
points:
  - "发帖、发送文件和代码、服务器命令以及带密码的请求，都会等待你的确认。"
  - "“始终允许”只适用于这一操作和这一目标，而不是全部。"
  - "你服务器上的每条命令都会按规则检查并记录在日志中。"
---
#title
重要步骤，只在你同意后执行

#description
日常工作 Mercurius 自己完成。在无法撤销的操作之前——发布、发送、修改服务器——它会展示准备做什么，并等待你的答复。
::

::m-route
---
diagramLabel: "Mercurius 的工作方式：你在聊天软件或自己的应用里发消息；Mercurius 规划并执行；不可逆的步骤等待你的确认；工作在智能体自己的工作区、你的服务器、互联网上进行，并使用你选定的 AI 模型。"
you:
  title: "你"
  text: "聊天软件或你的应用"
core:
  title: "Mercurius"
  text: "规划、记忆、分配工作"
gate: "你的确认"
targets:
  - title: "智能体工作区"
    text: "独立且受保护，在你设定的限额内"
  - title: "你的服务器"
    text: "只执行允许的命令，全部记录"
  - title: "互联网"
    text: "搜索、网站、文档"
  - title: "AI 模型"
    text: "简单的交给便宜的，困难的交给强大的"
---
#title
你与事务之间的信使

#description
就像标志上那位穿着带翼凉鞋的神，Mercurius 来回传递差事：你发消息写下需求，它自己判断需要做什么——上网搜索、处理文件、登录你的服务器或询问合适的 AI 模型——然后带回结果。
::

::m-providers
---
groups:
  - title: "使用密钥"
    names: [OpenRouter, OpenAI, Anthropic, Google Gemini, Vertex AI, AWS Bedrock, Moonshot, DeepSeek, xAI, Z.ai, DashScope, MiniMax, Groq, Nous, NVIDIA, Hugging Face, Fireworks, DeepInfra, Novita, Ollama, 以及其他兼容服务]
  - title: "使用你的订阅"
    names: [通过 Claude Code 使用 Claude, Kimi Code, Antigravity, 通过 Codex 使用 ChatGPT, GitHub Copilot]
---
#title
最好的 AI 模型，由你选择

#description
ChatGPT、Claude、Gemini、DeepSeek 等众多模型——用密钥，或用你已有的订阅。Mercurius 把简单任务交给便宜的模型，把困难任务交给强大的模型，绝不使用你没有选定的模型，并在聊天中显示账户还剩多少。
::

::m-compare
---
more:
  label: 查看完整对比
  to: /zh-cn/compare/agents
criterionLabel: Mercurius、OpenClaw 与 Hermes Agent 对比
---
#title
为什么选择 Mercurius，而不是其他智能体

#description
人们把资金、数据和服务器访问权交给智能体。我们按同样的问题比较了 Mercurius、OpenClaw 和 Hermes Agent。在其他智能体的文档中没有找到的内容，我们如实标注为“未说明”。
::

::m-agents
---
commands:
  - label: Claude Code
    cmd: claude mcp add --transport http mercurius-docs https://mercurius.opencck.org/mcp
  - label: "任何支持 MCP 的助手"
    cmd: https://mercurius.opencck.org/mcp
links:
  - label: "给 AI 的文档——简版"
    to: /llms.txt
  - label: "给 AI 的文档——完整版"
    to: /llms-full.txt
---
#title
安装有疑问？问你自己的 AI 助手

#description
Mercurius 有详细的文档。把它接入你的 AI 助手，助手就会告诉你如何安装和配置智能体。任何支持 MCP 的助手都可以——MCP 是接入外部资料的通用标准。
::

::m-modules
---
builtIn:
  title: "内置"
  note: "在上文介绍的全部功能之外"
  items:
    - icon: i-lucide-shield-check
      title: "受保护的工作区"
      text: "智能体的命令与你的系统隔离运行，并遵守你设定的限额"
    - icon: i-lucide-send
      title: "Telegram、Slack 和你的应用"
      text: "群组、话题、频道和讨论串、文件和按钮；自有应用可通过 API 接入"
    - icon: i-lucide-monitor
      title: "浏览器与桌面应用"
      text: "网页应用以及 Windows、macOS 和 Linux 桌面客户端：项目聊天、语音消息、管理智能体；经你允许，智能体可以在你的电脑上工作"
    - icon: i-lucide-mail
      title: "邮件"
      text: "读取并发送你邮箱中的邮件"
    - icon: i-lucide-network
      title: "智能体网络"
      text: "把任务交给其他智能体——你自己的或别人的——并汇总结果"
optional:
  title: "模块"
  note: "需要时再接入"
  how: "模块在服务器上接入——之后智能体就会获得新的工具。"
  howLink:
    label: "如何接入模块"
    to: "https://github.com/opencck/mercurius/blob/master/README.cn.md"
  items:
    - icon: i-lucide-app-window
      name: "浏览器"
      text: "打开网站、点击、填写表单并截取页面"
      to: https://github.com/opencck/mercurius-browser
    - icon: i-lucide-file-text
      name: "文档"
      text: "读取办公文档和 PDF，创建表格、文本和演示文稿"
      to: https://github.com/opencck/mercurius-media-docs
    - icon: i-lucide-film
      name: "视频"
      text: "把视频拆成画面和声音，供不能看视频的模型使用"
      to: https://github.com/opencck/mercurius-media-video
    - icon: i-lucide-mic
      name: "语音"
      text: "在你的服务器上把语音消息转成文字"
      to: https://github.com/opencck/mercurius-whisper
    - icon: i-simple-icons-anthropic
      name: "订阅版 Claude"
      text: "使用你的订阅调用 Claude 模型，无需单独密钥"
      to: https://github.com/opencck/mercurius-claude-code
    - icon: i-simple-icons-googlegemini
      name: "订阅版 Google"
      text: "使用你的 Antigravity 订阅调用 Google 模型"
      to: https://github.com/opencck/mercurius-antigravity
    - icon: i-lucide-cpu
      name: "本地模型"
      text: "在你自己的服务器上运行的模型"
      to: https://github.com/opencck/mercurius-llama
    - icon: i-lucide-paperclip
      name: "Telegram 大文件"
      text: "自建 Telegram 服务器，支持最大 2 GB 的文件"
      to: https://github.com/opencck/mercurius-telegram-bot-api
code:
  label: "GitHub 上的 Mercurius 代码"
  to: https://github.com/opencck/mercurius
---
#title
核心功能即刻可用，其余按需添加

#description
主要功能安装后即可使用。附加模块——浏览器、文档、语音识别、本地模型——在需要时于服务器上接入。
::

::m-cta
---
install:
  label: 部署到你的服务器
  to: /zh-cn/getting-started/installation
github:
  label: GitHub 源码
  to: https://github.com/opencck/mercurius
note: 你需要自己的服务器，以及至少一个 AI 模型的密钥。分步说明见文档。
---
#title
给它翅膀，钥匙留给自己。

#description
从 GitHub 获取 Mercurius，接入模型密钥和你的服务，在自己的服务器上启动智能体——然后给它布置任务。进展和结果它会主动告诉你。
::
