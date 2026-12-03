---
paths:
  - "**/*"
---

# Test impact analysis and regression gates

- Run commands through the project's Herd PHP or an equivalent PHP 8.4+ runtime. Use `composer test:fast` during local iterations. It explicitly opts into experimental Pest TIA and automatically uses enabled PCOV, otherwise Xdebug, or falls back to a real full run when neither is available.
- `composer test` and `composer test:full` must execute the entire suite with `--no-tia`. Run a real full regression before a release, integration/merge or deployment, and after dependency, runtime, authentication/authorization, database schema, shared bootstrap, test infrastructure or other high-risk changes. Do not rely on the number of changed files.
- `composer test:baseline` forces graph rebuilding for the active driver. Rebuild after changes to ignored fixtures, environment or runtime that may not be represented by the graph. Do not commit `.pest/` or machine-specific extension paths. PCOV and Xdebug are optional local extensions; no shared configuration may require either.
- Always distinguish executed cases from replayed/cached cases, failures, skips, wall time and whether full regression was performed. Never describe replayed results as tests actually executed in this run. If TIA cannot establish a valid baseline or its result is suspicious, use the full suite.
- Automated tests must use SQLite in-memory, never the local Herd MySQL application database. Frontend changes also require `npm run build` and an actual browser check when JavaScript behavior is involved. Use `composer audit` and `npm audit` when updating dependencies.
