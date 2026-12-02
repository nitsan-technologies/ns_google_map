# Google Map

  [![GoogleMap](https://img.shields.io/badge/stable-v13.0.0-green?style=flat-square)](https://github.com/nitsan-technologies/ns_google_map/tree/13.0.0) [![TYPO3 13](https://img.shields.io/badge/TYPO3-13-orange.svg?style=flat-square)](https://get.typo3.org/version/13) [![License](https://img.shields.io/badge/license-GPL--3.0-orange?style=flat-square)](https://www.gnu.org/licenses/gpl-3.0.en.html) [![T3Planet](https://img.shields.io/badge/T3Planet-GoogleMap-50b99a?style=flat-square)](https://t3planet.com/typo3-google-map-extension)

- Live Backend Demo: https://demo.t3planet.com/live-typo3/t3t-extensions/typo3/?TYPO3_AUTOLOGIN_USER=editor-google-map
- Free version: https://extensions.typo3.org/extension/ns_google_map
- Premium version: https://t3planet.com/typo3-google-map-extension
- Documentation: https://docs.t3planet.com/en/latest/ExtNsGoogleMap/Index.html
- Changelog: https://t3planet.com/typo3-google-map-extension

## Upgrade and security note (14.0.3 / 14.0.4)

- Without selected addresses and without a storage folder, the Google Map plugin still shows **all** addresses of
  the site, including addresses stored in other folders. Existing installations keep this behaviour so maps do not
  go empty.
- When a storage folder is set on the plugin (or `persistence.storagePid` via TypoScript), only addresses from that
  folder are shown. Addresses selected in the plugin options are always shown.
- The Page module preview now warns when a plugin has neither addresses nor a storage folder. Select addresses or
  set a storage folder to remove the warning.

