-- Owner Least-Privilege Grant SQL for Phase 05C Orders & Payments Tables (Batch C #11)
-- Execute manually as MariaDB DBA/root when ready to enable live runtime Orders/Payments CRUD.
-- NOTE: payment_records and order_status_history are strictly APPEND-ONLY (SELECT, INSERT only).

-- Test DB runtime account (sg_test_app)
GRANT SELECT, INSERT, UPDATE ON `space_gallery_test`.`enquiries` TO 'sg_test_app'@'127.0.0.1';
GRANT SELECT, INSERT, UPDATE ON `space_gallery_test`.`orders` TO 'sg_test_app'@'127.0.0.1';
GRANT SELECT, INSERT, UPDATE ON `space_gallery_test`.`order_items` TO 'sg_test_app'@'127.0.0.1';
GRANT SELECT, INSERT, UPDATE ON `space_gallery_test`.`artwork_reservations` TO 'sg_test_app'@'127.0.0.1';
-- Append-only ledgers (no UPDATE/DELETE)
GRANT SELECT, INSERT ON `space_gallery_test`.`order_status_history` TO 'sg_test_app'@'127.0.0.1';
GRANT SELECT, INSERT ON `space_gallery_test`.`payment_records` TO 'sg_test_app'@'127.0.0.1';

-- Dev DB runtime account (sg_app)
GRANT SELECT, INSERT, UPDATE ON `space_gallery_dev`.`enquiries` TO 'sg_app'@'127.0.0.1';
GRANT SELECT, INSERT, UPDATE ON `space_gallery_dev`.`orders` TO 'sg_app'@'127.0.0.1';
GRANT SELECT, INSERT, UPDATE ON `space_gallery_dev`.`order_items` TO 'sg_app'@'127.0.0.1';
GRANT SELECT, INSERT, UPDATE ON `space_gallery_dev`.`artwork_reservations` TO 'sg_app'@'127.0.0.1';
-- Append-only ledgers (no UPDATE/DELETE)
GRANT SELECT, INSERT ON `space_gallery_dev`.`order_status_history` TO 'sg_app'@'127.0.0.1';
GRANT SELECT, INSERT ON `space_gallery_dev`.`payment_records` TO 'sg_app'@'127.0.0.1';

FLUSH PRIVILEGES;
