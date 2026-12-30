# JobTracker

Laravel/Livewire Webanwendung zur zentralen Verwaltung, Organisation und statistischen Auswertung von Bewerbungen. Mit Dashboard, Statusverlauf, Dokumentenablage und Import ganzer Bewerbungsordner.


## Inhalt

[Über das Projekt](#über-das-projekt) · [Tech-Stack](#tech-stack) · [Ordner-Import](#ordner-import) · [Lokale Einrichtung](#lokale-einrichtung) · [Tests](#tests)

## Über das Projekt

JobTracker ist ein persönliches Lern und Portfolio Projekt, das den gesamten Bewerbungsprozess an einem Ort abbildet: von der ersten Bewerbung über Ansprechpartner und Status, Verlauf bis hin zu Bewerbungsunterlagen (Lebenslauf, Anschreiben).

Entstanden ist es aus dem eigenen Bedarf: Wer viele Bewerbungen schreibt, verliert ohne System schnell den Überblick.

Entstanden ist es aus dem eigenen Bedarf: Wer viele Bewerbungen schreibt, verliert ohne System schnell den Überblick.

## Tech-Stack

- **Backend:** PHP 8.4, Laravel 13, Livewire 4
- **Frontend:** Blade, Tailwind CSS, Flux UI, Chart.js
- **Datenbank:** MySQL (lokal) oder SQLite
- **Dokumente:** smalot/pdfparser für PDF, ZipArchive für Word
- **Qualität:** Pest, PHPStan (Larastan), Laravel Pint
- **Auth:** Laravel-Livewire-Starterkit (E-Mail/Passwort)

## Aktueller Stand

**Datenmodell (fertig):**
- `companies` – Firmen (je Benutzer)
- `contacts` – Ansprechpartner (je Firma und Benutzer)
- `applications` – Bewerbungen (Position, Datum, Gehaltswunsch, Bewerbungsart, Quelle, u. a.)
- `application_status_histories` – Verlauf der Bewerbungsstatus (aktueller Status ergibt sich aus dem neuesten Eintrag)
- `application_documents` – Lebenslauf, Anschreiben und sonstige Unterlagen zu einer Bewerbung

**Features:**
- [x] Login/Register (Standard des Starterkits)
- [x] Eigenes Design für Login/Register (Split-Layout, Markenfarben, eigenes Logo)
- [x] Bewerbungen anlegen (Modal auf der Übersichtsseite, mit Autocomplete/Find-or-Create für Firma und Kontakt)
- [x] Übersichtsliste der Bewerbungen
- [x] Status einer Bewerbung ändern (Inline-Dropdown in der Liste)
- [x] Detailansicht einer einzelnen Bewerbung (Status-Verlauf, Notizen, Ansprechpartner)
- [x] Bewerbung bearbeiten (Modal mit vorausgefüllten Werten)
- [x] Bewerbung löschen (mit Bestätigungsdialog)
- [x] Dashboard mit Kennzahlen (Gesamt, Interviews, Zusagen, Interview-Rate) und Charts (Status-Verteilung, Bewerbungen pro Monat via Chart.js)
- [x] Dokumenten-Upload (Lebenslauf/Anschreiben, PDF/Word, privat gespeichert mit Zugriffskontrolle)
- [x] Tags pro Bewerbung (kommagetrennt, als Badges angezeigt)
- [x] Import eines Bewerbungsordners per Drag-and-drop
- [x] Filter nach Quelle und Zeitraum
- [x] CSV-Export der gefilterten Liste
- [x] Nachfass-Erinnerungen am Dashboard und per E-Mail
- [x] Import eines Bewerbungsordners per Drag-and-drop
- [x] Filter nach Quelle und Zeitraum
- [x] CSV-Export der gefilterten Liste
- [x] Nachfass-Erinnerungen am Dashboard und per E-Mail

## Geplant


## Geplant

- [ ] Gamification (Streak-System)
- [ ] Automatische E-Mail-Statuserkennung
- [ ] Import mehrerer Ordner auf einmal
- [ ] Import mehrerer Ordner auf einmal

## Ordner-Import

Unter „Ordner importieren“ lässt sich ein Bewerbungsordner in den Browser ziehen.

- **Ordnername:** liefert Firma, Bewerbungsdatum und Status, zum Beispiel `Acme GmbH 01.09.2026 Absage`.
- **Motivationsschreiben:** liefert Jobtitel (Zeile „Bewerbung als …“), Ansprechperson, E-Mail und Telefon.
- **Lebenslauf:** dient als Vergleich, damit eigene Kontaktdaten nicht als Ansprechpartner übernommen werden.

Die Dateiart wird am Dateinamen erkannt (`Lebenslauf`, `CV`, `Motivation`, `Anschreiben`). Vor dem Speichern lassen sich alle Werte prüfen und korrigieren.

## CSV-Export

Der Export in der Übersicht übernimmt Suche, Filter und Sortierung der Liste. Die Datei nutzt Semikolon als Trennzeichen und öffnet sich direkt in Excel.

## Datenschutz und Sicherheit

- Unterlagen werden auf dem privaten Laravel-Disk gespeichert, nicht im öffentlichen Verzeichnis.
- Bewerbungen und Downloads sind an den angemeldeten Benutzer gebunden.
- Die Texterkennung läuft lokal, es werden keine Dokumente an externe Dienste geschickt.
- Beim Löschen einer Bewerbung werden auch ihre Dateien entfernt.
- Firmen und Kontakte gehören einem Benutzer und sind für andere nicht sichtbar.
- Im CSV-Export werden Formeln entschärft, damit Excel sie nicht ausführt.

## Ordner-Import

Unter „Ordner importieren“ lässt sich ein Bewerbungsordner in den Browser ziehen.

- **Ordnername:** liefert Firma, Bewerbungsdatum und Status, zum Beispiel `Acme GmbH 01.09.2026 Absage`.
- **Motivationsschreiben:** liefert Jobtitel (Zeile „Bewerbung als …“), Ansprechperson, E-Mail und Telefon.
- **Lebenslauf:** dient als Vergleich, damit eigene Kontaktdaten nicht als Ansprechpartner übernommen werden.

Die Dateiart wird am Dateinamen erkannt (`Lebenslauf`, `CV`, `Motivation`, `Anschreiben`). Vor dem Speichern lassen sich alle Werte prüfen und korrigieren.

## CSV-Export

Der Export in der Übersicht übernimmt Suche, Filter und Sortierung der Liste. Die Datei nutzt Semikolon als Trennzeichen und öffnet sich direkt in Excel.

## Datenschutz und Sicherheit

- Unterlagen werden auf dem privaten Laravel-Disk gespeichert, nicht im öffentlichen Verzeichnis.
- Bewerbungen und Downloads sind an den angemeldeten Benutzer gebunden.
- Die Texterkennung läuft lokal, es werden keine Dokumente an externe Dienste geschickt.
- Beim Löschen einer Bewerbung werden auch ihre Dateien entfernt.
- Firmen und Kontakte gehören einem Benutzer und sind für andere nicht sichtbar.
- Im CSV-Export werden Formeln entschärft, damit Excel sie nicht ausführt.

## Design

Eigenes Farbsystem statt Standard-Palette:
- `#333333` – primäre dunkle Fläche/Text
- `#474747` – sekundäre Fläche/Text
- `#FD105E` – Akzentfarbe (Buttons, Links, Fokus-Zustände)

## Projektstruktur

| Ordner | Inhalt |
| --- | --- |
| `app/Livewire` | Seiten und Formulare |
| `app/Services` | Ordnername, Textauslese und Motivationsschreiben |
| `app/Models` | Eloquent-Modelle |
| `app/Console/Commands` | Erinnerungen und Demo-Konto |
| `tests/Feature` | Pest-Tests |

## Voraussetzungen

- PHP 8.4 oder neuer mit den Erweiterungen `zip`, `mbstring` und dem passenden PDO-Treiber
- Composer 2
- Node.js 22
- MySQL oder SQLite

## Projektstruktur

| Ordner | Inhalt |
| --- | --- |
| `app/Livewire` | Seiten und Formulare |
| `app/Services` | Ordnername, Textauslese und Motivationsschreiben |
| `app/Models` | Eloquent-Modelle |
| `app/Console/Commands` | Erinnerungen und Demo-Konto |
| `tests/Feature` | Pest-Tests |

## Voraussetzungen

- PHP 8.4 oder neuer mit den Erweiterungen `zip`, `mbstring` und dem passenden PDO-Treiber
- Composer 2
- Node.js 22
- MySQL oder SQLite

## Lokale Einrichtung

```bash
composer setup
composer run dev
```

`composer setup` installiert alle Abhängigkeiten, legt die `.env` an, migriert die Datenbank und baut die Assets. Standard ist SQLite. Für MySQL vorher `.env` aus `.env.example` kopieren und die `DB_*`-Werte anpassen.


## Upload-Limits

Für den Ordner-Import reichen die Standardwerte von PHP nicht aus. In der `php.ini`:

```ini
upload_max_filesize = 12M
post_max_size = 64M
```

## Fehlerbehebung

- **Upload schlägt fehl:** Upload-Limits in der `php.ini` prüfen und PHP neu starten.
- **Neue Styles fehlen:** `npm run build` ausführen.
- **Keine E-Mails:** Mit `MAIL_MAILER=log` landen sie nur in `storage/logs/laravel.log`.

## Tests

```bash
composer test
```

Führt Code-Stil (Pint), statische Analyse (PHPStan) und die Pest-Tests aus.

## Bekannte Einschränkungen

- Alte `.doc`-Dateien und gescannte PDFs werden angehängt, aber nicht gelesen.
- Pro Datei sind höchstens 10 MB erlaubt.
- Die Dashboard-Charts aktualisieren sich erst nach einem Neuladen.
- Pro Import wird ein Ordner verarbeitet.
- E-Mail-Erinnerungen brauchen einen laufenden Scheduler und eine bestätigte E-Mail-Adresse.


## Upload-Limits

Für den Ordner-Import reichen die Standardwerte von PHP nicht aus. In der `php.ini`:

```ini
upload_max_filesize = 12M
post_max_size = 64M
```

## Fehlerbehebung

- **Upload schlägt fehl:** Upload-Limits in der `php.ini` prüfen und PHP neu starten.
- **Neue Styles fehlen:** `npm run build` ausführen.
- **Keine E-Mails:** Mit `MAIL_MAILER=log` landen sie nur in `storage/logs/laravel.log`.

## Tests

```bash
composer test
```

Führt Code-Stil (Pint), statische Analyse (PHPStan) und die Pest-Tests aus.

## Bekannte Einschränkungen

- Alte `.doc`-Dateien und gescannte PDFs werden angehängt, aber nicht gelesen.
- Pro Datei sind höchstens 10 MB erlaubt.
- Die Dashboard-Charts aktualisieren sich erst nach einem Neuladen.
- Pro Import wird ein Ordner verarbeitet.
- E-Mail-Erinnerungen brauchen einen laufenden Scheduler und eine bestätigte E-Mail-Adresse.


Nach einem Update einer bestehenden Installation zuerst die Datenbank sichern, dann:

```bash
php artisan migrate
```

## Erinnerungen

Bewerbungen ohne Rückmeldung erscheinen nach 5 Tagen am Dashboard (`REMINDER_AFTER_DAYS`). Wer E-Mail-Erinnerungen dort einschaltet, bekommt jede Bewerbung einmal per Mail.

Dafür in der `.env` einen Mailserver eintragen (`MAIL_*`) und den Scheduler starten:

```bash
php artisan schedule:work
```

Zum Testen: `php artisan applications:send-reminders`

## Demo-Daten

```bash
php artisan demo:create
```

Legt das Konto `demo@example.com` mit acht erfundenen Bewerbungen an und zeigt das Passwort an. Ein erneuter Aufruf setzt die Demo-Daten zurück.
