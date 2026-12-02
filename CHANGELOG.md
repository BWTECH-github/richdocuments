# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](http://keepachangelog.com/en/1.0.0/).


## [4.3.8] - 2026-12-02

### Fixed

- Deutsche Übersetzungen vollständig: fehlende Texte ergänzt, Deutsch (Schweiz) und Deutsch (Österreich) vollständig.

## [4.3.7] - 2026-09-26

### Fixed

- **Umzug aus ownCloud 10: Föderations-Freigabeliste passt wieder wie in
  4.2.3.** richdocuments 4.2.3, die letzte Fassung für ownCloud 10, verglich
  `richdocuments.federation_allowlist` nur mit dem Hostnamen der Gegenstelle.
  Seit 4.3 wird die ganze Adresse ohne Schema verglichen; ein übernommener
  Eintrag `partner.example` passte deshalb nicht mehr, sobald die Gegenstelle
  unter einem Pfad (`https://partner.example/owncloud`) oder einem Port
  (`https://partner.example:8443`) lief. Föderiertes Bearbeiten, das vor dem
  Umzug ging, wurde danach abgelehnt, nur mit einer info-Meldung im Log.

  Ein Eintrag passt jetzt exakt auf die Adresse ohne Schema (Schreibweise ab
  4.3, auch mit Port oder Pfad) **oder** als reiner Hostname auf jede Adresse
  dieses Hosts. Für den Hostvergleich muss der Host laut `parse_url()` und am
  Anfang der Adresse übereinstimmen; Benutzerangaben
  (`partner.example:8443@evil.example`), Fragmente und Abfragen öffnen so
  keinen Umweg auf einen fremden Host. Ein reiner Hosteintrag erlaubt damit –
  wie in 4.2.3 – jeden Port und Pfad dieses Hosts; wer das enger will, trägt
  `host:port` bzw. `host/pfad` ein.

## [4.3.6] - 2026-09-24

Rückportierung der Fehlerbehebungen aus der Redesign-Linie (5.0.x), soweit
sie ohne den Redesign-Kern laufen. Die Nummer 4.3.6 beseitigt zugleich die
Doppelvergabe von 4.3.5 (redesign 07.09. mit anderem Inhalt als main 22.09.).

### Fixed

- **HTTP 500 ohne eingerichteten Collabora-Server:** `wopi_url` und
  `test_wopi_url` hatten keinen Standardwert; `DiscoveryService::getWopiUrl()`
  (Rückgabetyp `string`) warf beim Öffnen der Office-App einen TypeError.
  Jetzt Standard `''`, und ohne Adresse erscheint „Es ist kein Server
  eingerichtet“ mit dem Hinweis auf die App-Einstellungen statt
  „Ungültige URL“ mit leerer Adresse (Übersetzungen de, de_DE, de_CH).
- **PHP 8.4:** `edit_groups` ohne Standardwert gab `explode()` null –
  Deprecation bei jedem Öffnen eines Dokuments.
- **Office-Übersicht ohne Dokument:** fehlende Vorlagenschlüssel
  („Undefined array key“) und leerer Größenhinweis beim Hochladen („max. “).
  Die Upload-Grenze wird erst nach der Prüfung der Serveradresse ermittelt:
  Die Fehlerseite fragt den freien Speicher nicht mehr ab, und der Test dazu
  hängt nicht mehr davon ab, dass ein früherer Test das Dateisystem aufbaut.
- **Barrierefreiheit:** Schließen-Symbol und Revisionseinträge im
  Versionsverlauf sind per Tastatur erreichbar und reagieren auf Enter und
  Leertaste (`role="button"`, `tabindex="0"`).
- **Übersetzung:** Der Menüeintrag heißt auf Deutsch wieder „Office“ statt
  „Büro“.

### Changed

- Verwaltung: Die Info-Verweise auf github.com/owncloud und
  doc.owncloud.com sind entfernt (der Zotero-Verweis war wegen `ref=` statt
  `href=` ohnehin tot).

### Nicht übernommen

- CSP-Freigabe `form-action` für den Editor und min-version 11.1 – nur im
  Redesign-Kern nötig und möglich.
- Fehlermeldung innerhalb der Oberfläche (`templates/error-inline.php`) –
  setzt `#app-content-view` aus dem Redesign-Kern voraus.
- Redesign-UI (Editor in der Schale, rollende Übersicht, „Speichern unter“).

## [4.3.5] - 2026-09-22

### Fixed

