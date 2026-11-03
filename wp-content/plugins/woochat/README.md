# WooCHAT — Live Support

Developer documentation for the WooCHAT WordPress plugin.

## Overview

WooCHAT is a live chat support widget for WooCommerce stores. This repository contains the plugin source code.

## Documentation

- **Feature Specification**: See `specs/001-foundation-db-pipeline/spec.md`
- **Implementation Plan**: See `specs/001-foundation-db-pipeline/plan.md`
- **Data Model**: See `specs/001-foundation-db-pipeline/data-model.md`
- **Quick Start**: See `specs/001-foundation-db-pipeline/quickstart.md`

## Project Structure

```
woochat/
├── woochat.php              # Main plugin file
├── uninstall.php            # Clean uninstall hook
├── includes/                # Core PHP classes
├── api/                     # REST API controllers
├── admin/                   # Admin UI
├── public/                  # Frontend widget
├── ai/                      # AI integration (Phase 8)
├── integrations/            # Future channel integrations
├── languages/               # Translation files
└── tests/                   # Unit tests
```

## Development

See the [Quickstart Guide](../specs/001-foundation-db-pipeline/quickstart.md) for setup instructions.

## License

GPLv2 or later
