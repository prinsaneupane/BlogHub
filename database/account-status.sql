ALTER TABLE `user`
    ADD COLUMN IF NOT EXISTS `account_status` ENUM('active','suspended') NOT NULL DEFAULT 'active';
