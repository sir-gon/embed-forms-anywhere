PLUGIN := embed-forms-anywhere
ZIP := dist/$(PLUGIN).zip

PLUGIN_SRC := embed-forms-anywhere
DIST_BRANCH := plugin-dist
REMOTE ?= github

.PHONY: zip lint clean dist-push dist-pull

zip: clean
	mkdir -p dist
	zip -r -X $(ZIP) $(PLUGIN) -x '*.DS_Store'

lint:
	composer lint

clean:
	rm -rf dist

## Updates the plugin-dist branch with the contents of the subfolder and pushes it to the remote
dist-push:
	git subtree split --prefix=$(PLUGIN_SRC) -b $(DIST_BRANCH)
	git push $(REMOTE) $(DIST_BRANCH)

## Pulls changes made in the site (on plugin-dist) back into the development subfolder
dist-pull:
	git fetch $(REMOTE)
	git subtree merge --prefix=$(PLUGIN_SRC) $(REMOTE)/$(DIST_BRANCH)