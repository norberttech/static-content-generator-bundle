#!/usr/bin/env bash
set -euo pipefail

usage() {
    echo "Usage: benchmark/run.sh [--pages N] [--parallel N] [--runs N] [--dry-run]"
}

pages=400
parallel=8
runs=3
dry_run=0

while [ $# -gt 0 ]; do
    case "$1" in
        --pages) pages="$2"; shift 2 ;;
        --parallel) parallel="$2"; shift 2 ;;
        --runs) runs="$2"; shift 2 ;;
        --dry-run) dry_run=1; shift ;;
        -h|--help) usage; exit 0 ;;
        *) usage; exit 1 ;;
    esac
done

project="$(cd "$(dirname "$0")/project" && pwd)"
console="$project/bin/console"
cache_dir="$project/var/cache/prod"
build_dir="$project/var/build"

if [ "$dry_run" -eq 1 ]; then
    echo "delete  $cache_dir"
    echo "create  $cache_dir (cache:warmup --env=prod)"
    echo "delete  $build_dir (--clean, before each of $runs runs)"
    echo "create  $build_dir: $((pages + 1)) index.html files per run ($pages pages + index)"
    echo "total   $((pages + 1)) files written $runs times, $parallel processes in parallel"
    exit 0
fi

export BENCHMARK_PAGES="$pages"

echo "PHP $(php -r 'echo PHP_VERSION;'), pages=$pages, parallel=$parallel, runs=$runs"

rm -rf "$cache_dir"
"$console" cache:warmup --env=prod --quiet

for run in $(seq 1 "$runs"); do
    seconds="$("$console" static-content-generator:generate:routes --clean --parallel="$parallel" --env=prod --cli="$console" \
        | sed -n 's/^Generation time: \([0-9.]*\) seconds$/\1/p')"
    written="$(find "$build_dir" -name index.html | wc -l | tr -d ' ')"
    echo "run $run: ${seconds}s, $written files"
done
