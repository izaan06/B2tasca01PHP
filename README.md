# 📚 Sistema de Gestió de Biblioteca Digital

Mòdul: **M0613-B2 - PHP OOP**

Aquest projecte implementa un sistema complet de gestió de biblioteca digital utilitzant **PHP orientat a objectes** amb característiques avançades com classes abstractes, herència, interfaces, traits, mètodes màgics, gestió d’excepcions i autoloading PSR-4.

---

## 🎯 Objectius del projecte

- Desenvolupar una biblioteca digital amb **Materials** (Llibres, Revistes, DVDs) i **Usuaris**.
- Gestionar **préstecs** i **reserves** amb control de disponibilitat.
- Implementar **auditoria d’accions** i **estadístiques** del sistema.
- Aplicar **POO avançada** amb:
  - Classes abstractes i herència
  - Interfaces i traits
  - Typed properties, union types i nullable types
  - Mètodes màgics i serialització
  - Gestió d’excepcions personalitzades
  - Autoloading PSR-4

---

## 📁 Estructura de fitxers

biblioteca/
├── classes/
│ ├── Material.php
│ ├── Llibre.php
│ ├── Revista.php
│ ├── DVD.php
│ ├── Biblioteca.php
│ ├── Usuari.php
│ └── Prestec.php
├── interfaces/
│ └── Reservable.php
├── traits/
│ └── Auditoria.php
├── exceptions/
│ ├── MaterialNoDisponibleException.php
│ ├── UsuariNoTrobatException.php
│ ├── EmailInvalidException.php
│ └── MaterialJaPrestatException.php
├── autoload.php
├── DataGenerator.php
├── index.php
└── README.md
└── reset.php

---

## 🔧 Requisits tècnics

- **PHP 8** o superior.
- **Typed properties**, **union types**, **nullable types**.
- **Promoted constructor properties** per simplificar constructors.
- **Autoloading PSR-4** per carregar classes, interfaces, traits i excepcions.
- Validació d’**emails**, **gestió de préstecs i retorns**, **reserves**.
- Implementació d’**excepcions personalitzades** per control d’errors.

---

## ⚙️ Funcionalitats

### Gestió de materials

- Afegir i eliminar materials (Llibres, Revistes, DVDs).
- Llistar materials disponibles, prestats i filtrats per tipus.
- Cercar materials per títol, autor o ID.
- Calcular multes segons tipus de material i dies de retard.

### Gestió d’usuaris

- Afegir usuaris amb validació d’email.
- Mostrar perfil d’usuari i préstecs actius.
- Serialitzar i deserialitzar usuaris amb mètodes màgics.

### Préstecs i retorns

- Prestar materials a usuaris amb control de disponibilitat.
- Retornar materials i calcular dies de retard i multa.
- Generar excepcions personalitzades per errors en préstecs.

### Reserves

- Reservar Llibres i DVDs només si no estan ja reservats.
- Cancel·lar reserves i consultar usuari que té la reserva.

### Auditoria

- Registrar totes les accions (`prestat`, `retornat`, `reservat`, `reserva_cancel·lada`) amb timestamp.
- Consultar historial complet o per usuari.

### Estadístiques

- Total de materials, disponibles, prestats.
- Quantitat de materials per tipus.

---

## 🌐 Interfície Web

### Navegació principal:

- `index.php` → Dashboard principal
- `index.php?page=materials` → Llistat complet de materials
- `index.php?page=materials&type=llibre|dvd|revista` → Filtrar per tipus
- `index.php?page=material&id=X` → Detall d’un material
- `index.php?page=usuaris` → Llistat d’usuaris
- `index.php?page=usuari&id=X` → Perfil d’usuari amb préstecs actius
- `index.php?page=prestecs` → Llistat de préstecs actius
- `index.php?page=prestec&material_id=X&usuari_id=Y` → Realitzar préstec
- `index.php?page=retorn&material_id=X` → Retornar material
- `index.php?page=reserva&material_id=X&usuari_id=Y` → Crear reserva
- `index.php?page=reservas` → Llistat de reserves actives
- `index.php?page=estadistiques` → Dashboard amb estadístiques
- `index.php?page=auditoria` → Historial d’accions

---

## 📝 Autoloading

S’utilitza un **autoloading PSR-4** amb `spl_autoload_register` per carregar automàticament:

- Classes (`classes/`)
- Interfaces (`interfaces/`)
- Traits (`traits/`)
- Excepcions (`exceptions/`)

---

## 🚨 Gestió d’excepcions

Exemples d’excepcions personalitzades:

- `MaterialNoDisponibleException`
- `UsuariNoTrobatException`
- `EmailInvalidException`
- `MaterialJaPrestatException`

Totes són **extensió de `Exception`** i permeten **try/catch** per controlar errors de manera segura.

---

## 💻 Demostracions incloses

- Creació de materials i usuaris amb **DataGenerator.php**
- Préstecs i reserves amb validació d’excepcions
- Visualització de l’historial d’auditoria
- Estadístiques del sistema
- Exemple de **mètodes màgics** (`__get`, `__set`, `__call`, `__toString`)
- Serialització i deserialització d’usuaris

---

## ✅ Notes

- Només Llibres i DVDs són **reservables**.
- Revistes no es poden reservar.
- Els materials prestats no es poden prestar de nou fins a retorn.
- Llistats i estadístiques filtren correctament segons disponibilitat i tipus.

---

## 📌 Contacte

Desenvolupat per: **[Izan Sánchez]**  
Mòdul: **M0613-B2 - PHP OOP**  
Data: **2025**
