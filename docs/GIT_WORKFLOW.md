# Git workflow (five-member simulation)

## Branches

- `main` — stable release
- `develop` — integration
- `feature/backend-foundation` — Member 1
- `feature/shared-ui` — Member 4
- `feature/student-module` — Member 2
- `feature/staff-module` — Member 3
- `feature/superadmin-reporting` — Member 5

## Merge order

1. Member 1 → develop  
2. Member 4 → develop  
3. Member 2 → develop  
4. Member 3 → develop  
5. Member 5 → develop  
6. develop → main after QA  

## Conventional commits

Examples: `feat(auth): implement login`, `feat(student): ticket submission`, `feat(reports): csv export`.

**Note:** This delivery packages source and documents the intended workflow. Live GitHub PR/merge operations were not performed in the packaging environment.
