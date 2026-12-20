-- Owner Least-Privilege Grant SQL for Phase 05C Customer Master Tables (Batch C #10)
-- Execute manually as MariaDB DBA/root when ready to enable live runtime Customer CRUD.
-- NOTE: Do NOT apply automatically inside CI4 runtime or acceptance test suites that verify V4 matrix = 67 entries.

-- Test DB runtime account (sg_test_app)
GRANT SELECT, INSERT, UPDATE ON `space_gallery_test`.`customers` TO 'sg_test_app'@'127.0.0.1';
GRANT SELECT, INSERT, UPDATE, DELETE ON `space_gallery_test`.`customer_aliases` TO 'sg_test_app'@'127.0.0.1';
GRANT SELECT, INSERT, UPDATE, DELETE ON `space_gallery_test`.`customer_contact_identifiers` TO 'sg_test_app'@'127.0.0.1';
GRANT SELECT, INSERT, UPDATE ON `space_gallery_test`.`customer_notes` TO 'sg_test_app'@'127.0.0.1';
GRANT SELECT, INSERT, UPDATE ON `space_gallery_test`.`newsletter_subscriptions` TO 'sg_test_app'@'127.0.0.1';
-- Append-only ledgers (no UPDATE/DELETE)
GRANT SELECT, INSERT ON `space_gallery_test`.`consent_events` TO 'sg_test_app'@'127.0.0.1';
GRANT SELECT, INSERT ON `space_gallery_test`.`customer_merge_history` TO 'sg_test_app'@'127.0.0.1';

-- Dev DB runtime account (sg_app)
GRANT SELECT, INSERT, UPDATE ON `space_gallery_dev`.`customers` TO 'sg_app'@'127.0.0.1';
GRANT SELECT, INSERT, UPDATE, DELETE ON `space_gallery_dev`.`customer_aliases` TO 'sg_app'@'127.0.0.1';
GRANT SELECT, INSERT, UPDATE, DELETE ON `space_gallery_dev`.`customer_contact_identifiers` TO 'sg_app'@'127.0.0.1';
GRANT SELECT, INSERT, UPDATE ON `space_gallery_dev`.`customer_notes` TO 'sg_app'@'127.0.0.1';
GRANT SELECT, INSERT, UPDATE ON `space_gallery_dev`.`newsletter_subscriptions` TO 'sg_app'@'127.0.0.1';
-- Append-only ledgers (no UPDATE/DELETE)
GRANT SELECT, INSERT ON `space_gallery_dev`.`consent_events` TO 'sg_app'@'127.0.0.1';
GRANT SELECT, INSERT ON `space_gallery_dev`.`customer_merge_history` TO 'sg_app'@'127.0.0.1';

FLUSH PRIVILEGES;
