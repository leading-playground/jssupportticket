#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")"
work=$(mktemp -d)
trap 'rm -rf "$work"' EXIT
export TZ=UTC
install -m 0644 files_desklab.xml script.php user.css "$work/"
touch -t 202601010000 "$work/"*
(cd "$work" && zip -q -0 -X desklab-1.1.0.zip files_desklab.xml script.php user.css)
mv "$work/desklab-1.1.0.zip" .
sha256sum desklab-1.1.0.zip
