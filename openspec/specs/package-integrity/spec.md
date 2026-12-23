# package-integrity Specification

## Purpose
Полнота transport-архива и работа сайта при неполном пакете.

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
