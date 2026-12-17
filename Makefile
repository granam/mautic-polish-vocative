BUNDLE = GranamPolishVocativeBundle
CORE_VERSION = 1.0.1
CORE_DIR ?= var/core-$(CORE_VERSION)

include $(CORE_DIR)/tools/plugin.mk

var/core-$(CORE_VERSION)/tools/plugin.mk:
	git clone --quiet --depth 1 --branch $(CORE_VERSION) https://github.com/granam/mautic-vocative-core.git var/core-$(CORE_VERSION)

# Without the other languages of the library. Its license and the notice of its data have to stay with the copy.
LIBRARY_SOURCE = $(CELL_DIR)/vendor/mscode-pl/vocative
library::
	$(BUNDLE_LIBRARY) $(LIBRARY_SOURCE)/src/php 'MSCode\Vocative' Library '$(BUNDLE_NAMESPACE)\Library' \
		Language.php BaseLanguage.php Words.php Languages/Polish.php Languages/PolishData.php
	cp $(LIBRARY_SOURCE)/LICENSE $(LIBRARY_SOURCE)/data/pl/NOTICE.md Library/
