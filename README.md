# BibMetrics Lite for OJS

Shows two figures on every article page: **views** and **downloads**, taken from the usage statistics that OJS already collects.

- Works on OJS 3.3, 3.4 and 3.5, with the same file.
- Nothing to set up: upload, enable, done. No change to your theme or to OJS files.
- No script, no cookie, no tracking, no request to another server. The figures are part of the page.
- Downloads are the article's own files (PDF, HTML, other), counted as OJS counts them. Supplementary files are not counted.
- The figures link to bibmetrics.com. If BibMetrics Pro is enabled on the journal, this plugin shows nothing, so readers never see two badges.

## Install

1. Download `bibmetricslite-<version>.tar.gz` from the [latest release](https://github.com/OJSpro/bibmetrics-ojs-plugin/releases/latest). Do not use the "Source code" files.
2. In OJS: Settings > Website > Plugins > Upload a new plugin. Choose the file.
3. Tick the box beside "BibMetrics Lite".

OJS adds new usage once a day, so today's readers show tomorrow.

Tested on OJS 3.3.0-25, 3.4.0-13 and 3.5.0-7 with the default theme, on MySQL 8.4 and PostgreSQL. It has no database queries of its own; it uses the statistics functions of OJS. Problems? Please open an issue.

## Other languages

Without a translation the plugin shows the English words. To add one, copy `locale/en/locale.po` to `locale/<language>/locale.po` and translate the texts.

## Licence

GNU General Public License v3, the licence of OJS. The BibMetrics name and logo are not covered by it.
