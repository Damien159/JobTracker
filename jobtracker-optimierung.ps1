<#
.SYNOPSIS
    Dokumentiert und prüft die Optimierung von JobTracker (Dezember 2026) und führt
    die wenigen noch offenen lokalen Schritte sicher aus.

.DESCRIPTION
    Teil A  - BEREITS AUSGEFÜHRT (Abschnitte 1 bis 16)
              Jede Änderung ist schon als Git-Commit im Repository. Das Skript führt sie
              NICHT erneut aus. Es prüft nur, dass
                - der Commit existiert und Teil des aktuellen Branches ist,
                - Betreff und geänderte Dateien dem dokumentierten Stand entsprechen,
                - ein kennzeichnender Inhalt in der aktuellen Datei noch vorhanden ist.

    Teil B  - NOCH AUSZUFÜHREN (Abschnitte 17 bis 19)
              Lokale Schritte, die nicht in Git gehören:
                17. .env: APP_LOCALE=en -> de und APP_NAME=Laravel -> JobTracker
                    (nur mit -Apply, mit Sicherungskopie, nur bei exakt erwartetem Inhalt)
                18. Konfigurations-Cache leeren (nur mit -Apply)
                19. Produktions-Build der Assets (nur mit -Build)
              Optional: Tests, Pint und PHPStan (mit -RunChecks).

    Ohne Schalter ändert das Skript nichts. Es prüft und zeigt an, was zu tun wäre.
    Bei einem unerwarteten Zustand bricht es mit einer Meldung ab.

.PARAMETER Apply
    Führt die Schritte 17 und 18 aus (.env anpassen, config:clear).

.PARAMETER Build
    Führt "npm run build" aus (Schritt 19).

.PARAMETER RunChecks
    Führt Pest, Pint (nur Prüfung) und PHPStan aus und bricht bei einem Fehler ab.

.EXAMPLE
    powershell -ExecutionPolicy Bypass -File .\jobtracker-optimierung.ps1
    Nur prüfen, nichts ändern.

.EXAMPLE
    powershell -ExecutionPolicy Bypass -File .\jobtracker-optimierung.ps1 -Apply -RunChecks
    .env anpassen, Cache leeren, danach alle Prüfungen ausführen.
#>
[CmdletBinding()]
param(
    [switch]$Apply,
    [switch]$Build,
    [switch]$RunChecks
)

Set-StrictMode -Version Latest
$ErrorActionPreference = 'Stop'

# ---------------------------------------------------------------------------
# Hilfsfunktionen
# ---------------------------------------------------------------------------

function Write-Section([string]$Number, [string]$Title) {
    Write-Host ''
    Write-Host ('=' * 78) -ForegroundColor DarkGray
    Write-Host (" {0}. {1}" -f $Number, $Title) -ForegroundColor Cyan
    Write-Host ('=' * 78) -ForegroundColor DarkGray
}

function Write-Ok([string]$Text)   { Write-Host "  [OK]    $Text" -ForegroundColor Green }
function Write-Info([string]$Text) { Write-Host "  [INFO]  $Text" -ForegroundColor Gray }
function Write-Todo([string]$Text) { Write-Host "  [OFFEN] $Text" -ForegroundColor Yellow }

function Stop-Script([string]$Text) {
    Write-Host ''
    Write-Host "  [ABBRUCH] $Text" -ForegroundColor Red
    Write-Host '  Es wurden keine weiteren Schritte ausgeführt.' -ForegroundColor Red
    exit 1
}

function Invoke-Git {
    # Ruft git auf und liefert die Ausgabezeilen; bricht bei einem Fehlercode ab.
    param([Parameter(ValueFromRemainingArguments = $true)][string[]]$GitArgs)
    $output = & git -c core.quotepath=false @GitArgs
    if ($LASTEXITCODE -ne 0) { Stop-Script "git $($GitArgs -join ' ') ist fehlgeschlagen." }
    return @($output)
}

