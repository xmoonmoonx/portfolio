#!/usr/bin/env bash
#
# Requires:
#   - tree (used to generate folder snapshot)
# Install on macOS:
#   brew install tree
set -euo pipefail

PROJECT_ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
OUTPUT_FILE="$PROJECT_ROOT/docs/project-structure.txt"

echo "Project structure snapshot" > "$OUTPUT_FILE"
echo "Generated on: $(date)" >> "$OUTPUT_FILE"
echo "" >> "$OUTPUT_FILE"

(
  cd "$PROJECT_ROOT" || exit 1
  tree -I "vendor|node_modules|.git|var|cache|public/js/tinymce"
) >> "$OUTPUT_FILE"

echo "Saved to $OUTPUT_FILE"