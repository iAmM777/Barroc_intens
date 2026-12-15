# Teamcontract — Project Barroc Intens

**Project:** Intern Bedrijfsportaal & Backend — Barroc Intens  
**Datum:** 1 december 2026  
**Versie:** 1.0  

---

## 1. Teamgegevens en rollen

**Teamnaam:** Team Barroc Intens  

| Naam | Github Username | Rol 1 | rol 2
| **Ben Linders** | ZenixIBen | QA / Tester | Documentatie
| **Merlijn Doornik** | Scrum Master / Voorzitter 
| **DJ Schrauwen** | Product Owner-contact & Notulist 
| **Nazar Kovalenko** | Git-Beheerder

* **Rolrotatie:** De rol van **Scrum Master / Voorzitter** en **Notulist** rouleert aan het begin van elke nieuwe sprint (om de 2 weken), zodat iedereen ervaring opdoet met leidinggeven en verslaglegging. De rol van Git-beheerder blijft vast voor de continuïteit van de repository.

---

## 2. Communicatie en overleg

* **Kanalen en doel:**
  * **Discord:** Dagelijkse communicatie, korte vragen, schermdelen tijdens pair-programming en online stand-ups.
  * **GitHub Issues & Projects:** Alle inhoudelijke taakdiscussies, bugmeldingen, code reviews en voortgang van tickets.

---

## 3. Beschikbaarheid en werktijden

* **Projectmomenten:** We werken gezamenlijk aan het project tijdens alle ingeroosterde projecturen op school, aangevuld met vaste zelfstudieblokken thuis (minimaal 2 dagdelen per week).

* **Afwezigheid / onbeschikbaarheid doorgeven:** Vaste nevenactiviteiten (bijbaan, sport, stagegesprekken) worden aan het begin van de sprint in de gezamenlijke agenda gezet. Incidentele verhindering buiten lestijd wordt minimaal **24 uur van tevoren** gemeld in het Teams-kanaal.

---

## 4. Afwezigheid en uitval

* **Inhalen van gemist werk:** De afwezige medewerker leest bij terugkomst eerst het Kanban-bord door, sluit aan bij de eerstvolgende stand-up voor een korte bijpraatsessie van 5 minuten en pakt een passend ticket op om de gemiste uren in te halen.

---

## 5. Taakverdeling en planning

* **Takenbord:** Wij gebruiken **GitHub Projects** (Kanban-bord) met de kolommen: `To Do (Sprint)`, `In Progress`, `Review / Testing` en `Done`.
* **Taakverdeling & WIP-limiet:**
  * Taken worden tijdens de Sprint Planning samen ingeschat en verdeeld.
  * Niemand mag meer dan **2 tickets tegelijk** op `In Progress` hebben staan.
  * Een nieuw ticket mag pas worden opgepakt als het vorige ticket in `Review / Testing` of `Done` staat.
* **Definition of Done (DoD):** Een taak/ticket is pas echt **Done** wanneer:
  1. De code werkt volgens alle acceptatiecriteria van de gekoppelde User Story (`US01`–`US23`).
  2. Er geen foutmeldingen, console-errors of debug-code (`dd()`, `var_dump()`, `console.log()`) meer aanwezig zijn.
  3. De code voldoet aan de afgesproken codeconventies.
  4. De feature handmatig getest is (inclusief foutgevallen, zoals een negatieve BKR-check of lege velden).
  5. Er een Pull Request is aangemaakt, gereviewd en goedgekeurd door minimaal één ander teamlid, en gemerged is naar `main`.
* **Hulp vragen bij vastlopen:** Een taak mag maximaal **1 werksessie (ca. 3 tot 4 uur)** vaststaan zonder voortgang. Lukt het daarna nog niet, dan vraag je verplicht hulp in Teams of tijdens de stand-up (pair-programming).

---

## 6. Git-workflow

* **Branching-strategie:** Wij werken met **GitHub Flow** (feature branches vanuit `Dev`).
* **Bescherming van `main`:** De `main`-branch is beschermd. Niemand mag direct op `Dev` pushen; alle wijzigingen lopen verplicht via een Pull Request.
* **Naamgeving branches:** Gebruik altijd kleine letters, streepjes en het issue-nummer:
  * Nieuwe functionaliteit: `feature/<issue-nr>-korte-beschrijving` (bijv. `feature/03-klant-aanmaken`)
  * Bugfix: `fix/<issue-nr>-korte-beschrijving` (bijv. `fix/11-voorraad-filter`)
  * Documentatie/overig: `docs/<onderwerp>` (bijv. `docs/teamcontract`)
* **Commitberichten:** Wij schrijven commitberichten in het Nederlands of Engels (consequent per commit) in de gebiedende wijs, met referentie naar het issue:
  * Voorbeeld: `Voeg BKR-validatie toe aan klantformulier (#05)` of `Fix lage voorraad melding onder 3 stuks (#11)`
* **Commit- en pushfrequentie:** Minimaal **aan het eind van elke werksessie** (en vaker bij afgeronde deeltaken) worden wijzigingen gecommit en gepusht naar GitHub, zodat werk nooit alleen lokaal op één laptop staat.
* **Merge conflicts oplossen:** De auteur van de Pull Request is verantwoordelijk voor het oplossen van merge conflicts door eerst `main` in zijn eigen feature-branch te mergen (`git pull origin main`), het conflict lokaal te testen en daarna opnieuw te pushen. Bij twijfel wordt de Git-beheerder ingeschakeld.
* **`.gitignore` en gevoelige gegevens:**
  * In `.gitignore` staan standaard: `.env`, `/vendor`, `/node_modules`, `.DS_Store`, `Thumbs.db` en IDE-mappen (`.vscode/`, `.idea/`).
  * **Wachtwoorden, API-keys en database-inloggegevens komen NOOIT in de repository.** Voor lokale instellingen gebruiken we `.env.example` met dummy-waarden.