function Test-FileContains([string]$Path, [string]$Text) {
    if (-not (Test-Path -LiteralPath $Path)) { return $false }
    $content = [System.IO.File]::ReadAllText((Resolve-Path -LiteralPath $Path).Path, [System.Text.Encoding]::UTF8)
    return $content.Contains($Text)
}

function Assert-Commit {
    param(
        [string]$Hash,
        [string]$Subject,
        [string[]]$Files,
        [object[]]$Markers   # Liste von @{ Path = ...; Text = ...; Absent = $true/$false }
    )

    & git cat-file -e "$Hash^{commit}"
    if ($LASTEXITCODE -ne 0) { Stop-Script "Commit $Hash fehlt im Repository." }

    & git merge-base --is-ancestor $Hash HEAD
    if ($LASTEXITCODE -ne 0) { Stop-Script "Commit $Hash ist nicht Teil des aktuellen Branches." }

    $actualSubject = (Invoke-Git log -1 --format=%s $Hash) -join ''
    if ($actualSubject -ne $Subject) {
        Stop-Script "Commit $Hash hat den Betreff '$actualSubject', erwartet war '$Subject'."
    }

    $actualFiles = @(Invoke-Git diff-tree --no-commit-id --name-only -r $Hash | Sort-Object)
    $expected = @($Files | Sort-Object)
    $diff = Compare-Object -ReferenceObject $expected -DifferenceObject $actualFiles
    if ($diff) {
        $detail = ($diff | ForEach-Object { "$($_.SideIndicator) $($_.InputObject)" }) -join '; '
        Stop-Script "Commit $Hash enthält andere Dateien als dokumentiert: $detail"
    }

    foreach ($m in $Markers) {
        $found = Test-FileContains $m.Path $m.Text
        $absent = $m.ContainsKey('Absent') -and $m.Absent
        if ($absent -and $found) { Stop-Script "In $($m.Path) steht wieder '$($m.Text)'. Der Stand von $Hash wurde verändert." }
        if (-not $absent -and -not $found) { Stop-Script "In $($m.Path) fehlt '$($m.Text)'. Der Stand von $Hash wurde verändert." }
    }

    Write-Ok "Commit $Hash vorhanden: $Subject"
    Write-Ok "$($Files.Count) Datei(en) wie dokumentiert, Inhalte geprüft"
    Write-Info 'Bereits ausgeführt, wird nicht erneut angewendet.'
}

# ---------------------------------------------------------------------------
# 0. Voraussetzungen
# ---------------------------------------------------------------------------

Write-Section '0' 'Voraussetzungen prüfen'

$root = $PSScriptRoot
if (-not $root) { $root = (Get-Location).Path }
Set-Location -LiteralPath $root

foreach ($required in 'artisan', 'composer.json', 'package.json', 'vite.config.js') {
    if (-not (Test-Path -LiteralPath (Join-Path $root $required))) {
        Stop-Script "Datei '$required' fehlt. Das Skript muss im Hauptverzeichnis von JobTracker liegen."
    }
}
Write-Ok "Projektverzeichnis: $root"

if (-not (Get-Command git -ErrorAction SilentlyContinue)) { Stop-Script 'git wurde nicht gefunden.' }
$inside = (Invoke-Git rev-parse --is-inside-work-tree) -join ''
if ($inside -ne 'true') { Stop-Script 'Das Verzeichnis ist kein Git-Repository.' }
Write-Ok "Git-Branch: $((Invoke-Git rev-parse --abbrev-ref HEAD) -join '')"

# Der letzte Commit vor der Optimierung muss erhalten sein.
& git merge-base --is-ancestor 8790c8a HEAD
if ($LASTEXITCODE -ne 0) { Stop-Script 'Der Ausgangs-Commit 8790c8a ist nicht mehr Teil des Branches.' }
Write-Ok 'Ausgangs-Commit 8790c8a ist erhalten (alle früheren Commits bleiben unverändert).'

