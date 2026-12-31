# Changelog

Changes to `semitexa/locale` that a consuming application can notice. Sections are
`## <version> — <date>` (newest first); `## Unreleased` collects changes until the
next release tag. This file is machine-read by `update:changelog` and the OS
"What's new" surface — keep entries short and operator-facing.

It begins after 2026.12.30.0435; what earlier releases changed is in their tags and pull requests.

## 2026.12.31.0130 — 2026-12-31

### Changed
- `ai:ask mechanisms --id=locale.translations` shows how a text is translated: the language files of a module, `trans()` and `trans_choice()` in a template, and the call from PHP.
