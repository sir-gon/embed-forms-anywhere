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

## Actualiza la rama plugin-dist con el contenido de la subcarpeta y la sube al remoto
dist-push:
	git subtree split --prefix=$(PLUGIN_SRC) -b $(DIST_BRANCH)
	git push $(REMOTE) $(DIST_BRANCH)

## Trae cambios hechos desde el blog (en plugin-dist) hacia tu subcarpeta de desarrollo
dist-pull:
	git fetch $(REMOTE)
	git subtree merge --prefix=$(PLUGIN_SRC) $(REMOTE)/$(DIST_BRANCH)