$needsPhp = $Apply -or $RunChecks
if ($needsPhp -and -not (Get-Command php -ErrorAction SilentlyContinue)) { Stop-Script 'php wurde nicht gefunden (bei Herd: Herd starten).' }
if ($Build -and -not (Get-Command npm -ErrorAction SilentlyContinue)) { Stop-Script 'npm wurde nicht gefunden.' }

$tracked = @(Invoke-Git status --porcelain --untracked-files=no)
if ($tracked.Count -gt 0) {
    Write-Info 'Es gibt nicht committete Änderungen an versionierten Dateien. Das Skript fasst sie nicht an:'
    $tracked | ForEach-Object { Write-Info "  $_" }
}

# ===========================================================================
# TEIL A - BEREITS AUSGEFÜHRT (nur Prüfung)
# ===========================================================================

Write-Host ''
Write-Host 'TEIL A - BEREITS AUSGEFÜHRTE ÄNDERUNGEN (werden nur geprüft)' -ForegroundColor Magenta

Write-Section '1' 'Oberfläche auf Deutsch'
Write-Info 'Alle Texte des Starterkits übersetzt (lang/de.json), deutsche Validierungs-,'
Write-Info 'Passwort- und Paginierungsmeldungen mit lesbaren Feldnamen, App-Name JobTracker.'
Assert-Commit -Hash '29085db' -Subject 'Translate the interface into German' -Files @(
    '.env.example', 'config/app.php', 'lang/de.json', 'lang/de/auth.php', 'lang/de/pagination.php',
    'lang/de/passwords.php', 'lang/de/validation.php', 'phpunit.xml', 'tests/Feature/Settings/SecurityTest.php'
) -Markers @(
    @{ Path = 'phpunit.xml'; Text = 'name="APP_LOCALE" value="de"' },
    @{ Path = '.env.example'; Text = 'APP_LOCALE=de' }
)

Write-Section '2' 'Gemeinsame Formularlogik und benannte feste Werte'
Write-Info 'Enums für Status, Quelle, Bewerbungsart, Dokumenttyp; ein Trait ApplicationForm statt'
Write-Info 'doppelter Logik in Create/Edit; fremde Firmen lassen sich nicht mehr auswählen.'
Assert-Commit -Hash 'bcf4f70' -Subject 'Share the application form logic and name the fixed values' -Files @(
    'app/Enums/ApplicationSource.php', 'app/Enums/ApplicationStatus.php', 'app/Enums/ApplicationType.php',
    'app/Enums/Concerns/HasOptions.php', 'app/Enums/DocumentType.php',
    'app/Livewire/Applications/Concerns/ApplicationForm.php', 'app/Livewire/Applications/Create.php',
    'app/Livewire/Applications/DocumentUpload.php', 'app/Livewire/Applications/Edit.php',
    'app/Livewire/Applications/Import.php', 'app/Livewire/Applications/Index.php',
    'resources/views/livewire/applications/create.blade.php', 'resources/views/livewire/applications/edit.blade.php',
    'tests/Feature/ApplicationFormTest.php', 'tests/Unit/EnumOptionsTest.php'
) -Markers @(
    @{ Path = 'app/Enums/ApplicationStatus.php'; Text = 'enum ApplicationStatus' },
    @{ Path = 'app/Livewire/Applications/Concerns/ApplicationForm.php'; Text = 'function selectCompany' }
)

Write-Section '3' 'Rückmeldungen nach Aktionen, Kontakte mit der Liste laden'
Write-Info 'Toasts nach Speichern, Statuswechsel, Upload, Löschen; N+1-Abfrage der Kontakte behoben.'
Assert-Commit -Hash '62c67ba' -Subject 'Confirm actions and load contacts with the list' -Files @(
    'app/Livewire/Applications/Create.php', 'app/Livewire/Applications/DocumentUpload.php',
    'app/Livewire/Applications/Edit.php', 'app/Livewire/Applications/Index.php',
    'app/Livewire/Applications/Show.php', 'app/Livewire/Dashboard.php', 'tests/Feature/FeedbackTest.php'
) -Markers @(
    @{ Path = 'app/Livewire/Applications/Index.php'; Text = "->with(['company', 'contact', 'statusHistories'])" },
    @{ Path = 'app/Livewire/Applications/Show.php'; Text = "session()->flash('toast'" }
)

