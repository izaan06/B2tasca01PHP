<?php
namespace Classes;

class Biblioteca {
    // Array de materials (Llibre, DVD, Revista)
    private array $materials = [];

    // Array d'usuaris
    private array $usuaris = [];

    // Nom de la biblioteca
    private string $nom;

    // Constructor
    public function __construct(string $nom) {
        $this->nom = $nom;
    }

    public function afegirMaterial(Material $material): void {
        $this->materials[] = $material;
    }

    public function eliminarMaterial(int $id): bool {
        foreach ($this->materials as $index => $material) {
            if ($material->getId() === $id) {
                
                // Si el material está prestado, eliminarlo de la lista del usuario
                if (!$material->isDisponible() && $material->getUsuariPrestat() !== null) {
                    $usuari = $this->cercarUsuari($material->getUsuariPrestat());
                    if ($usuari) {
                        $usuari->eliminarPrestec($id);
                    }
                }
                
                unset($this->materials[$index]);
                $this->materials = array_values($this->materials); // Reindexar el array
                return true;
            }
        }
        return false;
    }

    // Retorna els materials que contenen la cadena al títol (sense diferenciar majúscules/minúscules)
    public function cercarPerTitol(string $titol): array {
        return array_filter($this->materials, fn($m) => stripos($m->getTitol(), $titol) !== false);
    }

    // Retorna els materials que coincideixen amb l'autor (sense diferenciar majúscules/minúscules)
    public function cercarPerAutor(string $autor): array {
        return array_filter($this->materials, fn($m) => stripos($m->getAutor(), $autor) !== false);
    }

    // Retorna un material específic per ID o null si no existeix
    public function cercarPerId(int $id): ?Material {
        foreach ($this->materials as $material) {
            if ($material->getId() === $id) {
                return $material;
            }
        }
        return null;
    }

    // Retorna només els materials disponibles
    public function llistarDisponibles(): array {
        return array_filter($this->materials, fn($m) => $m->isDisponible());
    }

    // Retorna només els materials prestats
    public function llistarPrestat(): array {
        return array_filter($this->materials, fn($m) => !$m->isDisponible());
    }

    // Filtra materials per tipus ("Llibre", "Revista", "DVD")
    public function llistarPerTipus(string $tipus): array {
        return array_filter($this->materials, fn($m) => $m->getTipus() === $tipus);
    }
    
    // Presta un material a un usuari
    public function prestarMaterial(int $materialId, string $nomUsuari): bool {
        foreach ($this->materials as $idx => $material) {
            if ($material->getId() === $materialId) {
                if (!$material->isDisponible()) {
                    throw new \Exceptions\MaterialJaPrestatException($materialId, "El material '{$material->getTitol()}' ja està prestat.");
                }

                $material->prestar($nomUsuari);
                $material->setUsuariPrestat($nomUsuari);

                // Actualizamos directamente en el array
                $this->materials[$idx] = $material;

                // Ahora agregamos el material al usuario
                foreach ($this->usuaris as $uIdx => $usuari) {
                    if ($usuari->getNom() === $nomUsuari) {
                        $usuari->afegirPrestec($material);
                        $this->usuaris[$uIdx] = $usuari;
                        break;
                    }
                }

                return true;
            }
        }
        return false;
    }


    public function retornarMaterial(int $materialId): bool {
        $material = $this->cercarPerId($materialId);

        if (!$material || $material->isDisponible()) {
            return false; 
        }

        $usuariNom = $material->getUsuariPrestat();

        // Retornar el material
        $material->retornar();
        $material->setUsuariPrestat(null);

        // Eliminar préstamo del usuario
        if ($usuariNom) {
            $usuari = $this->cercarUsuari($usuariNom);
            if ($usuari) {
                $usuari->eliminarPrestec($materialId);
            }
        }

        return true;
    }

    public function afegirUsuari(Usuari $usuari): void {
        $this->usuaris[] = $usuari;
    }
    
    // Cerca un usuari pel seu nom i el retorna; si no existeix retorna null
    public function cercarUsuari(string $nom): ?Usuari {
        foreach ($this->usuaris as $usuari) {
            if ($usuari->getNom() === $nom) {
                return $usuari;
            }
        }
        return null;
    }

    public function __call($name, $arguments) {
        // Si el mètode comença per "get"
        if (strpos($name, 'get') === 0) {
            $tipus = substr($name, 3); // Extreiem el tipus: getLlibres → Llibres

            // Convertim a singular
            $tipusSingular = rtrim($tipus, 's');
            
            // Afegim espai de noms si cal
            $classe = "\\Materials\\" . $tipusSingular;
            
            // Retornem només materials del tipus indicat
            return array_filter($this->materials, fn($m) => $m instanceof $classe);
        }
        throw new \BadMethodCallException("El mètode $name no existeix.");
    }

    public function obternirEstadistiques(): array {
        $total = count($this->materials);

        // Materials disponibles i prestats
        $disponibles = count(array_filter($this->materials, fn($m) => $m->isDisponible()));
        $prestats = $total - $disponibles;

        // Materials per tipus (Llibre, Revista, DVD)
        $perTipus = [];

        foreach ($this->materials as $m) {
            $nomClasse = (new \ReflectionClass($m))->getShortName(); // ex: Llibre
            if (!isset($perTipus[$nomClasse])) {
                $perTipus[$nomClasse] = 0;
            }
            $perTipus[$nomClasse]++;
        }

        return [
            'total' => $total,
            'disponibles' => $disponibles,
            'prestats' => $prestats,
            'per_tipus' => $perTipus
        ];
    }

    public function cercarUsuariPerId(int $id): ?Usuari {
        return $this->usuaris[$id] ?? null;
    }

    public function getMaterials(): array {
        return $this->materials;
    }

    public function getUsuaris(): array {
        return $this->usuaris;
    }

    public function getNom(): string {
        return $this->nom;
    }

    public function resetMaterials(): void {
        $this->materials = []; // Vacía todos los materiales
    }

}