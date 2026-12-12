# Teste (`local_teste`)

A Moodle 5.3+ `local` plugin scaffolded with [`kartinov/moodleartisan`](https://github.com/Kartinov/moodleartisan).

- **Component:** `local_teste`
- **Path:** `public/local/teste`
- **Profile:** `layered`
- **Architecture Mode:** `hybrid`
- **API Transport:** `rest`
- **Generator Tier:** `tier1`
- **Requirements:** Moodle 5.3+ (`2026100500`), PHP 8.3+
- **License:** GNU GPL v3 or later

## Installation

1. Ensure the plugin directory is located at `public/local/teste`.
2. Run Moodle's CLI upgrade and purge caches:
   ```bash
   php admin/cli/upgrade.php --non-interactive
   php admin/cli/purge_caches.php
   ```

## Architecture & Developer Guide

See [`AGENTS.md`](./AGENTS.md) for Moodle security conventions, architectural boundaries, and verification commands.
