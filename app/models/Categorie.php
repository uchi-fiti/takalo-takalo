<?php

namespace app\models;

class Categorie  {

    public $id;
    public $nom;
    public $description;
    public $photoPath;

    public function __construct($id = '', $nom = '', $description = '', $photoPath = '') {
        $this->id = (string)$id;
        $this->nom = (string)$nom;
        $this->description = (string)$description;
        $this->photoPath = (string)$photoPath;
    }

    public static function fromArray(array $data) {
        $photo = $data['photoPath'] ?? $data['photo_path'] ?? $data['photo'] ?? '';
        return new self($data['id'] ?? '', $data['nom'] ?? '', $data['description'] ?? '', $photo);
    }

    public function toArray() {
        return [
            'id' => $this->id,
            'nom' => $this->nom,
            'description' => $this->description,
            'photoPath' => $this->photoPath,
        ];
    }

    // public function jsonSerialize() {
    //     return $this->toArray();
    // }
}
