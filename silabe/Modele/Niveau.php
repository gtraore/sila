<?php
    class Niveau {

        private $Id;
        private $Nom;
        private $Description;
        private $IdSection;
        private $Statut;

        public static function create() {
            $instance = new self();
            return $instance;
        }

        public function __construct() {

        }

        public function obtenirId() {
            return $this->Id;
        }
        public function obtenirNom() {
            return $this->Nom;
        }
        public function obtenirDescription() {
            return $this->Description;
        }
        public function obtenirIdSection() {
            return $this->IdSection;
        }
        public function obtenirStatut() {
            return $this->Statut;
        }
        public function modifierId($Id) {
            $this->Id = $Id;
            return $this;
        }
        public function modifierNom($Nom) {
            $this->Nom = $Nom;
            return $this;
        }
        public function modifierDescription($Description) {
            $this->Description = $Description;
            return $this;
        }
        public function modifierIdSection($IdSection) {
            $this->IdSection = $IdSection;
            return $this;
        }
        public function modifierStatut($Statut) {
            $this->Statut = $Statut;
            return $this;
        }
    }
?>
