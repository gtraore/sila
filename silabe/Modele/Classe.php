<?php
    class Classe {

		private $Id;
		private $Nom;
		private $Description;
		private $IdAnneeScolaire;
		private $IdNiveau;
		private $Capacite;
		private $IdProfesseur;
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
        public function obtenirIdAnneeScolaire() {
            return $this->IdAnneeScolaire;
        }
        public function obtenirIdNiveau() {
            return $this->IdNiveau;
        }
        public function obtenirCapacite() {
            return $this->Capacite;
        }
        public function obtenirIdProfesseur() {
            return $this->IdProfesseur;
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
        public function modifierIdAnneeScolaire($IdAnneeScolaire) {
            $this->IdAnneeScolaire = $IdAnneeScolaire;
            return $this;
        }
        public function modifierIdNiveau($IdNiveau) {
            $this->IdNiveau = $IdNiveau;
            return $this;
        }
        public function modifierCapacite($Capacite) {
            $this->Capacite = $Capacite;
            return $this;
        }
        public function modifierIdProfesseur($IdProfesseur) {
            $this->IdProfesseur = $IdProfesseur;
            return $this;
        }
        public function modifierStatut($Statut) {
            $this->Statut = $Statut;
            return $this;
        }
    }
?>
