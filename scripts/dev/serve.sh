#!/usr/bin/env bash
# Serve .local/wordpress with PHP's built-in server. Usage: bash scripts/dev/serve.sh [port]
set -euo pipefail
ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
PORT="${1:-8088}"
exec php -S "localhost:${PORT}" -t "${ROOT}/.local/wordpress" "${ROOT}/scripts/dev/router.php"