Write-Section '4' 'Designsystem und App-Rahmen'
Write-Info 'Farbrollen, Statustöne, Schibsted Grotesk, Sprunglink, main-Landmark, Seitentitel,'
Write-Info 'Meta-Beschreibung, Seitenrahmen-Komponente; Platzhalter-Navigation entfernt.'
Assert-Commit -Hash '11c3925' -Subject 'Introduce the design system and the app shell' -Files @(
    'app/Livewire/Applications/Import.php', 'app/Livewire/Applications/Index.php',
    'app/Livewire/Applications/Show.php', 'app/Livewire/Dashboard.php', 'lang/de.json',
    'resources/css/app.css', 'resources/views/components/app-logo.blade.php',
    'resources/views/components/page.blade.php', 'resources/views/layouts/app.blade.php',
    'resources/views/layouts/app/sidebar.blade.php', 'resources/views/partials/head.blade.php',
    'tests/Feature/LayoutTest.php', 'vite.config.js'
) -Markers @(
    @{ Path = 'resources/css/app.css'; Text = '--color-accent: #d6004f' },
    @{ Path = 'resources/views/layouts/app.blade.php'; Text = '<main id="main"' }
)

Write-Section '5' 'Dashboard rund um die Bewerbungs-Pipeline'
Write-Info 'Pipeline-Balken, Nachfassen-Liste, Monatsbalken ohne Chart.js-CDN, letzte Änderungen.'
Assert-Commit -Hash 'e3a7642' -Subject 'Redesign the dashboard around the application pipeline' -Files @(
    'app/Livewire/Dashboard.php', 'resources/views/components/company-mark.blade.php',
    'resources/views/components/status-pill.blade.php', 'resources/views/livewire/dashboard.blade.php',
    'resources/views/partials/head.blade.php', 'tests/Feature/DashboardStatsTest.php'
) -Markers @(
    @{ Path = 'resources/views/partials/head.blade.php'; Text = 'cdn.jsdelivr.net'; Absent = $true },
    @{ Path = 'resources/views/components/status-pill.blade.php'; Text = 'data-status' }
)

Write-Section '6' 'Bewerbungsformular mit beschrifteten Flux-Feldern'
Assert-Commit -Hash '6862d38' -Subject 'Rebuild the application form with labelled Flux fields' -Files @(
    'app/Livewire/Applications/Concerns/ApplicationForm.php',
    'resources/views/livewire/applications/create.blade.php',
    'resources/views/livewire/applications/edit.blade.php',
    'resources/views/livewire/applications/partials/form.blade.php'
) -Markers @(
    @{ Path = 'resources/views/livewire/applications/partials/form.blade.php'; Text = 'novalidate' }
)

Write-Section '7' 'Bewerbungsliste für jede Bildschirmgröße'
Write-Info 'Filter in der URL, Tabelle ab Tablet, Kartenliste auf dem Smartphone, beschriftete Status-Auswahl.'
Assert-Commit -Hash '7577f8b' -Subject 'Make the application list work on every screen size' -Files @(
    'app/Livewire/Applications/Index.php', 'resources/views/livewire/applications/index.blade.php',
    'resources/views/livewire/applications/partials/status-select.blade.php',
    'tests/Feature/CsvExportTest.php', 'tests/Feature/ListFiltersTest.php'
) -Markers @(
    @{ Path = 'app/Livewire/Applications/Index.php'; Text = '#[Url' }
)

