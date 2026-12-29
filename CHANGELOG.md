# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](http://keepachangelog.com/en/1.0.0/).

## [5.0.5] - 2026-12-29

### Fixed

- **Fehlt beim Speichern der Platz, bleibt das Dokument, wie es ist, und der
  Editor sagt, woran es liegt.** Bisher antwortete die App nur mit einem
  allgemeinen Fehler, und Collabora riet, die Berechtigungen zu prüfen. Jetzt
  nennt sie den Grund: Collabora sperrt das Dokument dann für weitere
  Änderungen und empfiehlt, es herunterzuladen. Mit dem Kern bis 11.1.4 wurde
  das vorhandene Dokument in diesem Fall außerdem abgeschnitten.

## [5.0.4] - 2026-12-27

### Fixed

- **Bricht die Verbindung beim Speichern ab, bleibt das Dokument, wie es war.**
  Bisher ersetzte die App den Inhalt durch das, was bis dahin angekommen war –
  übrig blieb ein abgeschnittenes, unbrauchbares Dokument. Jetzt nimmt sie den
  Inhalt erst vollständig entgegen und vergleicht ihn mit der angekündigten
  Länge. Bei „Speichern unter“ entsteht in diesem Fall keine Datei mehr.

## [5.0.3] - 2026-12-02

### Fixed

- Deutsche Übersetzungen vollständig: fehlende Texte ergänzt, Deutsch (Schweiz) und Deutsch (Österreich) vollständig.

## [5.0.2] - 2026-10-14

Übernahme von main (4.3.7).

### Fixed

- **Umzug von richdocuments 4.2.3 (letzte Fassung für den 10er-Kern):
  Föderations-Freigabeliste passt wieder** (main 4.3.7). Ein Eintrag in
  `richdocuments.federation_allowlist` passt exakt auf die Adresse ohne Schema
  (auch mit Port oder Pfad) **oder** als reiner Hostname auf jede Adresse
  dieses Hosts. Für den Hostvergleich muss der Host laut `parse_url()` und am
  Anfang der Adresse übereinstimmen; Benutzerangaben
  (`partner.example:8443@evil.example`), Fragmente und Abfragen öffnen keinen
  Umweg auf einen fremden Host. Wer es enger will, trägt `host:port` bzw.
  `host/pfad` ein.
- **Office-Übersicht:** Die Upload-Grenze wird erst nach der Prüfung der
  Serveradresse ermittelt (main 4.3.6). Die Meldung ohne eingerichteten Server
  fragt den freien Speicher nicht mehr ab; der Test dazu hängt nicht mehr davon
  ab, dass ein früherer Test das Dateisystem aufbaut, und das Anlegen des
  Testnutzers ist abgesichert. Die Meldung erscheint im Redesign weiterhin
  innerhalb der Oberfläche.
- **Übersetzung de_DE:** Der Hinweis zum fehlenden Collabora-Server steht wie
  die übrigen de_DE-Texte in der Sie-Form (main 4.3.6).
- Tests: Standardwert `''` für `wopi_url` und `test_wopi_url` abgesichert
  (main 4.3.6).

## [5.0.1] - 2026-09-23

### Fixed

- Aus main übernommen (9b468a1a): fix(security): Foederation nur noch mit erlaubten Gegenstellen

## [5.0.0] - 2026-09-22

Redesign-Linie (owncloud.online Redesign 11.1). Nur im Zweig `redesign`.
Im Redesign-Kern mit echtem Collabora Online (CODE) Ende zu Ende geprüft
(tests/visual/pruefe-richdocuments.cjs, 28/28; gegen den Stand vom 17.09.
22/28).

### Fixed

- Editor blieb im Redesign leer: Der Redesign-Kern setzt `form-action 'self'`,
  die Editorseite übergibt das Zugriffstoken aber per Formular an den
  Collabora-Server. Die Adresse des Servers ist jetzt als Formularziel erlaubt
  (Benutzer, öffentlicher Link, föderierte Freigabe). Benötigt den
  Redesign-Kern (`addAllowedFormActionDomain`), daher min-version 11.1.
- PHP 8.4: `edit_groups` ohne Standardwert gab `explode()` null (Deprecation bei
  jedem Öffnen eines Dokuments).
