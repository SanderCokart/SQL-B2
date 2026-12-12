# B2 — PHP + MySQL coursework (Domein B Level 2)

Two CRUD exercises against MySQL: `Final\` (verjaardagen/verlanglijst
wishlist app) and `Oefeningen\` (songs + verlanglijst practice pages).
All handlers now use prepared statements with `$_POST ?? ''` defaults and
escaped output.

## What the assignment was

Level-2 database/PHP coursework: build small CRUD web apps over MySQL.
`Final\` is the finished verjaardagen (birthdays) application;
`Oefeningen\` holds the songs/verlanglijst practice versions
(insert/edit/remove flows against the dumps in `Final\verlanglijst.sql`
and `Oefeningen\verjaardagen.sql`). Form handling, sessions and
redirects are part of the exercises.

## Stack after modernization

- PHP 8.2 (installed at `D:\PHP\8.2.11`) with mysqli
- MySQL 8.0 via `docker-compose.yml` (project `B2`, service `mysql`,
  `127.0.0.1:3306`, root/rootpassword, database `db_level2_opdr1`;
  tables `verlanglijst` (4 rows), `verjaardagen` (6 rows) imported from the
  bundled dumps, `songs` reconstructed empty schema)

## Run

```powershell
docker compose up -d   # from this folder; wait until healthy
php -d extension=php_mysqli.dll -S 127.0.0.1:8002 -t .
```

(The `-d extension=...` flag is needed because the installed `php.ini`
does not load mysqli by default.) Then open
<http://127.0.0.1:8002/Final/index.php> or
<http://127.0.0.1:8002/Oefeningen/index.php>.

## Verify

Both pages return HTTP 200; add/edit/remove round-trips persist to MySQL.
`b2-query-log.txt` records the verification queries and table counts.