Write-Section '8' 'Detailseite und Unterlagen-Tab'
Assert-Commit -Hash 'a099b96' -Subject 'Redesign the detail page and the documents tab' -Files @(
    'app/Livewire/Applications/Index.php', 'app/Livewire/Applications/Show.php', 'app/Models/Application.php',
    'resources/views/livewire/applications/document-upload.blade.php',
    'resources/views/livewire/applications/show.blade.php', 'tests/Feature/ShowPageTest.php'
) -Markers @(
    @{ Path = 'app/Models/Application.php'; Text = 'function recordStatus' },
    @{ Path = 'resources/views/livewire/applications/show.blade.php'; Text = 'role="tablist"' }
)

Write-Section '9' 'Ordner-Import'
Assert-Commit -Hash '5069955' -Subject 'Redesign the folder import' -Files @(
    'resources/views/livewire/applications/import.blade.php'
) -Markers @(
    @{ Path = 'resources/views/livewire/applications/import.blade.php'; Text = 'novalidate' }
)

Write-Section '10' 'Übersichten für Unternehmen, Kontakte und Unterlagen'
Assert-Commit -Hash '99b46e7' -Subject 'Add overview pages for companies, contacts and documents' -Files @(
    'app/Livewire/Companies/Index.php', 'app/Livewire/Contacts/Index.php', 'app/Livewire/Documents/Index.php',
    'resources/views/components/search-field.blade.php', 'resources/views/layouts/app/sidebar.blade.php',
    'resources/views/livewire/applications/index.blade.php', 'resources/views/livewire/companies/index.blade.php',
    'resources/views/livewire/contacts/index.blade.php', 'resources/views/livewire/documents/index.blade.php',
    'routes/web.php', 'tests/Feature/OverviewPagesTest.php'
) -Markers @(
    @{ Path = 'routes/web.php'; Text = 'companies.index' },
    @{ Path = 'routes/web.php'; Text = 'documents.index' }
)

Write-Section '11' 'Anmeldeseiten'
Write-Info 'Markenfläche statt Stockfoto (338 KB weniger), funktionsloser Google-Button entfernt,'
Write-Info 'main-Landmark, Statusmeldungen mit role="status", 2FA-Umschalter als echte Buttons.'
Assert-Commit -Hash '219f6b4' -Subject 'Redesign the sign-in pages' -Files @(
    'resources/views/components/auth-header.blade.php', 'resources/views/components/auth-session-status.blade.php',
    'resources/views/components/passkey-verify.blade.php', 'resources/views/layouts/auth/split.blade.php',
    'resources/views/pages/auth/forgot-password.blade.php', 'resources/views/pages/auth/login.blade.php',
    'resources/views/pages/auth/register.blade.php', 'resources/views/pages/auth/two-factor-challenge.blade.php',
    'resources/views/pages/auth/verify-email.blade.php', 'tests/Feature/AuthPagesTest.php'
) -Markers @(
    @{ Path = 'resources/views/pages/auth/login.blade.php'; Text = 'Mit Google anmelden'; Absent = $true },
    @{ Path = 'resources/views/layouts/auth/split.blade.php'; Text = '<main id="main"' }
)

Write-Section '12' 'Einstellungsseiten im Designsystem'
Assert-Commit -Hash '2fb7adb' -Subject 'Align the settings pages with the design system' -Files @(
    'resources/css/app.css', 'resources/views/pages/settings/layout.blade.php',
    'resources/views/pages/settings/⚡delete-user-form.blade.php',
    'resources/views/pages/settings/⚡profile.blade.php',
    'resources/views/pages/settings/⚡security.blade.php',
    'resources/views/partials/settings-heading.blade.php'
) -Markers @(
    @{ Path = 'resources/css/app.css'; Text = '--color-red-500: #c62828' }
)

Write-Section '13' 'Letzte Kontrast- und Zielgrößen-Befunde'
Assert-Commit -Hash 'd99a4b4' -Subject 'Fix the remaining contrast and touch-target findings' -Files @(
    'resources/css/app.css', 'resources/views/components/app-logo.blade.php',
    'resources/views/livewire/documents/index.blade.php'
) -Markers @(
    @{ Path = 'resources/css/app.css'; Text = '--color-zinc-500: #6b6b6e' },
    @{ Path = 'resources/views/components/app-logo.blade.php'; Text = 'text-xl font-bold' }
)

