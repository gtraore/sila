<?php
    class Frais {

		private $Id;
		private $Type;
		private $Nom;
		private $Montant;
		private $Frequence;
		private $IdSection;
		private $IdNiveau;
		private $IdAnneeScolaire;
		private $Statut;
		private $IdFacture;
		private $PartParent;
		private $PartAmbassade;
		private $Reliquat;
		private $Surplus;

        public static function create() {
            $instance = new self();
            return $instance;
        }

        public function __construct() {

        }

        public function obtenirId() {
            return $this->Id;
        }
        public function obtenirType() {
            return $this->Type;
        }
        public function obtenirNom() {
            return $this->Nom;
        }
        public function obtenirMontant() {
            return $this->Montant;
        }
        public function obtenirFrequence() {
            return $this->Frequence;
        }
        public function obtenirIdSection() {
            return $this->IdSection;
        }
        public function obtenirIdNiveau() {
            return $this->IdNiveau;
        }
        public function obtenirIdAnneeScolaire() {
            return $this->IdAnneeScolaire;
        }
        public function obtenirStatut() {
            return $this->Statut;
        }
        public function obtenirIdFacture() {
            return $this->IdFacture;
        }
        public function obtenirPartParent() {
            return $this->PartParent;
        }
        public function obtenirPartAmbassade() {
            return $this->PartAmbassade;
        }
        public function obtenirReliquat() {
            return $this->Reliquat;
        }
        public function obtenirSurplus() {
            return $this->Surplus;
        }
	
        public function modifierId($Id) {
            $this->Id = $Id;
            return $this;
        }
        public function modifierType($Type) {
            $this->Type = $Type;
            return $this;
        }
        public function modifierNom($Nom) {
            $this->Nom = $Nom;
            return $this;
        }
        public function modifierMontant($Montant) {
            $this->Montant = $Montant;
            return $this;
        }
        public function modifierFrequence($Frequence) {
            $this->Frequence = $Frequence;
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
        public function modifierIdAnneeScolaire($IdAnneeScolaire) {
            $this->IdAnneeScolaire = $IdAnneeScolaire;
            return $this;
        }
        public function modifierStatut($Statut) {
            $this->Statut = $Statut;
            return $this;
        }
        public function modifierIdFacture($IdFacture) {
            $this->IdFacture = $IdFacture;
            return $this;
        }
        public function modifierPartParent($PartParent) {
            $this->PartParent = $PartParent;
            return $this;
        }
        public function modifierPartAmbassade($PartAmbassade) {
            $this->PartAmbassade = $PartAmbassade;
            return $this;
        }
        public function modifierReliquat($Reliquat) {
            $this->Reliquat = $Reliquat;
            return $this;
        }
        public function modifierSurplus($Surplus) {
            $this->Surplus = $Surplus;
            return $this;
        }
    }
?>
