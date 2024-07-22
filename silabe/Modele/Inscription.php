<?php
    class Inscription {

        private $IdEleve;
        private $IdClasse;
        private $Statut;

        public static function create() {
            $instance = new self();
            return $instance;
        }

        public function __construct() {

        }

        public function obtenirIdEleve() {
            return $this->IdEleve;
        }
        public function obtenirIdClasse() {
            return $this->IdClasse;
        }
        public function obtenirStatut() {
            return $this->Statut;
        }
        public function modifierIdEleve($IdEleve) {
            $this->IdEleve = $IdEleve;
            return $this;
        }
        public function modifierIdClasse($IdClasse) {
            $this->IdClasse = $IdClasse;
            return $this;
        }
        public function modifierStatut($Statut) {
            $this->Statut = $Statut;
            return $this;
        }
    }
?>
