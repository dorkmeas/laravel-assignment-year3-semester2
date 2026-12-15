# CampusDesk — Git Integration Package

This folder explains how to apply the CampusDesk implementation onto a fresh clone of:

https://github.com/dorkmeas/laravel-assignment-year3-semester2

## Baseline

The changes were developed against the repository state corresponding to the supplied
`laravel-assignment-year3-semester2-main.zip` (Laravel 13 skeleton + bilingual CONTRIBUTING).

Before applying:

```bash
git clone https://github.com/dorkmeas/laravel-assignment-year3-semester2.git
cd laravel-assignment-year3-semester2
git log --oneline -5
# Confirm you are on the expected baseline (initial Laravel + docs commits).
```

If your local main has diverged significantly, stop and reconcile before applying patches.

## Recommended branch workflow

```bash
git checkout -b develop
git checkout -b feature/backend-foundation
# apply Member 1 changes, commit
git checkout develop && git merge feature/backend-foundation

git checkout -b feature/shared-ui
# apply Member 4 changes, commit
git checkout develop && git merge feature/shared-ui

git checkout -b feature/student-module
# apply Member 2, commit
git checkout develop && git merge feature/student-module

git checkout -b feature/staff-module
# apply Member 3, commit
git checkout develop && git merge feature/staff-module

git checkout -b feature/superadmin-reporting
# apply Member 5, commit
git checkout develop && git merge feature/superadmin-reporting

git checkout main
git merge develop
```

## Applying the complete tree (fast path)

If you prefer a single integration instead of five feature branches:

1. Extract `CampusDesk_Final_Complete_Project.zip` over a clean clone (keep your `.git`).
2. Review `git status`.
3. Commit in logical groups using the commit plan in `COMMIT_PLAN.md`.

## Scripts

- `COMMIT_PLAN.md` — ordered commit messages and file groups
- `FILE_OWNERSHIP.md` — which member owns which paths
