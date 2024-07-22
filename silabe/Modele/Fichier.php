<?php
    class Fichier {

        private $Id;
        private $Nom;
        private $Description;
        private $IdDossier;
        private $Type;
        private $Lien;
        private $Statut;
        private $DerniereModification;
        private $DateCreation;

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
		public function obtenirIdDossier() {
			return $this->IdDossier;
		}
		public function obtenirType() {
			return $this->Type;
		}
		public function obtenirLien() {
			return $this->Lien;
		}
		public function obtenirStatut() {
			return $this->Statut;
		}
		public function obtenirDerniereModification() {
			return $this->DerniereModification;
		}
		public function obtenirDateCreation() {
			return $this->DateCreation;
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
		public function modifierIdDossier($IdDossier) {
			$this->IdDossier = $IdDossier;
            return $this;
		}
		public function modifierType($Type) {
			$this->Type = $Type;
            return $this;
		}
		public function modifierLien($Lien) {
			$this->Lien = $Lien;
            return $this;
		}
		public function modifierStatut($Statut) {
			$this->Statut = $Statut;
            return $this;
		}
		public function modifierDerniereModification($DerniereModification) {
			$this->DerniereModification = $DerniereModification;
            return $this;
		}
		public function modifierDateCreation($DateCreation) {
			$this->DateCreation = $DateCreation;
            return $this;
		}
    }
?>
