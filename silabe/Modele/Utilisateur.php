<?php
	class Utilisateur {
		
		private $Id;
		private $Nom;
		private $Prenom;
		private $Type;
		private $Email;
		private $MotDePasse;
		private $Statut;
		
		public function __construct($Id, $Nom, $Prenom, $Type, $Email, $MotDePasse, $Statut) {
			$this->Id = $Id;
			$this->Nom = $Nom;
			$this->Prenom = $Prenom;
			$this->Type = $Type;
			$this->Email = $Email;
			$this->MotDePasse = $MotDePasse;
			$this->Statut = $Statut;
		}
		
		public function obtenirId() {
			return $this->Id;
		}
		public function obtenirNom() {
			return $this->Nom;
		}
		public function obtenirPrenom() {
			return $this->Prenom;
		}
		public function obtenirType() {
			return $this->Type;
		}
		public function obtenirEmail() {
			return $this->Email;
		}
		public function obtenirMotDePasse() {
			return $this->MotDePasse;
		}
		public function obtenirStatut() {
			return $this->Statut;
		}
		
		public function modifierId($Id) {
			$this->Id = $Id;
		}
		public function modifierNom($Nom) {
			$this->Nom = $Nom;
		}
		public function modifierPrenom($Prenom) {
			$this->Prenom = $Prenom;
		}
		public function modifierType($Type) {
			$this->Type = $Type;
		}
		public function modifierEmail($Email) {
			$this->Email = $Email;
		}
		public function modifierMotDePasse($MotDePasse) {
			$this->MotDePasse = $MotDePasse;
		}
		public function modifierStatut($Statut) {
			$this->Statut = $Statut;
		}
	}
?>
