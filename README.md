# B2 — PHP + MySQL coursework (Domein B Level 2)

Two CRUD exercises against MySQL: `Final\` (verjaardagen/verlanglijst
wishlist app) and `Oefeningen\` (songs + verlanglijst practice pages).
All handlers now use prepared statements with `$_POST ?? ''` defaults and
escaped output.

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
