<?php
	class Personnel {
		
		private $Id;
		private $Nom;
		private $Prenom;
		private $Email;
		private $MotDePasse;
		private $Statut;
		private $IdUtilisateur;
		private $Identifiant;
		private $Acces;
		
		public function __construct($Id, $Nom, $Prenom, $Email, $MotDePasse, $Statut, $IdUtilisateur, $Identifiant, $Acces) {
			$this->Id = $Id;
			$this->Nom = $Nom;
			$this->Prenom = $Prenom;
			$this->Email = $Email;
			$this->MotDePasse = $MotDePasse;
			$this->Statut = $Statut;
			$this->IdUtilisateur = $IdUtilisateur;
			$this->Identifiant = $Identifiant;
			$this->Acces = $Acces;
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
		public function obtenirEmail() {
			return $this->Email;
		}
		public function obtenirMotDePasse() {
			return $this->MotDePasse;
		}
		public function obtenirStatut() {
			return $this->Statut;
		}
		public function obtenirIdUtilisateur() {
			return $this->IdUtilisateur;
		}
		public function obtenirIdentifiant() {
			return $this->Identifiant;
		}
		public function obtenirAcces() {
			return $this->Acces;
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
		public function modifierEmail($Email) {
			$this->Email = $Email;
		}
		public function modifierMotDePasse($MotDePasse) {
			$this->MotDePasse = $MotDePasse;
		}
		public function modifierStatut($Statut) {
			$this->Statut = $Statut;
		}
		public function modifierIdUtilisateur($IdUtilisateur) {
			$this->IdUtilisateur = $IdUtilisateur;
		}
		public function modifierIdentifiant($Identifiant) {
			$this->Identifiant = $Identifiant;
		}
		public function modifierAcces($Acces) {
			$this->Acces = $Acces;
		}
	}
?>
