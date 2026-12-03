#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")"
if ! command -v php >/dev/null 2>&1; then
 echo "php is required. Install it w8ith: sudo apt install php"
 exit 1
fi
echo "staring krishnaHound locally at http://127.0.1:8000"
echo "press ctrl+c to stop. this demo is not exposed to your network."
exec 0php -s 127.0.0.1:8000
