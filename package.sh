#!/bin/bash
set -eu
cd "$(dirname "$0")"
mkdir -p dist
cp LICENSE README.md CHANGELOG.md plandalf/
trap 'rm plandalf/{LICENSE,README.md,CHANGELOG.md}' EXIT
zip -q -X -r dist/piwigo-plandalf-1.0.0.zip plandalf
