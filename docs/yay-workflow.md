<!-- Kit-managed by the yay plugin 0.44.0. Run /yay:harness-update instead of editing; put repo-specific notes in another docs/ file. -->
# From roadmap to release

A worked example: shipping **v1.0.0** of this plugin with three features, from the roadmap to the release tag. Lines starting with `/yay:` are typed into Claude Code; lines starting with `yayh` are run in the terminal.

The skill table and the git rules are in the "How we work here" block of [`CLAUDE.md`](../CLAUDE.md) and in `.claude/rules/yay-git.md`. Every skill shows its options as you type it.

```
/yay:roadmap add "X; Y; Z" --target=1.0.0  →  /yay:roadmap --target=1.0.0  →  /yay:implement R-1 (each item)
→ merge the PRs  →  /yay:release --bundle  →  /yay:release 1.0.0  →  merge  →  /yay:release --tag-only  →  /yay:archive
```

Don't remember a command? Type `/yay:go` followed by what you want in plain words, and it runs the right skill.

## 0. Before you start

```
/yay:setup                 # checks the machine and the repo, fixes what's safe
```

## 1. Put the release's features on the roadmap

```
/yay:roadmap add "Feature X [M]; Feature Y [S]; Feature Z [L]" --target=1.0.0   # → R-1, R-2, R-3, one PR
/yay:roadmap --target=1.0.0          # says when 1.0.0 can be released (an estimate) and what to cut if that's too late,
                                     # and writes docs/roadmap/release-1.0.0.md, the release brief
```

- The roadmap is where you learn the direction before you brainstorm or build: read it. The README holds the vision (where the plugin is going), and each version has its own file, `v<x.y.z>.md`, which opens with its missions (what that release gives customers, one line each) and then lists its items; an item may point at one of them with `- mission:`. Items with no version yet are in `later.md`. `/yay:roadmap` (no arguments) plans or re-plans all of it and asks for the vision when there is none.
- Each item gets an `acceptance:` line: what a user can see or do when it's done. Its plan's Goal and Verify start from it.
- **Briefs: what each item is, for the developers.** Once the roadmap is written, `/yay:roadmap` offers to brief the new items: it drafts each one from what it found, asks one round of questions on the gaps (edge cases, out of scope, how we know it's done), and writes `docs/briefs/R-<n>-<slug>.md`. Any time later: `/yay:roadmap --brief=R-2 "your notes"`, or `--brief "an idea"` to add the item and brief it at once. Developers' skills read the brief first; items without one work as before.
- The release brief is written by hand and read by people: the goal, the release criteria `/yay:release` checks, what's out of scope (and what gets cut first if it runs late), the risks, and open questions with the proposal used until they're answered.

- Plain words work too: `/yay:roadmap add X, Y and Z for 1.0.0`. Retargeting and dropping are words as well: `/yay:roadmap R-4 to 1.1.0`, `/yay:roadmap move R-4 to later`, `/yay:roadmap drop R-6`. So are missions: `/yay:roadmap 1.1.0 is also about trust: shoppers see the final price early`. `--target=minor` (or `patch`, `major`) means the next such version.
- Sizes: S = 1 dev-day, M = 1.5, L = 2.5 (an AI-assisted build plus half a day of review, QA and release). There are no sprints: `yayh roadmap eta` estimates each version's release date from the sizes still open and the pace so far (0.8 dev-days a working day until 2 items are built, then their sizes over the working days they took).
- Each command opens one `docs(roadmap): …` PR. Merge it.
- An item reads `done` once its plans are merged (`yayh roadmap sync`), so it no longer counts as open work while it waits for the release. The release turns it into `shipped:<version>`.
- `/yay:roadmap --status --target=1.0.0` shows what's left for the version and its estimated release date, and `/yay:roadmap --status` every open version; neither changes anything.
- Moved a feature to the next version? `/yay:roadmap R-3 to 1.1.0`.

## 2. Build each item

```
/yay:brainstorm R-1              # 2-4 approaches; shows a picture of the result and discusses it until it matches → BS-1
/yay:design BS-1                 # only when users will see new UI → UX-1
/yay:plan BS-1                   # tasks, tests, verify checks → P-1
/yay:implement P-1               # its own worktree and branch, a commit per task, tests, review, PR
```

Do the same for R-2 and R-3. A small item can go straight to `/yay:implement R-2`; it picks the lane (tiny, or a plan) and says which.

## 3. The developer's part

- **Review and merge each PR** into `main` on GitHub. Nothing merges on its own.
- **Where am I?**
  ```
  yayh status          # everything in flight, most urgent first, with the command that moves each on
  yayh next            # just the next command
  yayh next R-2        # the next step for one item
  ```
- **A bug along the way:**
  ```
  /yay:debug "what you see, in plain words"   # root cause with file:line evidence → B-1
  /yay:fix B-1                                # minimal fix + regression test + PR
  ```
- **A question, and nothing should change:**
  ```
  /yay:ask "how does the fee get onto the order?"   # the answer with file:line proof, no file written
  /yay:ask "order meta or a custom table for this?"   # 2-3 approaches, a pick, and when it stops being right
  ```
- **Urgent work that isn't on the roadmap:**
  ```
  /yay:issue "what's needed, in your words"   # asks 1-3 questions, shows the draft, posts it → #12 + BL-3
  /yay:fix "#12 …"  or  /yay:implement "#12 …"  # the PR says Closes #12
  ```

## 4. Release v1.0.0

```
/yay:release --bundle            # QA build (1.0.0-rc.1): zips and screenshots in release/bundles/
/yay:release 1.0.0 --dry-run     # preview the version, changelog, checks and build
/yay:release 1.0.0               # release PR; marks the roadmap items shipped, ticks the brief's release criteria it can verify and asks about the rest
# merge the release PR, then:
/yay:release --tag-only          # tag it and build the final zip from the tag
```

Send the `release/bundles/<slug>-<version>/` folder to QA or the store. It holds the zips, `MANIFEST.txt` (sha256), a tester `README.md` and the `ui/` screenshots.

## What each step leaves behind

| ID | What | Where |
|---|---|---|
| `R-<n>` | Roadmap item | `docs/roadmap/v<x.y.z>.md` (the version that ships it), or `later.md` |
| `R-<n>` brief | What one item is, written by the product manager | `docs/briefs/R-<n>-<slug>.md` |
| `BS-<n>` | Brainstorm | `docs/brainstorms/` |
| `UX-<n>` | UI/UX design | `docs/designs/` |
| `P-<n>` | Plan | `docs/plans/` |
| `B-<n>` | Bug report | `docs/bugs/` |
| `BL-<n>` | Backlog idea, open decision or deferred work | `docs/backlog/` |

Each artifact is a markdown file, so the next step (or the next person) picks up where the last one stopped.
