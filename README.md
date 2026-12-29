# Embed Forms Anywhere

_Also available in [Spanish](README.es.md)._

A WordPress plugin to display your site's forms on external websites.

Supported providers:

| Provider | Requirement |
|---|---|
| Contact Form 7 | 6.2.4 or later |
| Jetpack Forms | Saved forms (not forms written inline in a page) |

Tested locally with WordPress 7.2, Contact Form 7 6.2.7, and Jetpack 16.5.3 (offline mode): submission from another origin and blocking of unauthorized domains.

## Usage

1. Activate the forms plugin and this plugin.
2. In **Settings > Embed Forms**, enter the allowed domains and enable the form.
3. Save and copy the code into the other page.

## Adding a provider

Implement `EMFA_Provider` (`embed-forms-anywhere/includes/providers/`) and register it with the `emfa_providers` filter.
The form must be stored as a WordPress post and be renderable by its ID.

## Distribution

The complete plugin lives in `embed-forms-anywhere/`: everything inside it is distributed.

- Local: `make zip` generates `dist/embed-forms-anywhere.zip`.
- GitHub Actions / GitLab: download the artifacts from the `package` job.

## Development

In a local installation, link `embed-forms-anywhere/` into `wp-content/plugins/`.

```bash
npx @wordpress/env start
composer install
composer lint
```

## WordPress integration (`git subtree`)

This repository keeps development tools, linting, and pipelines at the root, while the WordPress-ready code lives in `embed-forms-anywhere/`. Because WordPress requires the plugin at the top level of `wp-content/plugins/`, integration with the site is done through a distributable branch (`plugin-dist`) generated with `git subtree split`.

### Remotes and distribution branch
- **Default remote for the workflow:** `github` (`git@github.com:sir-gon/embed-forms-anywhere.git`). The repository may also have `gitlab` configured.
- **`plugin-dist` branch:** contains only the history/files of `embed-forms-anywhere/` at the root (no `--squash`, to preserve bidirectional traceability).

### Commands (`Makefile`)
```makefile
PLUGIN_SRC := embed-forms-anywhere
DIST_BRANCH := plugin-dist
REMOTE ?= github

.PHONY: dist-push dist-pull

dist-push:
	git subtree split --prefix=$(PLUGIN_SRC) -b$(DIST_BRANCH)
	git push $(REMOTE)$(DIST_BRANCH)

dist-pull:
	git fetch $(REMOTE)
	git subtree merge --prefix=$(PLUGIN_SRC) $(REMOTE)/$(DIST_BRANCH)
```
