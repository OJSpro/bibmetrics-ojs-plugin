#!/bin/bash
# Builds the release file that a journal uploads in OJS (Website > Plugins > Upload a new plugin).
set -euo pipefail
cd "$(dirname "$0")"
v=$(sed -n 's:.*<release>\(.*\)</release>.*:\1:p' bibmetricsfree/version.xml)
mkdir -p dist
COPYFILE_DISABLE=1 tar --exclude .DS_Store -czf "dist/bibmetricsfree-$v.tar.gz" bibmetricsfree
echo "dist/bibmetricsfree-$v.tar.gz"
