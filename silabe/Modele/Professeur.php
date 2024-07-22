<?php

	 class Professeur {

		private $Id;
		private $Prenoms;
		private $Nom;
		private $Mobilite;
		private $Discipline;
		private $IdSection;
		private $IdNiveau;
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
		public function obtenirPrenoms() {
			return $this->Prenoms;
		}
		public function obtenirNom() {
			return $this->Nom;
		}
		public function obtenirMobilite() {
			return $this->Mobilite;
		}
		public function obtenirDiscipline() {
			return $this->Discipline;
		}
		public function obtenirIdSection() {
			return $this->IdSection;
		}
		public function obtenirIdNiveau() {
			return $this->IdNiveau;
		}
        public function obtenirStatut() {
            return $this->Statut;
        }
		public function modifierId($Id) {
			$this->Id = $Id;
			return $this;
		}
		public function modifierPrenoms($Prenoms) {
			$this->Prenoms = $Prenoms;
			return $this;
		}
		public function modifierNom($Nom) {
			$this->Nom = $Nom;
			return $this;
		}
		public function modifierMobilite($Mobilite) {
			$this->Mobilite = $Mobilite;
			return $this;
		}
		public function modifierDiscipline($Discipline) {
			$this->Discipline = $Discipline;
			return $this;
		}
		public function modifierIdSection($IdSection) {
			$this->IdSection = $IdSection;
			return $this;
		}
		public function modifierIdNiveau($IdNiveau) {
			$this->IdNiveau = $IdNiveau;
			return $this;
		}
		public function modifierStatut($Statut) {
			$this->Statut = $Statut;
			return $this;
		}
	}
?>
