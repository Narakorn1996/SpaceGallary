-- Optional Owner Grant Update for newly added `artist_awards` table (Batch B #7)
-- Execute as MariaDB root on 127.0.0.1:3307 when ready to enable runtime writes to artist_awards.
GRANT SELECT, INSERT, UPDATE, DELETE ON `space_gallery_test`.`artist_awards` TO 'sg_test_app'@'127.0.0.1';
GRANT SELECT, INSERT, UPDATE, DELETE ON `space_gallery_dev`.`artist_awards` TO 'sg_app'@'127.0.0.1';
FLUSH PRIVILEGES;
