#!/usr/bin/env bash
set -euo pipefail

# Enables repo-local git hooks stored in tools/githooks/
# Usage:
#   ./tools/setup-hooks.sh
#   ./tools/setup-hooks.sh --disable

REPO_ROOT="$(git rev-parse --show-toplevel 2>/dev/null || true)"
if [[ -z "${REPO_ROOT}" ]]; then
  echo "Not inside a git repo."
  exit 1
fi

# Resolve hooks directory from this script's location
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
HOOKS_DIR="${SCRIPT_DIR}/githooks"

# Make path relative to repo root for core.hooksPath
HOOKS_REL="${HOOKS_DIR#"${REPO_ROOT}/"}"

if [[ "${1:-}" == "--disable" ]]; then
  git config --unset core.hooksPath || true
  echo "Disabled custom hooks (unset core.hooksPath)."
  exit 0
fi

git config core.hooksPath "${HOOKS_REL}"
echo "Enabled custom hooks: core.hooksPath=${HOOKS_REL}"
