<?php
    class AnneeScolaire {

        private $Id;
        private $Nom;
        private $DateDebut;
        private $DateFin;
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
        public function obtenirDateDebut() {
            return $this->DateDebut;
        }
        public function obtenirDateFin() {
            return $this->DateFin;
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
        public function modifierDateDebut($DateDebut) {
            $this->DateDebut = $DateDebut;
            return $this;
        }
        public function modifierDateFin($DateFin) {
            $this->DateFin = $DateFin;
            return $this;
        }
        public function modifierStatut($Statut) {
            $this->Statut = $Statut;
            return $this;
        }
    }
?>
