#!/usr/bin/env bash

set -euo pipefail

HOST="${1:-127.0.0.1}"
PORT="${2:-8000}"

echo "Starting PHP server at http://${HOST}:${PORT}"
php -S "${HOST}:${PORT}" -t .
