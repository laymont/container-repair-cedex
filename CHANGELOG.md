# Changelog

All notable changes to the `container-repair-cedex` package will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [0.1.0] - 2026-05-28

### Nuevo
- Estructura base del paquete con arquitectura DDD-Lite
- Value Objects para códigos ISO 9897 (DamageCode, ComponentCode, LocationCode, RepairCode)
- Domain Services para validación de combinaciones Daño-Reparación
- Actions para procesos multi-paso (ValidateRepairEstimate, FormatCedexMessage)
- DTOs para transferencia de datos tipada
- Jerarquía de excepciones (CedexValidationException, InvalidCodeException)
- Repositories para maestros de códigos (JSON inmutables)
- ServiceProvider para Laravel
- Bridge Pattern para integración con shicontstand
- Configuración de Pest para testing
- Compatibilidad con Laravel 11, 12 y 13
- PHP 8.3+ con tipado estricto
