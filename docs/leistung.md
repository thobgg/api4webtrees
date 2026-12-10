## Performance

Measured 2026-12-10 with `tests/leistung.py` (generated trees, webtrees 2.2.6, SQLite, PHP 8.5.4 built-in server, x86_64 PC). Median of three calls in seconds; Visitor = not signed in (privacy checks per individual); size = answer for the admin.


### 10000 individuals, 2002 families – GEDCOM import 9.5 s (4.2 MB)

| Route | Parameters | Admin s | Visitor s | Size KB |
|---|---|---:|---:|---:|
| Info |  | 0.02 | 0.02 | 10 |
| Individuals |  | 0.06 | 0.06 | 70 |
| Individuals | page=50 | 0.08 | 0.08 | 70 |
| Individuals | q=Müller | 0.07 | 0.07 | 70 |
| Individuals | q=Anna Hanau scope=all | 0.16 | 0.15 | 69 |
| Individual | xref=I1 | 0.03 | 0.03 | 12 |
| Individual | xref=I9995 | 0.03 | 0.03 | 17 |
| Pedigree | xref=I9995 generations=8 siblings=1 | 0.04 | 0.04 | 42 |
| Descendants | xref=I1 generations=6 | 0.05 | 0.05 | 53 |
| Relationship | xref1=I1 xref2=I9995 (empty answer) | 0.02 | 0.02 | 0 |
| Relationship | xref1=I1 xref2=I361 | 0.03 | 0.03 | 5 |
| Relationship | xref1=I361 xref2=I2 (empty answer) | 0.03 | 0.03 | 0 |
| Relationship | xref1=I1 xref2=I361 recursion=99 | 0.03 | 0.03 | 5 |
| Relationship | xref1=I361 xref2=I2 recursion=99 (empty answer) | 0.02 | 0.02 | 0 |
| Family | xref=F1 | 0.02 | 0.02 | 12 |
| Anniversaries | days=1 | 0.05 | 0.06 | 26 |
| Anniversaries | days=14 | 0.33 | 0.36 | 53 |
| Anniversaries | days=60 | 1.19 | 1.29 | 53 |
| Calendar | view=day year=2026 month=6 day=15 | 0.09 | 0.10 | 66 |
| Calendar | view=month year=2026 month=6 | 1.06 | 1.16 | 503 |
| Calendar | view=month year=2026 month=6 of=living (empty answer) | 0.56 | 0.55 | 0 |
| Calendar | view=year year=1900 (empty answer) | 0.02 | 0.02 | 0 |
| Places | q= | 0.01 | 0.01 | 1 |
| Places | list=1 | 0.65 | 0.88 | 3 |
| Place | name=Offenbach, Offenbach, Hessen, Deutschland | 0.58 | 0.66 | 419 |
| Place | name=Hessen, Deutschland | 0.46 | 0.41 | 1 |
| Tags | type=INDI | 0.01 | 0.01 | 1 |
| MediaList |  (empty answer) | 0.01 | 0.01 | 0 |
| Pending |  (empty answer) | 0.01 | 0.01 | 0 |
| Export, all pages (Admin) | 49 pages, 10000 individuals | 17.5 s in total | | |
| Export, all pages (Visitor) | 49 pages, 10000 individuals | 17.6 s in total | | |

For comparison, the same file in Gramps 6.0.6 (free software, SQLite, command line):

| | webtrees + api4webtrees | Gramps |
|---|---:|---:|
| Read the GEDCOM file | 9.5 s | 38.4 s |
| Read everything once (API export, all pages / GEDCOM export) | 17.5 s | 12.2 s |

### 50000 individuals, 9988 families – GEDCOM import 53.0 s (21.3 MB)

| Route | Parameters | Admin s | Visitor s | Size KB |
|---|---|---:|---:|---:|
| Info |  | 0.02 | 0.02 | 13 |
| Individuals |  | 0.09 | 0.09 | 70 |
| Individuals | page=50 | 0.12 | 0.11 | 70 |
| Individuals | q=Müller | 0.12 | 0.12 | 70 |
| Individuals | q=Anna Hanau scope=all | 0.62 | 0.66 | 69 |
| Individual | xref=I1 | 0.07 | 0.07 | 12 |
| Individual | xref=I49995 | 0.08 | 0.08 | 19 |
| Pedigree | xref=I49995 generations=8 siblings=1 | 0.06 | 0.05 | 58 |
| Descendants | xref=I1 generations=6 | 0.05 | 0.05 | 53 |
| Relationship | xref1=I1 xref2=I49995 (empty answer) | 0.09 | 0.09 | 0 |
| Relationship | xref1=I1 xref2=I361 | 0.08 | 0.09 | 5 |
| Relationship | xref1=I361 xref2=I2 (empty answer) | 0.08 | 0.09 | 0 |
| Relationship | xref1=I1 xref2=I361 recursion=99 | 0.09 | 0.09 | 5 |
| Relationship | xref1=I361 xref2=I2 recursion=99 (empty answer) | 0.08 | 0.08 | 0 |
| Family | xref=F1 | 0.02 | 0.02 | 12 |
| Anniversaries | days=1 | 0.17 | 0.19 | 60 |
| Anniversaries | days=14 | 1.59 | 1.79 | 60 |
| Anniversaries ⚠ | days=60 | 6.26 | 6.80 | 60 |
| Calendar | view=day year=2026 month=6 day=15 | 0.42 | 0.45 | 337 |
| Calendar ⚠ | view=month year=2026 month=6 | 3.94 | 4.54 | 509 |
| Calendar ⚠ | view=month year=2026 month=6 of=living (empty answer) | 3.09 | 2.93 | 0 |
| Calendar | view=year year=1900 | 0.31 | 0.31 | 270 |
| Places | q= | 0.01 | 0.01 | 1 |
| Places ⚠ | list=1 | 3.48 | 4.64 | 3 |
| Place ⚠ | name=Offenbach, Offenbach, Hessen, Deutschland | 1.84 | 2.29 | 539 |
| Place ⚠ | name=Hessen, Deutschland | 2.50 | 2.27 | 1 |
| Tags | type=INDI | 0.02 | 0.01 | 1 |
| MediaList |  (empty answer) | 0.01 | 0.01 | 0 |
| Pending |  (empty answer) | 0.01 | 0.01 | 0 |
| Export, all pages (Admin) | 240 pages, 50000 individuals | 89.7 s in total | | |
| Export, all pages (Visitor) | 240 pages, 50000 individuals | 98.2 s in total | | |

For comparison, the same file in Gramps 6.0.6 (free software, SQLite, command line):

| | webtrees + api4webtrees | Gramps |
|---|---:|---:|
| Read the GEDCOM file | 53.0 s | 215.9 s |
| Read everything once (API export, all pages / GEDCOM export) | 89.7 s | 53.7 s |
