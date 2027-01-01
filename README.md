# JobTracker

[![tests](https://github.com/Damien159/JobTracker/actions/workflows/tests.yml/badge.svg)](https://github.com/Damien159/JobTracker/actions/workflows/tests.yml)

Bewerbungen an einem Ort verwalten: Status verfolgen, Unterlagen ablegen, rechtzeitig nachfassen und ganze Bewerbungsordner per Drag-and-drop importieren.

![Übersicht mit Status-Verteilung, Nachfass-Liste und Bewerbungen pro Monat](docs/screenshots/dashboard.png)

*Alle Screenshots zeigen erfundene Demo-Daten.*

## Inhalt

[Über das Projekt](#über-das-projekt) · [Tech-Stack](#tech-stack) · [Funktionen](#funktionen) · [Ordner-Import](#ordner-import) · [Design](#design) · [Lokale Einrichtung](#lokale-einrichtung) · [Tests](#tests)

## Über das Projekt

JobTracker ist ein persönliches Lern- und Portfolio-Projekt, das den gesamten Bewerbungsprozess an einem Ort abbildet: von der ersten Bewerbung über Ansprechpartner, Status und Verlauf bis hin zu den Bewerbungsunterlagen (Lebenslauf, Anschreiben).

Entstanden ist es aus dem eigenen Bedarf: Wer viele Bewerbungen schreibt, verliert ohne System schnell den Überblick.

## Tech-Stack

- **Backend:** PHP 8.4, Laravel 13, Livewire 4
- **Frontend:** Blade, Tailwind CSS 4, Flux UI, Alpine.js
- **Datenbank:** MySQL (lokal) oder SQLite
- **Dokumente:** smalot/pdfparser für PDF, ZipArchive für Word
- **Qualität:** Pest, PHPStan (Larastan), Laravel Pint
- **Auth:** Laravel-Livewire-Starterkit (E-Mail/Passwort, Passkeys, Zwei-Faktor-Authentifizierung)

## Funktionen

**Datenmodell:**
- `companies` – Firmen (je Benutzer)
- `contacts` – Ansprechpartner (je Firma und Benutzer)
- `applications` – Bewerbungen (Position, Datum, Gehaltswunsch, Bewerbungsart, Quelle, u. a.)
- `application_status_histories` – Verlauf der Bewerbungsstatus (aktueller Status ergibt sich aus dem neuesten Eintrag)
- `application_documents` – Lebenslauf, Anschreiben und sonstige Unterlagen zu einer Bewerbung

Die festen Werte (Status, Quelle, Bewerbungsart, Dokumenttyp) sind als Enums in `app/Enums` beschrieben. In der Datenbank stehen sie weiterhin als Text.

**Seiten:**
- **Übersicht:** Pipeline aller Bewerbungen nach Status mit Interview-Rate, Nachfass-Liste, Bewerbungen pro Monat (letzte 6 Monate), neueste Bewerbungen und letzte Statusänderungen
- **Bewerbungen:** Liste mit Suche, Filter nach Status, Quelle und Zeitraum, Sortierung und CSV-Export. Die Filter stehen in der URL und lassen sich als Lesezeichen speichern. Ab Tablet-Breite als Tabelle, auf dem Smartphone als Kartenliste.
- **Detailseite:** Eckdaten, Ansprechperson, Notizen, Tags, Statusverlauf und Unterlagen in Tabs
- **Unternehmen, Kontakte, Unterlagen:** durchsuchbare Übersichten über alle Bewerbungen hinweg
- **Ordner importieren:** siehe [Ordner-Import](#ordner-import)
- **Einstellungen:** Profil, Passwort, Zwei-Faktor-Authentifizierung, Passkeys und Darstellung (hell, dunkel, System)

![Bewerbungsliste mit Suche, Filtern und Status](docs/screenshots/bewerbungen.png)

**Bedienung:**
- Bewerbungen anlegen und bearbeiten im Dialog, mit Vorschlägen für bestehende Firmen und Kontakte
- Status direkt in der Liste oder auf der Detailseite ändern
- Jede Aktion wird mit einer kurzen Meldung bestätigt (gespeichert, Status geändert, gelöscht, hochgeladen)
- Löschen nur nach Bestätigung, die die betroffene Bewerbung nennt
- Nachfass-Erinnerungen am Dashboard und auf Wunsch per E-Mail
- Oberfläche auf Deutsch (`APP_LOCALE=de`), auch die Fehlerseiten (404, 419 „Sitzung abgelaufen“, 500 und weitere)

## Ordner-Import

Unter „Ordner importieren“ lässt sich ein Bewerbungsordner in den Browser ziehen.

![Ablagefläche für den Bewerbungsordner](docs/screenshots/import.png)

- **Ordnername:** liefert Firma, Bewerbungsdatum und Status, zum Beispiel `Acme GmbH 01.09.2026 Absage`.
- **Motivationsschreiben:** liefert Jobtitel (Zeile „Bewerbung als …“), Ansprechperson, E-Mail und Telefon.
- **Lebenslauf:** dient als Vergleich, damit eigene Kontaktdaten nicht als Ansprechpartner übernommen werden.

Die Dateiart wird am Dateinamen erkannt (`Lebenslauf`, `CV`, `Motivation`, `Anschreiben`). Vor dem Speichern lassen sich alle Werte prüfen und korrigieren. Ein Ordner, der schon importiert wurde, wird erkannt und nicht doppelt angelegt.

## CSV-Export

Der Export in der Übersicht übernimmt Suche, Filter und Sortierung der Liste. Die Datei nutzt Semikolon als Trennzeichen und öffnet sich direkt in Excel. Status, Quelle und Bewerbungsart stehen als lesbare Bezeichnungen in der Datei.

## Datenschutz und Sicherheit

- Unterlagen werden auf dem privaten Laravel-Disk gespeichert, nicht im öffentlichen Verzeichnis.
- Bewerbungen und Downloads sind an den angemeldeten Benutzer gebunden.
- Die Texterkennung läuft lokal, es werden keine Dokumente an externe Dienste geschickt.
- Beim Löschen einer Bewerbung werden auch ihre Dateien entfernt.
- Firmen und Kontakte gehören einem Benutzer und sind für andere nicht sichtbar.
- Im CSV-Export werden Formeln entschärft, damit Excel sie nicht ausführt.
- Die Schrift wird beim Build heruntergeladen und von der App selbst ausgeliefert. Der Browser lädt nichts von fremden Servern.

## Design

Die Markenfarben haben feste Rollen:

| Farbe | Rolle |
| --- | --- |
| `#333333` Graphit | dunkle Fläche, Text im hellen Modus |
| `#474747` Schiefer | Linien und Flächen im dunklen Modus |
| `#FD105E` Magenta | Marke, Fokusrahmen, Diagramme |
| `#D6004F` | Buttons: weißer Text darauf erreicht 5,3:1 (auf `#FD105E` nur 3,9:1) |
| `#C2004A` / `#FF7AA3` | Links und Akzenttext im hellen / dunklen Modus |

Jeder Status hat einen eigenen Ton: Beworben Schiefergrau-Blau, Interview Bernstein, Zusage Magenta, Absage Grau. Die Töne kommen aus CSS-Variablen (`[data-status]` in `resources/css/app.css`) und gelten in Liste, Dashboard und Detailseite gleich.

Schrift ist Schibsted Grotesk. Zahlen in Kennzahlen und Tabellen nutzen gleich breite Ziffern. Alle Farben erreichen in beiden Modi mindestens WCAG AA, die Seiten haben einen Sprunglink zum Inhalt und eine sichtbare Tastaturmarkierung, und Animationen entfallen bei „Bewegung reduzieren“.

## Projektstruktur

| Ordner | Inhalt |
| --- | --- |
| `app/Livewire` | Seiten und Formulare |
| `app/Enums` | Status, Quelle, Bewerbungsart und Dokumenttyp |
| `app/Services` | Ordnername, Textauslese und Motivationsschreiben |
| `app/Models` | Eloquent-Modelle |
| `app/Console/Commands` | Erinnerungen und Demo-Konto |
| `resources/views/components` | wiederverwendbare Bausteine (Seitenrahmen, Status-Badge, Suchfeld) |
| `lang/de` | deutsche Texte und Validierungsmeldungen |
| `tests/Feature`, `tests/Unit` | Pest-Tests |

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

Für eine deutsche Oberfläche in der `.env`:

```ini
APP_NAME=JobTracker
APP_LOCALE=de
```

Nach einem Update einer bestehenden Installation zuerst die Datenbank sichern, dann:

```bash
php artisan migrate
```

## Upload-Limits

Für den Ordner-Import reichen die Standardwerte von PHP nicht aus. In der `php.ini`:

```ini
upload_max_filesize = 12M
post_max_size = 64M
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

## Tests

```bash
composer test
```

Führt Code-Stil (Pint), statische Analyse (PHPStan) und die Pest-Tests aus.

## Fehlerbehebung

- **Upload schlägt fehl:** Upload-Limits in der `php.ini` prüfen und PHP neu starten.
- **Neue Styles fehlen:** `npm run build` ausführen.
- **Oberfläche auf Englisch:** `APP_LOCALE=de` in der `.env` setzen, danach `php artisan config:clear`.
- **Keine E-Mails:** Mit `MAIL_MAILER=log` landen sie nur in `storage/logs/laravel.log`.

## Bekannte Einschränkungen

- Alte `.doc`-Dateien und gescannte PDFs werden angehängt, aber nicht gelesen.
- Pro Datei sind höchstens 10 MB erlaubt.
- Pro Import wird ein Ordner verarbeitet.
- E-Mail-Erinnerungen brauchen einen laufenden Scheduler und eine bestätigte E-Mail-Adresse.

## Geplant

- [ ] Kalender mit Interviewterminen
- [ ] Aufgaben und Kommunikationsverlauf pro Bewerbung
- [ ] Import mehrerer Ordner auf einmal
- [ ] Automatische E-Mail-Statuserkennung
- [ ] Gamification (Streak-System)
