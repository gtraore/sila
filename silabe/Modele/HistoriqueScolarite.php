<?php
    class HistoriqueScolarite {

        private $Id;
        private $IdEleve;
        private $NomEtablissement;
        private $AnneeDebut;
        private $AnneeFin;
        private $Section;
        private $Niveau;

        public static function create() {
            $instance = new self();
            return $instance;
        }

        public function __construct() {

        }

        public function obtenirId() {
            return $this->Id;
        }
        public function obtenirIdEleve() {
            return $this->IdEleve;
        }
        public function obtenirNomEtablissement() {
            return $this->NomEtablissement;
        }
        public function obtenirAnneeDebut() {
            return $this->AnneeDebut;
        }
        public function obtenirAnneeFin() {
            return $this->AnneeFin;
        }
        public function obtenirSection() {
            return $this->Section;
        }
        public function obtenirNiveau() {
            return $this->Niveau;
        }
        public function modifierId($Id) {
            $this->Id = $Id;
            return $this;
        }
        public function modifierIdEleve($IdEleve) {
            $this->IdEleve = $IdEleve;
            return $this;
        }
        public function modifierNomEtablissement($NomEtablissement) {
            $this->NomEtablissement = $NomEtablissement;
            return $this;
        }
        public function modifierAnneeDebut($AnneeDebut) {
            $this->AnneeDebut = $AnneeDebut;
            return $this;
        }
        public function modifierAnneeFin($AnneeFin) {
            $this->AnneeFin = $AnneeFin;
            return $this;
        }
        public function modifierSection($Section) {
            $this->Section = $Section;
            return $this;
        }
        public function modifierNiveau($Niveau) {
            $this->Niveau = $Niveau;
            return $this;
        }
    }
?>