Write-Section '14' 'Schrift als eine WOFF2-Datei'
Write-Info 'Bunny lieferte jede Schriftstärke doppelt (WOFF2 und WOFF, ca. 170 KB); jetzt 47 KB.'
Assert-Commit -Hash '7e58cfb' -Subject 'Serve the brand font as a single WOFF2 file' -Files @(
    'vite.config.js'
) -Markers @(
    @{ Path = 'vite.config.js'; Text = "google('Schibsted Grotesk'" }
)

Write-Section '15' 'README'
Assert-Commit -Hash '67baf9a' -Subject 'Rewrite the README for the current app' -Files @(
    'README.md'
) -Markers @(
    @{ Path = 'README.md'; Text = 'APP_LOCALE=de' },
    @{ Path = 'README.md'; Text = 'Chart.js'; Absent = $true }
)

Write-Section '16' 'Deutsche Fehlerseiten'
Write-Info 'Eigene Seiten für 401, 403, 404, 419, 429, 500 und 503 statt der englischen Standardseiten;'
Write-Info 'ohne Vite, Livewire und Datenbank, damit sie auch bei Ausfällen funktionieren.'
Assert-Commit -Hash '1f8d88c' -Subject "Add German error pages in the product's look" -Files @(
    'resources/views/components/error-page.blade.php',
    'resources/views/errors/401.blade.php', 'resources/views/errors/403.blade.php',
    'resources/views/errors/404.blade.php', 'resources/views/errors/419.blade.php',
    'resources/views/errors/429.blade.php', 'resources/views/errors/500.blade.php',
    'resources/views/errors/503.blade.php', 'tests/Feature/ErrorPagesTest.php'
) -Markers @(
    @{ Path = 'resources/views/errors/419.blade.php'; Text = 'Sitzung abgelaufen' },
    @{ Path = 'resources/views/components/error-page.blade.php'; Text = '<html lang="de">' }
)

# ===========================================================================
# TEIL B - NOCH AUSZUFÜHREN
# ===========================================================================

Write-Host ''
Write-Host 'TEIL B - NOCH AUSZUFÜHRENDE LOKALE SCHRITTE' -ForegroundColor Magenta

