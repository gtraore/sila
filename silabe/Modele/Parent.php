<?php
    class ParentDEleve {
		
        private $Id;
        private $Nom;
        private $Prenoms;
        private $Nationalite;
        private $Profession;
        private $Adresse;
        private $TelephonePortable;
        private $TelephoneFixe;
        private $Email;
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
        public function obtenirPrenoms() {
            return $this->Prenoms;
        }
        public function obtenirNationalite() {
            return $this->Nationalite;
        }
        public function obtenirProfession() {
            return $this->Profession;
        }
        public function obtenirAdresse() {
            return $this->Adresse;
        }
        public function obtenirTelephonePortable() {
            return $this->TelephonePortable;
        }
        public function obtenirTelephoneFixe() {
            return $this->TelephoneFixe;
        }
        public function obtenirEmail() {
            return $this->Email;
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
        public function modifierPrenoms($Prenoms) {
            $this->Prenoms = $Prenoms;
            return $this;
        }
        public function modifierNationalite($Nationalite) {
            $this->Nationalite = $Nationalite;
            return $this;
        }
        public function modifierProfession($Profession) {
            $this->Profession = $Profession;
            return $this;
        }
        public function modifierAdresse($Adresse) {
            $this->Adresse = $Adresse;
            return $this;
        }
        public function modifierTelephonePortable($TelephonePortable) {
            $this->TelephonePortable = $TelephonePortable;
            return $this;
        }
        public function modifierTelephoneFixe($TelephoneFixe) {
            $this->TelephoneFixe = $TelephoneFixe;
            return $this;
        }
        public function modifierEmail($Email) {
            $this->Email = $Email;
            return $this;
        }
        public function modifierStatut($Statut) {
            $this->Statut = $Statut;
            return $this;
        }
    }
?>
