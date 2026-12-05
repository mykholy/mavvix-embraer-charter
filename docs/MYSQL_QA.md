# MySQL integration verification

The MySQL workflow provisions an ephemeral MySQL 8.4 service on a GitHub-hosted runner and creates a test-only schema with isolated fixture credentials. It verifies the connection driver and database name before migrations, applies seeders, and runs the full backend suite with environment variables that override SQLite defaults. A regression test checks the actual PDO driver and a bilingual JSON query.

No production database is contacted. The workflow does not provision a server, perform live data migration, or validate production backup, TLS, latency, replication or mail delivery. Its result must be checked before claiming MySQL integration success.