---

## 7. Codeafspraken en kwaliteit

* **Codeconventies (PSR-12 & Laravel standaard):**
  * **Taal in code:** Alle klassen, methodes, variabelen, database-tabellen en kolommen worden in het **Engels** geschreven (bijv. `CustomerController`, `stock_quantity`, `is_manager`). Gebruikersteksten in de interface (Blade/HTML) zijn in het **Nederlands**.
  * **Naamgeving:**
    * Controllers & Models: `PascalCase` (enkelvoud voor Models: `Customer`, meervoud voor tabellen: `customers`).
    * Variabelen & functies: `camelCase` (`$activeContracts`, `checkBkrStatus()`).
    * Database-kolommen & routes: `snake_case` (`delivery_street`, `/purchase-orders`).
  * **Inspringing:** 4 spaties voor PHP/HTML/CSS/JS (geen tabs).
* **Linter / Formatter:** Wij gebruiken **Laravel Pint** (of PHP CS Fixer / Prettier in VS Code) om code automatisch te formatteren vóór het aanmaken van een Pull Request.
* **Commentaar en documentatie:** Schrijf geen overbodig commentaar bij vanzelfsprekende code, maar voeg wel duidelijke uitleg (DocBlocks) toe bij complexe bedrijfsregels (zoals de BKR-blokkade, contractkoppelingen of goedkeuring boven € 5.000).
* **Tests:** Voor kritieke logica (zoals login-routing, BKR-validatie en voorraadmutaties) schrijven we Feature/Unit-tests in `tests/`. Bestaande en nieuwe tests moeten slagen voordat een PR gemerged wordt.

---

## 8. Code reviews en pull requests

* **Aantal goedkeuringen:** Een Pull Request mag pas worden gemerged na **minimaal 1 goedkeuring (Approval)** van een ander teamlid (nooit je eigen PR goedkeuren).
* **Reviewtijd:** Een openstaande Pull Request wordt op schooldagen binnen **maximaal 4 uur** gereviewd.
* **Checklist tijdens review:**
  1. Werkt de functionaliteit lokaal zonder fouten en voldoet het aan de User Story?
  2. Is de code leesbaar, netjes opgedeeld en vrij van dubbele code?
  3. Zijn de naamgevingsconventies en `.gitignore`-regels gevolgd?
  4. Slagen alle migraties en tests?
* **Manier van feedback geven:** Feedback is altijd opbouwend, concreet en gericht op de code (niet op de persoon). Gebruik suggesties in GitHub (bijv. *"Zullen we deze validatie naar een FormRequest verplaatsen zodat de controller korter blijft?"*).
* **Bij afwezigheid van de reviewer:** Als de toegewezen reviewer afwezig is of niet binnen 4 uur kan reviewen, mag elk ander beschikbaar teamlid de review oppakken zodat de ontwikkeling niet stilvalt.

---

## 9. Conflicten, problemen en consequenties

* **Stappenplan bij het niet nakomen van afspraken:**
  1. **Stap 1 — Persoonlijk gesprek:** Het teamlid wordt binnen 24 uur één-op-één (of door de Scrum Master) vriendelijk maar duidelijk aangesproken op het niet nakomen van de afspraak.
  2. **Stap 2 — Teambespreking & notulen:** Verbetert het gedrag niet binnen 2 schooldagen, dan wordt het punt besproken met het hele team en inclusief concrete verbeterafspraak vastgelegd in de notulen.
  3. **Stap 3 — Gesprek met de docent:** Als de afspraken daarna nogmaals worden geschonden, schakelt het team de projectdocent in voor een bemiddelingsgesprek.
  4. **Stap 4 — Consequenties:** Bij blijvend onvoldoende inzet of het niet leveren van afgesproken werk volgt een schriftelijke vastlegging richting de docent, wat kan leiden tot aanpassing van de individuele beoordeling of uitsluiting van het projectgroepje.
* **Besluitvorming bij meningsverschillen:** Bij onenigheid over een technische of ontwerpkeuze mag ieder teamlid zijn argumenten toelichten (max. 5 minuten). Daarna wordt er gestemd op basis van **meerderheid van stemmen**. Bij een gelijke stand (2 tegen 2) geeft de **Scrum Master** de doorslag (of vragen we advies aan de docent/Product Owner).
* **Zichtbaarheid van ieders bijdrage:** Ieders individuele bijdrage is transparant zichtbaar via:
  * GitHub commits en Pull Requests op eigen naam/account.
  * Toegewezen en afgeronde tickets op het GitHub Projects Kanban-bord.
  * Een wekelijks uren- en werkzaamhedenlogboek per persoon.
* **Evaluatie van het teamcontract:** Aan het einde van elke sprint (tijdens de **Sprint Retrospective**) nemen we 10 minuten de tijd om dit teamcontract te evalueren en waar nodig bij te werken.

---

## Afsluiting & Ondertekening

Door de Pull Request met `TEAMCONTRACT.md` op GitHub goed te keuren (Approve), verklaren alle onderstaande teamleden zich akkoord met de afspraken in dit contract.

* **Datum:** 1 december 2026
* **Teamleden:**
  * Ben Linders
  * Merlijn Doornik
  * DJ Schrauwen
  * Nazar Kovalenko
```