Write-Section '17' 'Lokale .env auf Deutsch und JobTracker umstellen'
$envPath = Join-Path $root '.env'
$envChanged = $false
if (-not (Test-Path -LiteralPath $envPath)) {
    Write-Info 'Keine .env vorhanden (wird von "composer setup" aus .env.example mit APP_LOCALE=de angelegt).'
} else {
    $ignored = & git check-ignore .env
    if ($LASTEXITCODE -ne 0 -or -not $ignored) { Stop-Script '.env ist nicht in .gitignore. Bitte zuerst prüfen.' }

    $raw = [System.IO.File]::ReadAllText($envPath)
    $plan = @()

    foreach ($rule in @(
            @{ Key = 'APP_LOCALE'; From = 'en'; To = 'de' },
            @{ Key = 'APP_NAME'; From = 'Laravel'; To = 'JobTracker' })) {
        $lines = [regex]::Matches($raw, "(?m)^$($rule.Key)=(.*?)\r?$")
        if ($lines.Count -gt 1) { Stop-Script "$($rule.Key) steht mehrfach in der .env." }
        if ($lines.Count -eq 0) {
            Write-Info "$($rule.Key) fehlt in der .env, Standardwert aus config/app.php gilt ($($rule.To))."
            continue
        }
        $value = $lines[0].Groups[1].Value
        if ($value -eq $rule.To) {
            Write-Ok "$($rule.Key)=$value (bereits erledigt)"
        } elseif ($value -eq $rule.From) {
            Write-Todo "$($rule.Key)=$value -> $($rule.To)"
            $plan += $rule
        } else {
            Write-Info "$($rule.Key)=$value ist ein eigener Wert und bleibt unverändert."
        }
    }

    if ($plan.Count -gt 0 -and -not $Apply) {
        Write-Info 'Nicht geändert. Mit -Apply ausführen, um die .env anzupassen (mit Sicherungskopie).'
    } elseif ($plan.Count -gt 0) {
        $backup = Join-Path $root (".env.backup-{0}" -f (Get-Date -Format 'yyyyMMdd-HHmmss'))
        if (Test-Path -LiteralPath $backup) { Stop-Script "Sicherung $backup existiert bereits." }
        Copy-Item -LiteralPath $envPath -Destination $backup
        Write-Ok "Sicherung angelegt: $(Split-Path $backup -Leaf)"

        $new = $raw
        foreach ($rule in $plan) {
            $new = [regex]::Replace($new, "(?m)^$($rule.Key)=$([regex]::Escape($rule.From))(\r?)$", "$($rule.Key)=$($rule.To)`$1")
        }
        [System.IO.File]::WriteAllText($envPath, $new, (New-Object System.Text.UTF8Encoding($false)))

        $check = [System.IO.File]::ReadAllText($envPath)
        foreach ($rule in $plan) {
            if (-not [regex]::IsMatch($check, "(?m)^$($rule.Key)=$([regex]::Escape($rule.To))\r?$")) {
                Copy-Item -LiteralPath $backup -Destination $envPath -Force
                Stop-Script "$($rule.Key) konnte nicht gesetzt werden. Die .env wurde aus der Sicherung wiederhergestellt."
            }
            Write-Ok "$($rule.Key)=$($rule.To) gesetzt"
        }
        $envChanged = $true
    }
}

Write-Section '18' 'Konfigurations-Cache leeren'
if (-not $Apply) {
    Write-Info 'Übersprungen (nur mit -Apply). Nötig, damit eine geänderte .env sofort gilt.'
} else {
    & php artisan config:clear
    if ($LASTEXITCODE -ne 0) { Stop-Script 'php artisan config:clear ist fehlgeschlagen.' }
    Write-Ok ('Konfigurations-Cache geleert' + $(if ($envChanged) { ', neue .env-Werte gelten' } else { '' }))
}

Write-Section '19' 'Produktions-Build der Assets'
if (-not $Build) {
    Write-Info 'Übersprungen (nur mit -Build). Mit laufendem "composer run dev" ist kein Build nötig.'
} else {
    if (Test-Path -LiteralPath (Join-Path $root 'public/hot')) {
        Write-Info 'public/hot existiert: der Vite-Dev-Server liefert die Assets, solange er läuft.'
    }
    & npm run build
    if ($LASTEXITCODE -ne 0) { Stop-Script 'npm run build ist fehlgeschlagen.' }
    Write-Ok 'Assets nach public/build gebaut (von Git ignoriert)'
}

if ($RunChecks) {
    Write-Section '20' 'Tests und statische Prüfungen'
    & php artisan test --compact
    if ($LASTEXITCODE -ne 0) { Stop-Script 'Pest-Tests sind fehlgeschlagen.' }
    Write-Ok 'Pest-Tests bestanden'
    & php vendor/bin/pint --test
    if ($LASTEXITCODE -ne 0) { Stop-Script 'Pint meldet Abweichungen vom Code-Stil.' }
    Write-Ok 'Pint: Code-Stil in Ordnung'
    & php vendor/bin/phpstan analyse --no-progress --memory-limit=1G
    if ($LASTEXITCODE -ne 0) { Stop-Script 'PHPStan meldet Fehler.' }
    Write-Ok 'PHPStan: keine Fehler'
}

# ---------------------------------------------------------------------------
# Abschluss
# ---------------------------------------------------------------------------

Write-Section 'Ende' 'Git-Status und letzte Commits'
& git status --short
Write-Host ''
& git log --oneline -20
Write-Host ''
Write-Ok 'Fertig.'
