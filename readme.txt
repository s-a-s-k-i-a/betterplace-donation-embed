=== Betterplace Spendenformular für WordPress ===
Contributors:      saskialund
Tags:              betterplace, spende, spendenformular, donation, gemeinnützig, verein, nonprofit, gutenberg, shortcode
Requires at least: 6.0
Tested up to:      7.1
Requires PHP:      7.4
Stable tag:        0.1.6
License:           GPL-2.0-or-later
License URI:       https://www.gnu.org/licenses/gpl-2.0.html

Spendenformular von betterplace.org direkt in deiner WordPress-Seite einbinden — kostenlos, ohne Konsolen-Fehler, ohne endlos drehende Lade-Spinner.

== Description ==

**Für wen ist dieses Plugin?**

Du sammelst über [betterplace.org](https://www.betterplace.org/) Spenden für deinen Verein, deine Stiftung oder dein Projekt — und betreibst eine WordPress-Website? Dann hilft dir dieses Plugin, das betterplace-Spendenformular direkt auf einer Seite, in einem Beitrag oder in einem Popup auf deiner Website zu zeigen.

Besucherinnen und Besucher können das Formular direkt auf deiner Seite ausfüllen.

**Was das Plugin macht (und was es bewusst NICHT macht)**

Das Plugin bindet das Formular in einem Iframe ein. Beim Laden verbindet sich der Browser mit betterplace.org. Eingaben und Zahlung verarbeitet betterplace.

**Was du gegenüber dem offiziellen betterplace-Snippet gewinnst**

* Keine Konsolen-Fehler mehr ("Identifier '$' has already been declared"), die in manchen WordPress-Setups durch den betterplace-Loader entstehen
* Keine endlos drehenden Lade-Spinner, weil der Loader-JS aufgrund desselben Bugs vorzeitig abbricht
* Farben, Betrag, Intervall, Zahlungsart und Sprache im Block oder per Shortcode festlegen
* Automatische Anpassung der Breite auf Smartphones (mobile-tauglich out of the box)
* Auto-Updates direkt im WordPress-Backend, ohne dass du einen Lizenzschlüssel eintragen musst

**Funktionen**

* **Gutenberg-Block** „Betterplace-Spendenformular" mit Live-Vorschau im Editor
* **Shortcode** `[betterplace_donation project_id="…"]` für klassische Editoren, Sidebars, Popups und Page-Builder
* **Einstellungs-Seite** unter „Einstellungen → Spendenformular" für Standardwerte des Shortcodes
* Konfigurierbar: Projekt-ID, Akzentfarbe, Hintergrund, Standard-Betrag, Intervall (einmalig/monatlich/jährlich), vorausgewählte Zahlungsart, Sprache (Deutsch/Englisch), Iframe-Größe
* Funktioniert mit Spendenprojekten, Spendenaktionen und Organisations-Spenden
* Funktioniert mit gängigen Popup-Lösungen, auch in Kombination mit Divi Pixel
* Auto-Update ohne Lizenzschlüssel-Eingabe

**Voraussetzungen**

* WordPress 6.0 oder neuer
* PHP 7.4 oder neuer

(Beides ist bei aktuellen WordPress-Installationen Standard.)

**Wer steckt dahinter?**

[isla studio](https://isla-stud.io) — wir bauen WordPress-Websites und -Plugins, schwerpunktmäßig für deutsche Vereine und Nonprofits. Das Plugin entstand aus konkreter Arbeit für den Tierschutzverein Hannover.

== Installation ==

1. Plugin-ZIP von [isla-stud.io](https://isla-stud.io/downloads/betterplace-donation-formular-fuer-wordpress/) herunterladen
2. WordPress-Backend → Plugins → Installieren → Plugin hochladen → ZIP wählen → Jetzt installieren
3. Aktivieren
4. (Optional) Unter „Einstellungen → Spendenformular" deine Standard-Projekt-ID und Farben für den Shortcode eintragen. Im Block die ID direkt in der Seitenleiste setzen.
5. Über das Plus „Betterplace-Spendenformular“ einfügen, rechts den Empfängertyp wählen und die passende ID eintragen. Alternativ `[betterplace_donation project_id="99999056"]` mit eigener ID verwenden.
6. In der Vorschau Empfänger und Alternativlink prüfen.

== Frequently Asked Questions ==

= Brauche ich einen Lizenzschlüssel? =

Nein. Das Plugin ist kostenlos und kommt mit eingebauten Auto-Updates. Einfach installieren und nutzen.

= Wo finde ich meine Projekt-ID? =

In der URL deines betterplace-Projekts. Beispiel: bei `https://www.betterplace.org/de/projects/4667-tierheim-hannover` ist die Projekt-ID `4667`.

= Funktioniert das auch mit Spendenaktionen oder Organisations-Spenden statt einzelnen Projekten? =

Ja. Im Block-Editor kannst du den Empfängertyp wählen (Projekt, Spendenaktion, Organisation). Beim Shortcode: `receiver_type="fundraising_event"` oder `receiver_type="organisation"` setzen und die passende ID hinterlegen.

= Was passiert mit Daten meiner Spender:innen? =

Beim Laden des Formulars stellt der Browser eine Verbindung zu betterplace.org her. Das Plugin speichert keine Spendendaten.

= Kann ich mehrere Spendenformulare auf einer Seite einbinden? =

Ja. Jeder Block und jeder Shortcode kann eine andere Projekt-ID und andere Einstellungen nutzen — sie kommen sich nicht in die Quere.

= Funktioniert das auf Smartphones? =

Ja. Ab Version 0.1.5 passt sich die Breite des Iframes automatisch an die Bildschirmgröße an.

= Funktioniert das mit Divi-Popups, Elementor-Popups oder Popup Maker? =

Ja. Speziell für Divi Pixel Popups wurde das Plugin getestet und ein bekannter Layout-Bug behoben.

= Warum fehlt das Formular? =

Lade den Editor nach dem Update neu. Ein Block braucht seine eigene ID. Fehlt sie, sehen Gäste kein Formular. Beim Shortcode prüfe auch die Standard-Projekt-ID unter „Einstellungen → Spendenformular“.

= Wer hilft mir, wenn etwas nicht funktioniert? =

[GitHub-Issue öffnen](https://github.com/s-a-s-k-i-a/betterplace-donation-embed/issues/new) oder eine Mail an `hello@isla-stud.io`.

= Ich bin Entwickler:in und brauche tiefere Doku =

Komplette technische Doku (Architektur, API, Filter, Konstanten, Tests, CI) liegt in [docs/DEVELOPERS.md](https://github.com/s-a-s-k-i-a/betterplace-donation-embed/blob/main/docs/DEVELOPERS.md) im Quellcode-Repo.

== Screenshots ==

1. Die Seitenleiste des Blocks mit ID, Empfängertyp und Sprache.

== Changelog ==

= 0.1.6 =
* Der Block lädt seine WordPress-Abhängigkeiten vor dem Editorskript. Dadurch erscheint er wieder in der Blocksuche.
* Die Einstellungen erklären jetzt, welche Vorgaben für den Shortcode und welche für den Block gelten.
* Bei Organisationen, Spendenaktionen und englischsprachigen Formularen öffnet der Alternativlink dasselbe Formular in einem eigenen Tab. Zuvor verwies er immer auf ein deutschsprachiges Projekt mit derselben ID.

= 0.1.5 =
* Smartphone-Anpassung greift jetzt zuverlässig. Auf schmalen Bildschirmen füllt das Spendenformular automatisch die verfügbare Breite, statt mit fester Pixelgröße über den Rand hinauszulaufen.

= 0.1.4 =
* Auto-Update-Fix: Updates werden jetzt zuverlässig im WordPress-Backend angezeigt und installiert, ohne dass du einen Lizenzschlüssel eintragen musst.
* Smartphone-Anpassung eingeführt (siehe auch 0.1.5).

= 0.1.3 =
* Layout-Fix für Divi-Pixel-Popups: das Formular wird nun in voller konfigurierter Breite gezeigt, statt auf ~320 px geschrumpft zu werden.

= 0.1.2 =
* Auto-Updates ohne Lizenzschlüssel-Eingabe: einmal installieren, danach kommen Updates direkt im WordPress-Backend.

= 0.1.1 =
* Update-Mechanismus über isla-stud.io eingebaut.

= 0.1.0 =
* Erstveröffentlichung: Shortcode, Gutenberg-Block, Einstellungs-Seite, Test-Setup.

== Upgrade Notice ==

= 0.1.6 =
Lade den Editor nach dem Update neu. Vorhandene Blöcke und Shortcodes behalten ihre bisherigen Vorgaben. Prüfe bei Organisationen und Spendenaktionen den Alternativlink.

= 0.1.5 =
Smartphone-Anpassung greift jetzt zuverlässig. Empfohlen für alle, die das Formular in Popups oder schmalen Spalten einbinden.

= 0.1.4 =
Auto-Updates funktionieren jetzt direkt aus dem WordPress-Backend. Empfohlenes Update für alle Installationen.