- **Sicherheit:** `FederationService::isServerAllowed()` war nie
  ausprogrammiert - im Rumpf stand `// TODO: implement check for trusted
  server, for a moment all trusted` und ein `return true`.

  Das ist keine Formsache: `getWopiForToken()` schickt den
  WOPI-Zugriffstoken per POST an
  `<remote>/ocs/v2.php/apps/richdocuments/api/v1/federation`, und
  `getRemoteWopiSrc()` ruft dieselbe Adresse per GET ab. Ohne Pruefung ging
  der Token an jeden Server, den eine Anfrage benannte: der eigene Server
  holte auf Zuruf eine fremde Adresse ab und gab dabei ein Zugriffsmerkmal
  preis.

  Die Pruefung ist jetzt die von owncloud/richdocuments uebernommene: der
  Domainname des Gegenuebers muss in `richdocuments.federation_allowlist`
  stehen.

### Changed

- **Zu beachten beim Aktualisieren:** Ist
  `richdocuments.federation_allowlist` leer oder nicht gesetzt, ist
  **keine** Foederation erlaubt. Das ist der sichere Standard und entspricht
  owncloud/richdocuments - wer Foederation nutzt, traegt die Gegenstellen
  vorher ein:

  ```bash
  occ config:system:set richdocuments.federation_allowlist 0 \
      --value cloud.partner.example
  ```

  Eintraege sind reine Domainnamen ohne Schema. Installationen unter einem
  Pfad (`cloud.example.com/owncloud`) werden nicht unterstuetzt; der
  Pfadanteil verhindert die Uebereinstimmung mit einem reinen Domaineintrag.

## [4.3.3] - 2026-08-13

### Changed

- README als Betriebsdokumentation neu geschrieben: Installation, Einstellungen,
  Kommandozeile und Fehlersuche; tote und fremde Verweise entfernt.

## [4.3.2] - 2026-08-13

### Changed

- Produktname, Beschreibung und uebersetzte Zeichenketten nennen owncloud.online;
  Verweise auf Fehlerbereich, Repository und Dokumentation zeigen auf das eigene
  Repository. Screenshots aus fremden Repositories entfernt.

## [4.2.2] - 2025-11-19

### Fixed

