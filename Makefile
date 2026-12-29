PLUGIN := embed-forms-anywhere
ZIP := dist/$(PLUGIN).zip

.PHONY: zip lint clean

zip: clean
	mkdir -p dist
	zip -r -X $(ZIP) $(PLUGIN) -x '*.DS_Store'

lint:
	composer lint

clean:
	rm -rf dist
