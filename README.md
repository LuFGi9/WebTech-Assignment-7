# WebTech-Assignment-7

Please consult the PDF file for the task description. 

## Hilfen zu Apache und Docker (nur bei lokaler Entwicklungsumgebung)
PHP benötigt einen Web-Server zur Ausführung - in diesem Beispiel nutzen wir Apache, welcher innerhalb eines Docker Containers ausgeführt wird.

Um den Web-Server zu starten, muss folgender Befehl verwendet werden: `docker compose up`.
Der Web-Server ist dann unter Port `8080` verfügbar.

Das Stoppen des Web-Servers kann durch <kbd>Strg</kbd> + <kbd>C</kbd> oder mit `docker compose stop` erfolgen.
