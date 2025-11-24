# Раскрутка в Instagram

- Сбор фоловеров, подписка, лайк N фоток
- Сбор подписчиков, подписка, отписка

```sql
CREATE TABLE `insta` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `url` VARCHAR(255) NULL DEFAULT NULL COMMENT 'профиль',
  PRIMARY KEY (`id`),
  UNIQUE INDEX `url_UNIQUE` (`url`)
)
COMMENT='аккаунты'
COLLATE='utf8_general_ci'
ENGINE=InnoDB;