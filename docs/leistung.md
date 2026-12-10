## Performance

Measured 2026-12-10 with `tests/leistung.py` (generated trees, webtrees 2.2.6, SQLite, PHP 8.5.4 built-in server, x86_64 PC). Median of three calls in seconds; Visitor = not signed in (privacy checks per individual); size = answer for the admin.


### 10000 individuals, 2002 families – GEDCOM import 10.7 s (4.2 MB)

| Route | Parameters | Admin s | Visitor s | Size KB |
|---|---|---:|---:|---:|
| Info |  | 0.02 | 0.02 | 10 |
| Individuals |  | 0.06 | 0.07 | 70 |
| Individuals | page=50 | 0.08 | 0.08 | 70 |
| Individuals | q=Müller | 0.07 | 0.07 | 70 |
| Individuals | q=Anna Hanau scope=all | 0.17 | 0.16 | 69 |
| Individual | xref=I1 | 0.03 | 0.03 | 12 |
| Individual | xref=I9995 | 0.03 | 0.04 | 17 |
| Pedigree | xref=I9995 generations=8 siblings=1 | 0.04 | 0.04 | 42 |
| Descendants | xref=I1 generations=6 | 0.05 | 0.05 | 53 |
| Relationship | xref1=I1 xref2=I9995 (empty answer) | 0.02 | 0.03 | 0 |
| Relationship | xref1=I1 xref2=I361 | 0.03 | 0.03 | 5 |
| Relationship | xref1=I361 xref2=I2 (empty answer) | 0.02 | 0.03 | 0 |
| Relationship | xref1=I1 xref2=I361 recursion=99 | 0.03 | 0.03 | 5 |
| Relationship | xref1=I361 xref2=I2 recursion=99 (empty answer) | 0.02 | 0.03 | 0 |
| Family | xref=F1 | 0.03 | 0.03 | 12 |
| Anniversaries | days=1 | 0.05 | 0.06 | 26 |
| Anniversaries | days=14 | 0.35 | 0.38 | 53 |
| Anniversaries | days=60 | 1.28 | 1.40 | 53 |
| Calendar | view=day year=2026 month=6 day=15 | 0.10 | 0.10 | 66 |
| Calendar | view=month year=2026 month=6 | 1.11 | 1.22 | 503 |
| Calendar | view=month year=2026 month=6 of=living (empty answer) | 0.63 | 0.59 | 0 |
| Calendar | view=year year=1900 (empty answer) | 0.02 | 0.02 | 0 |
| Statistics |  | 0.08 | 0.08 | 1 |
| Places | q= | 0.01 | 0.01 | 1 |
| Places | list=1 | 0.66 | 0.95 | 3 |
| Place | name=Offenbach, Offenbach, Hessen, Deutschland | 0.62 | 0.71 | 419 |
| Place | name=Hessen, Deutschland | 0.47 | 0.45 | 1 |
| Tags | type=INDI | 0.01 | 0.01 | 1 |
| MediaList |  (empty answer) | 0.01 | 0.01 | 0 |
| Pending |  (empty answer) | 0.01 | 0.01 | 0 |
| Export, all pages (Admin) | 49 pages, 10000 individuals | 18.9 s in total | | |
| Export, all pages (Visitor) | 49 pages, 10000 individuals | 18.8 s in total | | |

For comparison, the same file in Gramps 6.0.6 (free software, SQLite, command line):

| | webtrees + api4webtrees | Gramps |
|---|---:|---:|
| Read the GEDCOM file | 10.7 s | 35.9 s |
| Read everything once (API export, all pages / GEDCOM export) | 18.9 s | 11.1 s |

### 50000 individuals, 9988 families – GEDCOM import 50.0 s (21.3 MB)

| Route | Parameters | Admin s | Visitor s | Size KB |
|---|---|---:|---:|---:|
| Info |  | 0.02 | 0.02 | 13 |
| Individuals |  | 0.08 | 0.08 | 70 |
| Individuals | page=50 | 0.11 | 0.11 | 70 |
| Individuals | q=Müller | 0.12 | 0.11 | 70 |
| Individuals | q=Anna Hanau scope=all | 0.59 | 0.59 | 69 |
| Individual | xref=I1 | 0.07 | 0.07 | 12 |
| Individual | xref=I49995 | 0.07 | 0.07 | 19 |
| Pedigree | xref=I49995 generations=8 siblings=1 | 0.05 | 0.05 | 58 |
| Descendants | xref=I1 generations=6 | 0.05 | 0.05 | 53 |
| Relationship | xref1=I1 xref2=I49995 (empty answer) | 0.08 | 0.08 | 0 |
| Relationship | xref1=I1 xref2=I361 | 0.09 | 0.08 | 5 |
| Relationship | xref1=I361 xref2=I2 (empty answer) | 0.08 | 0.08 | 0 |
| Relationship | xref1=I1 xref2=I361 recursion=99 | 0.09 | 0.09 | 5 |
| Relationship | xref1=I361 xref2=I2 recursion=99 (empty answer) | 0.07 | 0.08 | 0 |
| Family | xref=F1 | 0.02 | 0.03 | 12 |
| Anniversaries | days=1 | 0.18 | 0.18 | 60 |
| Anniversaries | days=14 | 1.52 | 1.69 | 60 |
| Anniversaries ⚠ | days=60 | 6.05 | 6.63 | 60 |
| Calendar | view=day year=2026 month=6 day=15 | 0.56 | 0.53 | 337 |
| Calendar ⚠ | view=month year=2026 month=6 | 3.95 | 4.41 | 509 |
| Calendar ⚠ | view=month year=2026 month=6 of=living (empty answer) | 3.48 | 3.13 | 0 |
| Calendar | view=year year=1900 | 0.37 | 0.39 | 270 |
| Statistics |  | 0.46 | 0.49 | 1 |
| Places | q= | 0.02 | 0.02 | 1 |
| Places ⚠ | list=1 | 3.68 | 4.92 | 3 |
| Place ⚠ | name=Offenbach, Offenbach, Hessen, Deutschland | 1.88 | 2.37 | 539 |
| Place ⚠ | name=Hessen, Deutschland | 3.16 | 2.67 | 1 |
| Tags | type=INDI | 0.02 | 0.02 | 1 |
| MediaList |  (empty answer) | 0.01 | 0.01 | 0 |
| Pending |  (empty answer) | 0.01 | 0.01 | 0 |
| Export, all pages (Admin) | 240 pages, 50000 individuals | 103.0 s in total | | |
| Export, all pages (Visitor) | 240 pages, 50000 individuals | 103.5 s in total | | |

For comparison, the same file in Gramps 6.0.6 (free software, SQLite, command line):

| | webtrees + api4webtrees | Gramps |
|---|---:|---:|
| Read the GEDCOM file | 50.0 s | 211.9 s |
| Read everything once (API export, all pages / GEDCOM export) | 103.0 s | 52.5 s |
