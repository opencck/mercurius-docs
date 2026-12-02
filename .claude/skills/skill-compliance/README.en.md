# Legal Compliance Engine

A skill for drafting and auditing the legal documents websites and online services need for handling
personal data and commercial terms with customers.

Repository: [github.com/rekryt/skill-compliance](https://github.com/rekryt/skill-compliance)

## Installation

The skill is distributed as a plain folder with `SKILL.md` at its root — in the repository, `SKILL.md` and
everything else (`references/`, `templates/`, `scripts/`, etc.) live directly at the repo root, with no
nested `dist/` folder. Install by copying the whole repository into Claude Code's skills directory.

**Option 1 — for a single project only:**

```bash
git clone https://github.com/rekryt/skill-compliance.git
mkdir -p .claude/skills
cp -r skill-compliance .claude/skills/skill-compliance
```

**Option 2 — globally, for all of the user's projects:**

```bash
git clone https://github.com/rekryt/skill-compliance.git
mkdir -p ~/.claude/skills
cp -r skill-compliance ~/.claude/skills/skill-compliance
```

Important: copy it so that `SKILL.md` ends up directly at
`.claude/skills/skill-compliance/SKILL.md` — if it ends up one level deeper (e.g.
`.../skill-compliance/skill-compliance/SKILL.md`), the agent won't find it.

To keep the skill updated alongside the repository without re-copying, symlink instead of `cp -r`:

```bash
ln -s "$(pwd)/skill-compliance" .claude/skills/skill-compliance
```

After installing, restart Claude Code (or start a new session) — the skill will appear in the available
skills list and be suggested automatically when a relevant request comes up (drafting a policy/consent/
offer, auditing a site for 152-FZ/GDPR compliance, etc.), or can be invoked explicitly via
`/skill-compliance` if your Claude Code version supports slash-invoking skills.

⚠️ The exact skills directory path (`.claude/skills/`) and auto-discovery mechanism may differ depending on
your Claude Code version/installation method (CLI, plugin, marketplace) — if the instructions above don't
work, check the current Claude Code documentation on installing skills.

## What it does

- **Drafts three core documents** tailored to a specific project: a Privacy Policy / Personal Data
  Processing Policy, Consent to Personal Data Processing (including a separate cookie consent), and a
  Public Offer / Terms of Service (for e-commerce, SaaS, marketplace, and other business models).
- **Also drafts**: a Cookie Policy, a DPA (Data Processing Agreement for B2B), a Refund/Delivery Policy, and
  a baseline AML/KYC policy.
- **Audits a website for compliance**: whether there's a working cookie-consent banner, a privacy-policy
  checkbox and a separate personal-data-consent checkbox on forms, whether the required documents are
  accessible, and whether data localization requirements are met.
- **Determines the applicable law** based on the operator's jurisdiction, where data is physically stored,
  and the audience's geography.

## What it's based on

The priority jurisdiction is **Russia** (Federal Law 152-FZ "On Personal Data", Administrative Code Art.
13.11, Civil Code, Consumer Protection Law, the platform-economy law). Also supported: **GDPR** (EU),
**CCPA/CPRA** (California, US) plus an overview of other US states, **Belarus**, **Kazakhstan**, and a
baseline level for **Brazil** (LGPD) and **China** (PIPL).

The entire legal knowledge base in `references/` is compiled from primary sources with last-verified dates
and explicit flags wherever information wasn't collected verbatim or needs cross-checking — the skill does
not present assumptions as confirmed facts.

## How to use it

Describe your project in conversation: what site/service, where it's registered, what data you collect,
what third-party services you use (analytics, payments, etc.). The skill will ask clarifying questions and
generate documents tailored to your specific project. For a website audit, just provide a URL and ask for a
compliance check.

A detailed overview is in `docs/overview.md`. Example outputs are in `examples/`.

## Structure

```
dist/
├── SKILL.md          — core instructions for the agent
├── docs/              — human-readable overview
├── evals/             — test scenarios
├── examples/          — de-identified input/output examples
├── references/        — legal knowledge base and document structures
├── scripts/           — website audit scanner, template-to-document generator
├── templates/         — de-identified document templates with placeholders
└── workflows/         — step-by-step usage scenarios
```

## Important

This is not a substitute for a lawyer. The skill produces a solid first draft of the documents and a
structured list of audit findings — a human lawyer should do the final review for a real business,
especially in regulated industries (fintech, healthcare) or non-standard business models. Every template
and example in this skill is fully de-identified — no real company names or details from source material;
generated documents contain only data the user themselves provided.

Русская версия: [README.md](README.md).
