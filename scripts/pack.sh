#!/usr/bin/env bash
# spec: BRIEF §6.3 — архив исходников сайта для сборки на сервере (без зависимостей, сборки и референсов)
set -euo pipefail
cd "$(dirname "$0")/.."
out="${1:-/tmp/mercurius-docs.tgz}"
COPYFILE_DISABLE=1 tar -czf "$out" --exclude-from=.dockerignore --exclude=.dockerignore .
echo "$out $(du -h "$out" | cut -f1)"
