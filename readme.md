# INVENTORIES CRUD

This project is a simple CRUD to practice slim php, with some libraries recommended for this project type


here describe libreries uses in this project with basic examples

## Migrations

use **Phinx** library [documentation](https://phinx.org/docs/index.html)

### basic commands


phinx can now be executed from within your project:
```bash
vendor/bin/phinx init
```

create a new migration
```bash
vendor/bin/phinx create MyNewMigration
```

execute migrations
```bash
vendor/bin/phinx migrate
```

rollback migrations
```bash
vendor/bin/phinx rollback
```