- [562](https://github.com/owncloud/richdocuments/pull/562) - Fullscreen permissions weren't applied properly
- [560](https://github.com/owncloud/richdocuments/pull/560) - Allow async clipboard access
- [558](https://github.com/owncloud/richdocuments/pull/558) - Bump vite from 4.5.6 to 5.4.21
- [557](https://github.com/owncloud/richdocuments/pull/557) - Remove references to talk.owncloud.com
- [556](https://github.com/owncloud/richdocuments/pull/556) - Bump axios from 1.8.2 to 1.12.0

## [4.2.1] - 2025-03-11

### Fixed

- [552](https://github.com/owncloud/richdocuments/pull/552) - Collabora WOPI src can only be http/https


## [4.2.0] - 2024-01-24

### Fixed

- [535](https://github.com/owncloud/richdocuments/pull/535) - Update route to documents.php/index


## [4.1.0] - 2023-12-01

### Added

- [#505](https://github.com/owncloud/richdocuments/pull/505) - Zotero integration + refactor and bug fixes of admin/personal panel

### Fixed

- [#522](https://github.com/owncloud/richdocuments/pull/522) - Bugfix: broken version revision
- [#520](https://github.com/owncloud/richdocuments/pull/520) - fix: drop usage of ${}


## [4.0.0] - 2023-09-22

### Added

- [#498](https://github.com/owncloud/richdocuments/pull/498) - Federated shares support v1
- [#497](https://github.com/owncloud/richdocuments/pull/497) - Handle federated share mount to display error and further refactor
- [#486](https://github.com/owncloud/richdocuments/pull/486) - E5515 feature/wopi locks
- [#456](https://github.com/owncloud/richdocuments/pull/456) - Web: add Drawing filetype and add it to + menu

### Changed

- [#508](https://github.com/owncloud/richdocuments/pull/508) - CollaboraOnline#6546 enable automatic color in default paragraph style
- [#496](https://github.com/owncloud/richdocuments/pull/496) - Migrate to oC Web v7
- [#494](https://github.com/owncloud/richdocuments/pull/494) - Refactor API and most critical parts of the code
- [#493](https://github.com/owncloud/richdocuments/pull/493) - make sure to retrieve correct supershare based on current dir context
- [#492](https://github.com/owncloud/richdocuments/pull/492) - Remove Symfony event dispatch from ignoreErrors
- [#467](https://github.com/owncloud/richdocuments/pull/467) - Set appropriate icon for web
- [#464](https://github.com/owncloud/richdocuments/pull/464) - Replace deprecated String.prototype.substr()
- [#462](https://github.com/owncloud/richdocuments/pull/462) - Adjust 'if' conditionals that were reported by phpstan
- [#454](https://github.com/owncloud/richdocuments/pull/454) - Change Richdocuments app name to Collabora Online
- Minimum core version 10.11, minimum php version 7.4

### Fixed

- [#517](https://github.com/owncloud/richdocuments/pull/517) - Fix issue with null return
- [#516](https://github.com/owncloud/richdocuments/pull/516) - Fix #515: Upload button overlaps with document icon
- [#507](https://github.com/owncloud/richdocuments/pull/507) - Fix regressions introduced with refactors for new major release and add tests
- [#457](https://github.com/owncloud/richdocuments/pull/457) - Typo fix (templates/documents.php)
- [#455](https://github.com/owncloud/richdocuments/pull/455) - Ensure ODG Drawing compatibility across integration
- [#451](https://github.com/owncloud/richdocuments/pull/451) - Disable secure view js and settings when not available
- [#468](https://github.com/owncloud/richdocuments/pull/468) - Upload button overlaps with a document icon in the second row


## [3.0.0] - 2022-09-22

### Changed

- [#470](https://github.com/owncloud/richdocuments/pull/470) - Adjust getMimeType for guzzle7 dependencies
- [#456](https://github.com/owncloud/richdocuments/pull/456) - web: add Drawing filetype and add it to + menu
- This version requires ownCloud 10.11.0 or above

### Fixed

- [#467](https://github.com/owncloud/richdocuments/pull/467) - Set appropriate icon for web
- [#455](https://github.com/owncloud/richdocuments/pull/455) - ensure ODG Drawing compatibility across integration
- [#451](https://github.com/owncloud/richdocuments/pull/451) - disable secure view js and settings when not available


## [2.7.0] - 2022-01-19

### Changed

- added Diagram document type to + button - [#436](https://github.com/owncloud/richdocuments/pull/436)
- ownCloud Web compatibility - [#423](https://github.com/owncloud/richdocuments/pull/423)
- Update .drone.star and drop PHP 7.2 - [#424](https://github.com/owncloud/richdocuments/pull/424)
- Library and translation updates

### Fixed

- Make upload work again - [#437](https://github.com/owncloud/richdocuments/pull/437)

## [2.6.0] - 2021-05-31

### Fixed

- Only verify path if filename is given, additional log error - [#418](https://github.com/owncloud/richdocuments/pull/418)
- Don't log warning message on PUT in favour of debug - [#407](https://github.com/owncloud/richdocuments/pull/407)
- Prevent documents with tabs in filenames / or any other invalid chars from being created - [enterprise#4628](https://github.com/owncloud/enterprise/issues/4628)

### Changed

- Introduced "Open documents in Secure View with watermark by default" setting - [#400](https://github.com/owncloud/richdocuments/pull/400) - [#402](https://github.com/owncloud/richdocuments/pull/402)
- Enable comments on PDFs - [#404](https://github.com/owncloud/richdocuments/pull/404)
- Use app icon for Open in Collabora action - [#406](https://github.com/owncloud/richdocuments/pull/406)


- Library updates


## [2.5.0] - 2021-04-28

### Changed

- In OC10.7 we changed the logic for encryption events -  [#392](https://github.com/owncloud/richdocuments/pull/392)
- Improved auditing capabilities for access via Collabora - [#371](https://github.com/owncloud/richdocuments/pull/371)
- Changes to allow opening documents explicitly with Collabora - [#370](https://github.com/owncloud/richdocuments/pull/370)
- Let wopi client decide the actions when token about to expire
- Translation updates
- Library updates

### Fixed
- Fix Public Links shared from Local Storage - [#385](https://github.com/owncloud/richdocuments/pull/385)
- Make Secure View licensing compatible with new license manager - [#356](https://github.com/owncloud/richdocuments/pull/356)
- Fix wrong default name


## [2.4.1] - 2020-10-19

### Changed
- Add warning for secure view regarding license
- Translation updates

### Fixed
- Hotfix for checking license for a specific feature in richdocuments


## [2.4.0] - 2020-07-30


[Unreleased]: https://github.com/owncloud/richdocuments/compare/v4.2.0...master
[4.2.0]: https://github.com/owncloud/richdocuments/compare/v4.1.0...v4.2.0
[4.1.0]: https://github.com/owncloud/richdocuments/compare/v4.0.0...v4.1.0
[4.0.0]: https://github.com/owncloud/richdocuments/compare/v3.0.1...v4.0.0
[3.0.1]: https://github.com/owncloud/richdocuments/compare/v3.0.0...v3.0.1
[3.0.0]: https://github.com/owncloud/richdocuments/compare/v2.7.0...v3.0.0
[2.7.0]: https://github.com/owncloud/richdocuments/compare/v2.6.0...v2.7.0
[2.6.0]: https://github.com/owncloud/richdocuments/compare/v2.5.0...v2.6.0
[2.5.0]: https://github.com/owncloud/richdocuments/compare/v2.4.1...v2.5.0
[2.4.1]: https://github.com/owncloud/richdocuments/compare/v2.4.0...v2.4.1
[2.4.0]: https://github.com/owncloud/richdocuments/compare/v2.2.0...v2.4.0

