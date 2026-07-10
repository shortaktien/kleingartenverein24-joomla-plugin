#!/usr/bin/env sh

set -eu

ROOT=$(CDPATH= cd -- "$(dirname -- "$0")" && pwd)
BUILD="$ROOT/build/package"
DIST="$ROOT/dist"

rm -rf "$BUILD"
mkdir -p "$BUILD" "$DIST"
rm -f "$DIST/pkg_kgv24-1.0.0.zip"

build_extension() {
    source_dir=$1
    archive_name=$2

    (
        cd "$ROOT/src/$source_dir"
        zip -q -r "$BUILD/$archive_name.zip" . -x '*.DS_Store'
    )
}

build_extension lib_kgv24 lib_kgv24
build_extension com_kgv24 com_kgv24
build_extension mod_kgv24 mod_kgv24
build_extension plg_content_kgv24 plg_content_kgv24

cp "$ROOT/pkg_kgv24.xml" "$BUILD/pkg_kgv24.xml"

(
    cd "$BUILD"
    zip -q -r "$DIST/pkg_kgv24-1.0.0.zip" . -x '*.DS_Store'
)

printf '%s\n' "$DIST/pkg_kgv24-1.0.0.zip"
