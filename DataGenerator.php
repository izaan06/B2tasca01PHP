<?php
use Classes\Biblioteca;
use Classes\Llibre;
use Classes\Revista;
use Classes\DVD;
use Classes\Usuari;
use Exceptions\EmailInvalidException;

function generarDades(Biblioteca $biblioteca): array {

    $errors = [];

    // Solo generar si la biblioteca no tiene materiales
    if (empty($biblioteca->getMaterials())) {

        // Crear materials
        $llibres = [
            new Llibre(1, "1984", "George Orwell", 1949, 328),
            new Llibre(2, "El Quijote", "Miguel de Cervantes", 1605, 863),
            new Llibre(3, "Harry Potter i la pedra filosofal", "J.K. Rowling", 1997, 223),
            new Llibre(4, "Cien años de soledad", "Gabriel García Márquez", 1967, 417),
            new Llibre(5, "Don Juan Tenorio", "José Zorrilla", 1844, 154)
        ];

        $revistes = [
            new Revista(6, "National Geographic", "Diversos autors", 2023, 12),
            new Revista(7, "Science", "Diversos autors", 2024, 5),
            new Revista(8, "Time", "Diversos autors", 2023, 48)
        ];

        $dvds = [
            new DVD(9, "Matrix", "Wachowski", 1999, 136),
            new DVD(10, "Inception", "Christopher Nolan", 2010, 148),
            new DVD(11, "Avatar", "James Cameron", 2009, 162),
            new DVD(12, "The Godfather", "Francis Ford Coppola", 1972, 175)
        ];

        foreach (array_merge($llibres, $revistes, $dvds) as $m) {
            $biblioteca->afegirMaterial($m);
        }

        // Crear usuaris
        $usuarisDades = [
            ["Anna", "anna@example.com"],
            ["Joan", "joan@example.com"],
            ["Maria", "maria@example.com"],
            ["Pere", "pere@correu-invalid"],
            ["Laura", "laura@example.com"],
            ["Marc", "marc@example.com"],
            ["Sofia", "sofia@example.com"]
        ];

        foreach ($usuarisDades as [$nom, $email]) {
            if (!$biblioteca->cercarUsuari($nom)) {
                try {
                    $usuari = new Usuari($nom, $email);
                    $biblioteca->afegirUsuari($usuari);
                } catch (EmailInvalidException $e) {
                    $errors[] = $e->getMessage();
                }
            }
        }

        // Préstecs de prova
        $usuaris = $biblioteca->getUsuaris();
        $materials = $biblioteca->getMaterials();

        if (isset($usuaris[0], $materials[0]) && $materials[0]->isDisponible()) {
            $biblioteca->prestarMaterial($materials[0]->getId(), $usuaris[0]->getNom());
        }
        if (isset($usuaris[1], $materials[1]) && $materials[1]->isDisponible()) {
            $biblioteca->prestarMaterial($materials[1]->getId(), $usuaris[1]->getNom());
        }
        if (isset($usuaris[2], $materials[3]) && $materials[3]->isDisponible()) {
            $biblioteca->prestarMaterial($materials[3]->getId(), $usuaris[2]->getNom());
        }

        // Reserves de prova
        foreach ($materials as $m) {
            if ($m instanceof DVD && isset($usuaris[3])) {
                $m->reservar($usuaris[3]->getNom());
                break;
            }
        }
        foreach ($materials as $m) {
            if ($m instanceof Llibre && isset($usuaris[4])) {
                $m->reservar($usuaris[4]->getNom());
                break;
            }
        }
    }

    return $errors;
}
