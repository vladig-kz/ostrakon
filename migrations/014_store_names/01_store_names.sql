-- Ostrakon — migration 014: optionally store members' display names.
--
-- participants.name — the user's own Telegram name (first_name + ' ' + last_name, trimmed).
-- Written ONLY when the group has store_names = 1; switching the setting off erases the names
-- of that group. Off by default (privacy first): existing groups get 0.
-- {prefix} is replaced by the runner with DB_TABLE_PREFIX.

ALTER TABLE {prefix}participants
    ADD COLUMN name VARCHAR(255) NULL;

ALTER TABLE {prefix}groups
    ADD COLUMN store_names TINYINT NOT NULL DEFAULT 0;
