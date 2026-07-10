# KGV24 Joomla-Erweiterung

KGV24 verbindet eine Joomla-Website mit der API von
[Kleingartenverein24](https://kleingartenverein24.de). Das installierbare
Paket zeigt freie Gärten, kommende Arbeitseinsätze und Versammlungen aus dem
KGV24-Tenant eines Vereins an.

## Funktionen

- zentrale API-Einstellungen in der Joomla-Administration
- tenant-gebundener API-Key als Bearer-Token
- Verbindungstest gegen den tenant-geschützten Endpunkt für freie Gärten
- Joomla-Modul für freie Gärten, Arbeitseinsätze oder Versammlungen
- Content-Tags für die Einbindung direkt in Beiträge
- responsive und zugängliche Kartendarstellung
- Anfrage-Button für freie Gärten mit konfigurierbarer Empfängeradresse
- konfigurierbarer Joomla-Cache, standardmäßig zehn Minuten
- deutsche und englische Sprachdateien

## Voraussetzungen

- Joomla 5 oder 6
- PHP 8.1 oder neuer
- aktiver Kleingartenverein24-Zugang mit API-Zugriff
- tenant-gebundener KGV24 API-Key

## Installation

1. `dist/pkg_kgv24-1.0.0.zip` in Joomla unter **System → Installieren → Erweiterungen** hochladen.
2. Unter **Komponenten → KGV24** die Einstellungen öffnen.
3. API-Key und bei Bedarf die E-Mail-Adresse für Gartenanfragen speichern.
4. Zur KGV24-Übersicht zurückkehren und **Verbindung testen** ausführen.
5. Das Plugin **Inhalt – KGV24** aktivieren, wenn Content-Tags verwendet werden sollen.

## Modul

Unter **Inhalt → Site-Module** ein Modul vom Typ **KGV24 Inhalte** anlegen.
Pro Modul kann ausgewählt werden:

- freie Gärten
- Arbeitseinsätze
- Versammlungen
- maximale Anzahl der Einträge

Das Modul kann mehrfach veröffentlicht und verschiedenen Template-Positionen
oder Menüpunkten zugeordnet werden.

Bei **freien Gärten** zeigt die Erweiterung einen Button „Anfrage senden“,
der das E-Mail-Programm des Besuchers öffnet. Die Empfängeradresse wird unter
**Komponenten → KGV24 → Einstellungen** gepflegt.

## Content-Tags

Nach Aktivierung des Content-Plugins stehen diese Tags in Joomla-Beiträgen zur
Verfügung:

```text
{kgv-garten}
{kgv-garten limit="6"}

{kgv-arbeitseinsaetze}
{kgv-arbeitseinsaetze limit="3"}

{kgv-versammlungen}
{kgv-versammlungen limit="2"}
```

## API

Version 1.0 verwendet aus Kompatibilitätsgründen dieselben Endpunkte wie das
WordPress-Plugin:

```text
/api/tenant/wordpress/vacant-plots
/api/tenant/wordpress/work-assignments
/api/tenant/wordpress/meetings
```

Sobald generische Integrationsendpunkte verfügbar sind, können die drei Pfade
zentral in `src/lib_kgv24/src/ApiClient.php` umgestellt werden.

Die Produktions-API-URL ist absichtlich fest auf
`https://kleingartenverein24.de` eingestellt, damit Vereinsseiten nicht durch
eine fehlerhafte URL-Konfiguration ausfallen. Für lokale Entwicklung oder
Staging kann ein Administrator auf Serverebene die Umgebungsvariable
`KGV24_API_BASE_URL` setzen; diese Option erscheint nicht in Joomla.

## Paketstruktur

```text
pkg_kgv24
├── lib_kgv24          gemeinsamer API-Client und HTML-Renderer
├── com_kgv24          Einstellungen und Verbindungstest
├── mod_kgv24          Frontend-Modul
└── plg_content_kgv24  Content-Tags
```

## Release bauen

```bash
chmod +x build.sh
./build.sh
```

Das installierbare Paket wird unter `dist/pkg_kgv24-1.0.0.zip` erzeugt.

## Sicherheit und Datenschutz

- API-Anfragen erfolgen ausschließlich serverseitig.
- Der API-Key wird nicht an Besucher oder Browser-JavaScript ausgegeben.
- Frontend-Ausgaben werden vor der HTML-Ausgabe escaped.
- Der API-Key wird in den Joomla-Komponentenparametern gespeichert.
- Das Plugin überträgt nur den API-Key und die für die jeweilige Darstellung
  benötigte Anfrage an `kleingartenverein24.de`.

## Lizenz

GNU General Public License, Version 2 oder später.
