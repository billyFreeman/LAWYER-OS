# Branch Strategy

## Overview

This project uses a protected branch strategy to ensure stability and controlled development flow.

```
main (protected - production only)
  ↓
stabilization-sprint-v1 (development baseline - all feature branches merge here)
  ├── feature/api-v1 (REST API stabilization)
  ├── feature/ocr-pipeline (OCR processing enhancement)
  └── feature/flutter-client (Flutter mobile client)
```

## Branch Rules

### main
- **Status**: Protected, production-ready only
- **Rule**: Only `stabilization-sprint-v1` merges to main via PR and code review
- **Use**: Production deployments only
- **Who can push**: DevOps/release manager only

### stabilization-sprint-v1
- **Status**: Development baseline and integration point
- **Rule**: All feature branches are created FROM and merge back TO this branch
- **Use**: Integration, testing, and staging before production
- **Who can push**: Feature branch owners via approved PRs

### feature/* branches
- **Status**: Active development
- **Rule**: Created from `stabilization-sprint-v1`, work independently, merge back via PR
- **Use**: Isolated feature development without blocking other work
- **Who can push**: Feature team members

## Workflow

### Starting a new feature
```bash
git checkout stabilization-sprint-v1
git pull origin stabilization-sprint-v1
git checkout -b feature/your-feature-name
# ... make changes ...
git push -u origin feature/your-feature-name
```

### Merging a feature back
1. Create a Pull Request on GitHub from `feature/your-feature` to `stabilization-sprint-v1`
2. Code review required
3. All tests must pass
4. Merge via GitHub (not command line)
5. Delete the feature branch after merge

### Releasing to production
1. PR from `stabilization-sprint-v1` to `main`
2. Tag the release (e.g., `release-v1.0.0`)
3. Merge to main via approved PR
4. Deploy from main

## Rules for AI Agents

⛔ **DO NOT work directly on `main` branch**  
⛔ **DO NOT force push to any branch**  
⛔ **DO NOT merge your own changes without code review**  
✅ **DO create feature branches for new work**  
✅ **DO create PRs for all changes**  
✅ **DO request human code review before merging**

## Current Active Branches

- `feature/api-v1`: REST API stabilization
- `feature/ocr-pipeline`: OCR processing improvements
- `feature/flutter-client`: Flutter mobile client development

All feature branches pull from and merge back to `stabilization-sprint-v1`.