- Office-Übersicht ohne Dokument: fehlende Vorlagenschlüssel ("Undefined array
  key") und leerer Größenhinweis beim Hochladen ("max. ").
- Editorfläche in der Redesign-Schale: Sie begann 45 px unter dem oberen
  Rand über der ganzen Breite, schnitt die 64 px hohe Kopfleiste samt Logo ab
  und lag über der Seitenleiste, deren Links unsichtbar per Tab erreichbar
  blieben. Jetzt unter der Kopfleiste und rechts der Seitenleiste; auf
  Telefonen endet sie über der Reiterleiste statt darunter.
- Office-Übersicht rollte nicht: ab etwa dem 15. Dokument waren Kacheln nicht
  erreichbar (der Inhaltsbereich der Schale schneidet ab). Die Kachelliste
  rollt jetzt selbst.
- "Speichern unter": Die Beschriftungen wurden per Position gesetzt; im
  Redesign ist das Schließen-Kreuz ebenfalls ein Knopf, "Speichern" landete
  auf dem Ablehnen-Knopf und verwarf die Kopie. Jetzt über die Knopfleiste.
- Collabora-Akzentfarbe kam aus dem Hintergrund der Kopfleiste (im Redesign
  Weiß). Jetzt aus dem Token `--oco-teal-ink`, sonst wie bisher.
- Öffnen von der Startseite (`openfile`): window.open ohne Nutzeraktion wird
  vom Browser blockiert; dann öffnet der Editor im selben Tab. `back=dashboard`
  wird durchgereicht, Schließen führt zur Startseite zurück.
- Schließen des Editors blendete per `$('footer,nav').show()` auch die mobile
  Reiterleiste auf dem Desktop ein; jetzt nur die Fußzeile.

### Changed

- Verwaltung: Verweise auf fremde Dokumentation entfernt; tote Upstream-CI
  (SonarCloud, Transifex) entfernt; CHANGELOG-Verweise als "Upstream #N".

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

- Upstream #562 - Fullscreen permissions weren't applied properly
- Upstream #560 - Allow async clipboard access
- Upstream #558 - Bump vite from 4.5.6 to 5.4.21
- Upstream #557 - Remove references to an external chat service
- Upstream #556 - Bump axios from 1.8.2 to 1.12.0

## [4.2.1] - 2025-03-11

### Fixed

- Upstream #552 - Collabora WOPI src can only be http/https


## [4.2.0] - 2024-01-24

### Fixed

- Upstream #535 - Update route to documents.php/index


## [4.1.0] - 2023-12-01

### Added

- Upstream #505 - Zotero integration + refactor and bug fixes of admin/personal panel

### Fixed

- Upstream #522 - Bugfix: broken version revision
- Upstream #520 - fix: drop usage of ${}


## [4.0.0] - 2023-09-22

### Added

- Upstream #498 - Federated shares support v1
- Upstream #497 - Handle federated share mount to display error and further refactor
- Upstream #486 - E5515 feature/wopi locks
- Upstream #456 - Web: add Drawing filetype and add it to + menu

### Changed

- Upstream #508 - CollaboraOnline#6546 enable automatic color in default paragraph style
- Upstream #496 - Migrate to oC Web v7
- Upstream #494 - Refactor API and most critical parts of the code
- Upstream #493 - make sure to retrieve correct supershare based on current dir context
- Upstream #492 - Remove Symfony event dispatch from ignoreErrors
- Upstream #467 - Set appropriate icon for web
- Upstream #464 - Replace deprecated String.prototype.substr()
- Upstream #462 - Adjust 'if' conditionals that were reported by phpstan
- Upstream #454 - Change Richdocuments app name to Collabora Online
- Minimum core version 10.11, minimum php version 7.4

### Fixed

- Upstream #517 - Fix issue with null return
- Upstream #516 - Fix #515: Upload button overlaps with document icon
- Upstream #507 - Fix regressions introduced with refactors for new major release and add tests
- Upstream #457 - Typo fix (templates/documents.php)
- Upstream #455 - Ensure ODG Drawing compatibility across integration
- Upstream #451 - Disable secure view js and settings when not available
- Upstream #468 - Upload button overlaps with a document icon in the second row


## [3.0.0] - 2022-09-22

### Changed

- Upstream #470 - Adjust getMimeType for guzzle7 dependencies
- Upstream #456 - web: add Drawing filetype and add it to + menu
- This version requires server version 10.11.0 or above

### Fixed

- Upstream #467 - Set appropriate icon for web
- Upstream #455 - ensure ODG Drawing compatibility across integration
- Upstream #451 - disable secure view js and settings when not available


## [2.7.0] - 2022-01-19

### Changed

- added Diagram document type to + button - Upstream #436
- Compatibility with the separate web client - Upstream #423
- Update .drone.star and drop PHP 7.2 - Upstream #424
- Library and translation updates

### Fixed

- Make upload work again - Upstream #437

## [2.6.0] - 2021-05-31

### Fixed

- Only verify path if filename is given, additional log error - Upstream #418
- Don't log warning message on PUT in favour of debug - Upstream #407
- Prevent documents with tabs in filenames / or any other invalid chars from being created - Upstream enterprise#4628

### Changed

- Introduced "Open documents in Secure View with watermark by default" setting - Upstream #400 - Upstream #402
- Enable comments on PDFs - Upstream #404
- Use app icon for Open in Collabora action - Upstream #406


- Library updates


## [2.5.0] - 2021-04-28

### Changed

- In OC10.7 we changed the logic for encryption events -  Upstream #392
- Improved auditing capabilities for access via Collabora - Upstream #371
- Changes to allow opening documents explicitly with Collabora - Upstream #370
- Let wopi client decide the actions when token about to expire
- Translation updates
- Library updates

### Fixed
- Fix Public Links shared from Local Storage - Upstream #385
- Make Secure View licensing compatible with new license manager - Upstream #356
- Fix wrong default name


## [2.4.1] - 2020-10-19

### Changed
- Add warning for secure view regarding license
- Translation updates

### Fixed
- Hotfix for checking license for a specific feature in richdocuments


## [2.4.0] - 2020-07-30



