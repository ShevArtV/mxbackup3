# package-integrity Specification

## Purpose
TBD - created by archiving change harden-backup-reliability. Update Purpose after archive.

## Requirements

### Requirement: Site survives an incomplete package
Загрузчик пакета SHALL NOT ронять сайт, если файлы пакета отсутствуют или неполны.

#### Scenario: Нет каталога src
- **WHEN** каталог `src/` пакета удалён
- **THEN** страницы сайта и менеджер открываются, в журнале MODX одна понятная запись

### Requirement: Transport is complete
Сборка SHALL останавливаться, если в transport попал пустой или отличающийся от исходника файл.

#### Scenario: Проверка архива
- **WHEN** архив собран
- **THEN** каждый файл из архива не пуст и совпадает с исходником
