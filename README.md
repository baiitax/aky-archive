# Kano Archive

## Database configuration

Database connection files read `DB_HOST`, `DB_USER`, `DB_PASS`, and `DB_NAME`
from the PHP process environment. If unset, local-development defaults are used.
Configure these variables in the PHP host environment for deployment; do not
commit credentials or database dumps.

Uploaded files and the local database dump are intentionally excluded from Git.
