<?php

	 class Encaissement {

		private $Id;
		private $IdFacture;
		private $Montant;
		private $TypePaiement;
		private $Apparie;
		private $ReferenceExterne;
		private $DateReference;
		private $NumeroAnnee;
        private $Statut;
        private $Matricule;
        private $Nom;
        private $Prenoms;


		public static function create() {
			$instance = new self();
			return $instance;
		}

		public function __construct() {

		}

		public function obtenirId() {
			return $this->Id;
		}
		public function obtenirIdFacture() {
			return $this->IdFacture;
		}
		public function obtenirMontant() {
			return $this->Montant;
		}
		public function obtenirTypePaiement() {
			return $this->TypePaiement;
		}
		public function obtenirApparie() {
			return $this->Apparie;
		}
		public function obtenirReferenceExterne() {
			return $this->ReferenceExterne;
		}
		public function obtenirDateReference() {
			return $this->DateReference;
		}
		public function obtenirNumeroAnnee() {
			return $this->NumeroAnnee;
		}
        public function obtenirStatut() {
            return $this->Statut;
        }
        public function obtenirMatricule() {
            return $this->Matricule;
        }
        public function obtenirNom() {
            return $this->Nom;
        }
        public function obtenirPrenoms() {
            return $this->Prenoms;
        }
		public function modifierId($Id) {
			$this->Id = $Id;
			return $this;
		}
		public function modifierIdFacture($IdFacture) {
			$this->IdFacture = $IdFacture;
			return $this;
		}
		public function modifierMontant($Montant) {
			$this->Montant = $Montant;
			return $this;
		}
		public function modifierTypePaiement($TypePaiement) {
			$this->TypePaiement = $TypePaiement;
			return $this;
		}
		public function modifierApparie($Apparie) {
			$this->Apparie = $Apparie;
			return $this;
		}
		public function modifierReferenceExterne($ReferenceExterne) {
			$this->ReferenceExterne = $ReferenceExterne;
			return $this;
		}
		public function modifierDateReference($DateReference) {
			$this->DateReference = $DateReference;
			return $this;
		}
		public function modifierNumeroAnnee($NumeroAnnee) {
			$this->NumeroAnnee = $NumeroAnnee;
			return $this;
		}
		public function modifierStatut($Statut) {
			$this->Statut = $Statut;
			return $this;
		}
		public function modifierMatricule($Matricule) {
			$this->Matricule = $Matricule;
			return $this;
		}
		public function modifierNom($Nom) {
			$this->Nom = $Nom;
			return $this;
		}
		public function modifierPrenoms($Prenoms) {
			$this->Prenoms = $Prenoms;
			return $this;
		}
	}
?>
