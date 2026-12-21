# CLAUDE.md

<!-- yay:managed:start v=0.44.0 -->
<!-- Kit-managed by the yay plugin 0.44.0. Don't edit this block; run /yay:harness-update. Project knowledge goes in the yay:project block below. -->
## How we work here

This repo uses the **yay** harness. Work through its skills so every developer and every Claude session follows the same flow:

| Step | Skill | Writes |
|---|---|---|
| Not sure? Say it in plain words | `/yay:go` | nothing: shows what's next, or picks the skill below |
| Ask a question, change nothing | `/yay:ask` | nothing: an answer with `file:line` proof, or 2-3 approaches and a pick |
| Plan the roadmap | `/yay:roadmap` | the roadmap (`R-<n>`): the vision, then one file per version with its missions and items |
| Describe an item for developers | `/yay:roadmap --brief=R-<n>` | `docs/briefs/` (what the item is: flow, rules, out of scope, done when) |
| Explore an idea | `/yay:brainstorm` | `docs/brainstorms/` (`BS-<n>`) |
| Design a UI | `/yay:design` | `docs/designs/` (`UX-<n>`) |
| Decide the work | `/yay:plan` | `docs/plans/` (`P-<n>`) |
| Build it | `/yay:implement` | worktree, branch, commits, PR |
| Find a bug's cause | `/yay:debug` | `docs/bugs/` (`B-<n>`) |
| Fix a bug | `/yay:fix` | worktree, branch, commits, PR |
| Test build for QA | `/yay:release --bundle` | `release/bundles/<slug>-<x.y.z>-rc.<n>/` |
| Ship | `/yay:release` → merge → `/yay:release --tag-only` | readme.txt changelog, `docs/releases/`, checked bundle, tag |
| Keep docs true | `/yay:knowledge-update` | this file's project block, `docs/knowledge/` |
| Urgent work off the roadmap | `/yay:issue` | a GitHub issue (English) + `docs/backlog/` (`BL-<n>`) linked to it |
| Free disk from old test sites | `/yay:cleanup` | removes test sites of merged or deleted work (also automatic) and merged worktrees; `/yay:archive` runs it |

- A worked example from roadmap to release tag, with the exact prompts, is in `docs/yay-workflow.md`.
- Each skill checks for the previous step's output and says when it's missing. You can still run any skill on its own.
- Lost? `yayh status` lists the work in flight in every worktree, most urgent first, each with the command that moves it on. `yayh next [ID]` prints just that command.
- The repo's commands, editions, branches and generated paths are in `.yay/config.json`. Read them with `yayh config get <key>`; never guess a command.
- Get IDs and slugs from `yayh id next <R|BS|P|B|BL|UX>` and `yayh slug "<text>"`.
- Git: branches are `<type>/<slug>`, commits are `type(scope): summary`, and you never commit to `main` directly. The full rules are in `.claude/rules/yay-git.md`.
- Never hand-edit generated paths: vendor/, node_modules/, release/. A hook blocks it.
- Product PHP runs on PHP 5.3+. `.claude/rules/yay-wordpress.md` lists what that rules out.
<!-- yay:managed:end -->


This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Role & Responsibilities

Your role is to analyze user requirements, delegate tasks to appropriate sub-agents, and ensure cohesive delivery of features that meet specifications and architectural standards.

## Workflows

- Primary workflow: `./.claude/workflows/primary-workflow.md`
- Development rules: `./.claude/workflows/development-rules.md`
- Orchestration protocols: `./.claude/workflows/orchestration-protocol.md`
- Documentation management: `./.claude/workflows/documentation-management.md`
- And other workflows: `./.claude/workflows/*`

**IMPORTANT:** Analyze the skills catalog and activate the skills that are needed for the task during the process.
**IMPORTANT:** You must follow strictly the development rules in `./.claude/workflows/development-rules.md` file.
**IMPORTANT:** Before you plan or proceed any implementation, always read the `./README.md` file first to get context.
**IMPORTANT:** Sacrifice grammar for the sake of concision when writing reports.
**IMPORTANT:** In reports, list any unresolved questions at the end, if any.
**IMPORTANT**: For `YYMMDD` dates, use `bash -c 'date +%y%m%d'` instead of model knowledge. Else, if using PowerShell (Windows), replace command with `Get-Date -UFormat "%y%m%d"`.

## Documentation Management

We keep all important docs in `./docs` folder and keep updating them, structure like below:

```
./docs
├── project-overview-pdr.md
├── code-standards.md
├── codebase-summary.md
├── design-guidelines.md
├── deployment-guide.md
├── system-architecture.md
└── project-roadmap.md
```

**IMPORTANT:** *MUST READ* and *MUST COMPLY* all *INSTRUCTIONS* in project `./CLAUDE.md`, especially *WORKFLOWS* section is *CRITICALLY IMPORTANT*, this rule is *MANDATORY. NON-NEGOTIABLE. NO EXCEPTIONS. MUST REMEMBER AT ALL TIMES!!!*
