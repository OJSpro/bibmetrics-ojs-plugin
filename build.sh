#!/bin/bash
# Builds the release file that a journal uploads in OJS (Website > Plugins > Upload a new plugin).
set -euo pipefail
cd "$(dirname "$0")"
v=$(sed -n 's:.*<release>\(.*\)</release>.*:\1:p' bibmetricslite/version.xml)
mkdir -p dist
COPYFILE_DISABLE=1 tar --exclude .DS_Store -czf "dist/bibmetricslite-$v.tar.gz" bibmetricslite
echo "dist/bibmetricslite-$v.tar.gz"
