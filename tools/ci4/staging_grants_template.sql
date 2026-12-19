-- =============================================================================
-- staging_grants_template.sql (SG-CI4-P07A.1 — D02 / D05)
-- Portable MariaDB 10.6.28+ V4 Table-Level Least-Privilege Grants Template
--
-- INSTRUCTIONS:
--   1. Run tools/ci4/staging_install.php --action=install FIRST (using migrator)
--      so all 25 tables exist before applying table-level grants.
--   2. Replace <STAGING_DB>, <STAGING_APP_USER>, and <APP_HOST> (e.g. localhost
--      or 127.0.0.1) with the exact DirectAdmin / hosting values.
--   3. Execute as a privileged DBA / MariaDB administrator account.
--   4. Verify SCHEMA_PRIVILEGES = 0 and TABLE_PRIVILEGES = 67 rows.
-- =============================================================================

-- Ensure no database-wide wildcard grants exist on the runtime user:
-- REVOKE ALL PRIVILEGES ON `<STAGING_DB>`.* FROM '<STAGING_APP_USER>'@'<APP_HOST>';

-- Identity & RBAC (Read-only for web runtime)
GRANT SELECT ON `<STAGING_DB>`.`users` TO '<STAGING_APP_USER>'@'<APP_HOST>';
GRANT SELECT ON `<STAGING_DB>`.`roles` TO '<STAGING_APP_USER>'@'<APP_HOST>';
GRANT SELECT ON `<STAGING_DB>`.`permissions` TO '<STAGING_APP_USER>'@'<APP_HOST>';
GRANT SELECT ON `<STAGING_DB>`.`role_permissions` TO '<STAGING_APP_USER>'@'<APP_HOST>';
GRANT SELECT ON `<STAGING_DB>`.`user_roles` TO '<STAGING_APP_USER>'@'<APP_HOST>';

-- Central Audit Trail (Append-only: UPDATE & DELETE strictly denied)
GRANT SELECT, INSERT ON `<STAGING_DB>`.`audit_logs` TO '<STAGING_APP_USER>'@'<APP_HOST>';

-- Core P0 Entities (SELECT, INSERT, UPDATE — no runtime DELETE or DDL)
GRANT SELECT, INSERT, UPDATE ON `<STAGING_DB>`.`artists` TO '<STAGING_APP_USER>'@'<APP_HOST>';
GRANT SELECT, INSERT, UPDATE ON `<STAGING_DB>`.`media_assets` TO '<STAGING_APP_USER>'@'<APP_HOST>';
GRANT SELECT, INSERT, UPDATE ON `<STAGING_DB>`.`artworks` TO '<STAGING_APP_USER>'@'<APP_HOST>';
GRANT SELECT, INSERT, UPDATE ON `<STAGING_DB>`.`exhibitions` TO '<STAGING_APP_USER>'@'<APP_HOST>';
GRANT SELECT, INSERT, UPDATE ON `<STAGING_DB>`.`spaces` TO '<STAGING_APP_USER>'@'<APP_HOST>';
GRANT SELECT, INSERT, UPDATE ON `<STAGING_DB>`.`journal_articles` TO '<STAGING_APP_USER>'@'<APP_HOST>';
GRANT SELECT, INSERT, UPDATE ON `<STAGING_DB>`.`website_content_sections` TO '<STAGING_APP_USER>'@'<APP_HOST>';
GRANT SELECT, INSERT, UPDATE ON `<STAGING_DB>`.`website_settings` TO '<STAGING_APP_USER>'@'<APP_HOST>';

-- Owned Child & Join Tables (SELECT, INSERT, UPDATE, DELETE)
GRANT SELECT, INSERT, UPDATE, DELETE ON `<STAGING_DB>`.`artist_education` TO '<STAGING_APP_USER>'@'<APP_HOST>';
GRANT SELECT, INSERT, UPDATE, DELETE ON `<STAGING_DB>`.`artist_exhibitions` TO '<STAGING_APP_USER>'@'<APP_HOST>';
GRANT SELECT, INSERT, UPDATE, DELETE ON `<STAGING_DB>`.`artist_gallery_images` TO '<STAGING_APP_USER>'@'<APP_HOST>';
GRANT SELECT, INSERT, UPDATE, DELETE ON `<STAGING_DB>`.`artist_videos` TO '<STAGING_APP_USER>'@'<APP_HOST>';
GRANT SELECT, INSERT, UPDATE, DELETE ON `<STAGING_DB>`.`artist_social_links` TO '<STAGING_APP_USER>'@'<APP_HOST>';
GRANT SELECT, INSERT, UPDATE, DELETE ON `<STAGING_DB>`.`artwork_images` TO '<STAGING_APP_USER>'@'<APP_HOST>';
GRANT SELECT, INSERT, UPDATE, DELETE ON `<STAGING_DB>`.`exhibition_artworks` TO '<STAGING_APP_USER>'@'<APP_HOST>';
GRANT SELECT, INSERT, UPDATE, DELETE ON `<STAGING_DB>`.`space_media` TO '<STAGING_APP_USER>'@'<APP_HOST>';
GRANT SELECT, INSERT, UPDATE, DELETE ON `<STAGING_DB>`.`journal_images` TO '<STAGING_APP_USER>'@'<APP_HOST>';

-- Explicitly NOT granted to runtime user:
--   `<STAGING_DB>`.`migrations`           -> NONE
--   `<STAGING_DB>`.`migration_provenance` -> NONE

FLUSH PRIVILEGES;

-- Verification Queries (MANDATORY AFTER APPLYING GRANTS — IR-P07A-R06):
--   1. global_non_usage_privs MUST equal 0
--   2. schema_privs           MUST equal 0
--   3. table_privs            MUST equal 67 (exact V4 matrix match)
SELECT COUNT(*) AS global_non_usage_privs
FROM INFORMATION_SCHEMA.USER_PRIVILEGES
WHERE GRANTEE = '''<STAGING_APP_USER>''@''<APP_HOST>'''
  AND PRIVILEGE_TYPE <> 'USAGE';

SELECT COUNT(*) AS schema_privs
FROM INFORMATION_SCHEMA.SCHEMA_PRIVILEGES
WHERE GRANTEE = '''<STAGING_APP_USER>''@''<APP_HOST>''' AND TABLE_SCHEMA = '<STAGING_DB>';

SELECT COUNT(*) AS table_privs
FROM INFORMATION_SCHEMA.TABLE_PRIVILEGES
WHERE GRANTEE = '''<STAGING_APP_USER>''@''<APP_HOST>''' AND TABLE_SCHEMA = '<STAGING_DB>';

-- Full exact pair listing for matrix comparison:
SELECT TABLE_NAME, PRIVILEGE_TYPE
FROM INFORMATION_SCHEMA.TABLE_PRIVILEGES
WHERE GRANTEE = '''<STAGING_APP_USER>''@''<APP_HOST>''' AND TABLE_SCHEMA = '<STAGING_DB>'
ORDER BY TABLE_NAME, PRIVILEGE_TYPE;
