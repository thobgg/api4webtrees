## Performance

Measured 2026-12-10 with `tests/leistung.py` (generated trees, webtrees 2.2.6, SQLite, PHP 8.5.4 built-in server, x86_64 PC). Median of three calls in seconds; Visitor = not signed in (privacy checks per individual); size = answer for the admin.


### 10000 individuals, 2002 families – GEDCOM import 9.7 s (4.2 MB)

| Route | Parameters | Admin s | Visitor s | Size KB |
|---|---|---:|---:|---:|
| Info |  | 0.02 | 0.02 | 10 |
| Individuals |  | 0.06 | 0.07 | 70 |
| Individuals | page=50 | 0.07 | 0.08 | 70 |
| Individuals | q=Müller | 0.06 | 0.07 | 70 |
| Individuals | q=Anna Hanau scope=all | 0.16 | 0.15 | 69 |
| Individual | xref=I1 | 0.03 | 0.03 | 12 |
| Individual | xref=I9995 | 0.03 | 0.03 | 17 |
| Pedigree | xref=I9995 generations=8 siblings=1 | 0.04 | 0.04 | 42 |
| Descendants | xref=I1 generations=6 | 0.05 | 0.05 | 53 |
| Relationship | xref1=I1 xref2=I9995 (empty answer) | 0.02 | 0.03 | 0 |
| Relationship | xref1=I1 xref2=I361 | 0.03 | 0.03 | 4 |
| Relationship | xref1=I361 xref2=I2 (empty answer) | 0.02 | 0.02 | 0 |
| Relationship | xref1=I1 xref2=I361 recursion=99 | 0.03 | 0.03 | 4 |
| Relationship | xref1=I361 xref2=I2 recursion=99 (empty answer) | 0.02 | 0.02 | 0 |
| Family | xref=F1 | 0.02 | 0.02 | 12 |
| Anniversaries | days=1 | 0.05 | 0.05 | 26 |
| Anniversaries | days=14 | 0.33 | 0.35 | 53 |
| Anniversaries | days=60 | 1.18 | 1.29 | 53 |
| Places | q= | 0.01 | 0.01 | 1 |
| Places | list=1 | 0.64 | 0.89 | 3 |
| Place | name=Offenbach, Offenbach, Hessen, Deutschland | 0.57 | 0.66 | 419 |
| Place | name=Hessen, Deutschland | 0.47 | 0.42 | 1 |
| Tags | type=INDI | 0.01 | 0.01 | 1 |
| MediaList |  (empty answer) | 0.01 | 0.01 | 0 |
| Pending |  (empty answer) | 0.01 | 0.01 | 0 |
| Export, all pages (Admin) | 49 pages, 10000 individuals | 17.7 s in total | | |
| Export, all pages (Visitor) | 49 pages, 10000 individuals | 17.7 s in total | | |

For comparison, the same file in Gramps 6.0.6 (free software, SQLite, command line):

| | webtrees + api4webtrees | Gramps |
|---|---:|---:|
| Read the GEDCOM file | 9.7 s | 34.8 s |
| Read everything once (API export, all pages / GEDCOM export) | 17.7 s | 10.8 s |

### 50000 individuals, 9988 families – GEDCOM import 49.4 s (21.3 MB)

| Route | Parameters | Admin s | Visitor s | Size KB |
|---|---|---:|---:|---:|
| Info |  | 0.02 | 0.02 | 13 |
| Individuals |  | 0.08 | 0.09 | 70 |
| Individuals | page=50 | 0.11 | 0.11 | 70 |
| Individuals | q=Müller | 0.11 | 0.11 | 70 |
| Individuals | q=Anna Hanau scope=all | 0.59 | 0.59 | 69 |
| Individual | xref=I1 | 0.07 | 0.07 | 12 |
| Individual | xref=I49995 | 0.07 | 0.07 | 19 |
| Pedigree | xref=I49995 generations=8 siblings=1 | 0.05 | 0.06 | 58 |
| Descendants | xref=I1 generations=6 | 0.05 | 0.05 | 53 |
| Relationship | xref1=I1 xref2=I49995 (empty answer) | 0.08 | 0.08 | 0 |
| Relationship | xref1=I1 xref2=I361 | 0.08 | 0.08 | 4 |
| Relationship | xref1=I361 xref2=I2 (empty answer) | 0.07 | 0.08 | 0 |
| Relationship | xref1=I1 xref2=I361 recursion=99 | 0.09 | 0.09 | 4 |
| Relationship | xref1=I361 xref2=I2 recursion=99 (empty answer) | 0.08 | 0.08 | 0 |
| Family | xref=F1 | 0.02 | 0.02 | 12 |
| Anniversaries | days=1 | 0.17 | 0.18 | 60 |
| Anniversaries | days=14 | 1.49 | 1.63 | 60 |
| Anniversaries ⚠ | days=60 | 5.95 | 6.43 | 60 |
| Places | q= | 0.01 | 0.01 | 1 |
| Places ⚠ | list=1 | 3.21 | 4.45 | 3 |
| Place ⚠ | name=Offenbach, Offenbach, Hessen, Deutschland | 1.71 | 2.15 | 539 |
| Place ⚠ | name=Hessen, Deutschland | 2.34 | 2.16 | 1 |
| Tags | type=INDI | 0.02 | 0.01 | 1 |
| MediaList |  (empty answer) | 0.01 | 0.01 | 0 |
| Pending |  (empty answer) | 0.01 | 0.01 | 0 |
| Export, all pages (Admin) | 240 pages, 50000 individuals | 87.9 s in total | | |
| Export, all pages (Visitor) | 240 pages, 50000 individuals | 88.8 s in total | | |

For comparison, the same file in Gramps 6.0.6 (free software, SQLite, command line):

| | webtrees + api4webtrees | Gramps |
|---|---:|---:|
| Read the GEDCOM file | 49.4 s | 194.0 s |
| Read everything once (API export, all pages / GEDCOM export) | 87.9 s | 51.5 s |
