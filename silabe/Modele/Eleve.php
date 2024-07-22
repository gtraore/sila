<?php
	class Eleve {

        private $Id;
        private $Matricule;
        private $Nom;
        private $Prenoms;
        private $Sexe;
        private $DateNaissance;
        private $LieuNaissance;
        private $Nationalite;
        private $IdNiveau;
        private $ClasseActuelle;
        private $Statut;
        private $NomPrenomsContactUrgence;
        private $TelephoneContactUrgence;
        private $Montant;
        private $Reduction;
        private $VilleNaissance;
        private $ReductionBoursiere;
        private $SecondeNationalite;
        private $StatutNational;
        private $RessortissantUE;
        private $RepriseNiveau;
        private $Email;
        private $TelephonesParents;

        public static function create() {
            $instance = new self();
            return $instance;
        }

        public function __construct() {

        }

        public function obtenirId() {
            return $this->Id;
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
        public function obtenirSexe() {
            return $this->Sexe;
        }
        public function obtenirDateNaissance() {
            return $this->DateNaissance;
        }
        public function obtenirLieuNaissance() {
            return $this->LieuNaissance;
        }
        public function obtenirNationalite() {
            return $this->Nationalite;
        }
        public function obtenirIdNiveau() {
            return $this->IdNiveau;
        }
        public function obtenirClasseActuelle() {
            return $this->ClasseActuelle;
        }
        public function obtenirStatut() {
            return $this->Statut;
        }
        public function obtenirNomPrenomsContactUrgence() {
            return $this->NomPrenomsContactUrgence;
        }
        public function obtenirTelephoneContactUrgence() {
            return $this->TelephoneContactUrgence;
        }
        public function obtenirMontant() {
            return $this->Montant;
        }
        public function obtenirReduction() {
            return $this->Reduction;
        }
        public function obtenirVilleNaissance() {
            return $this->VilleNaissance;
        }
        public function obtenirReductionBoursiere() {
            return $this->ReductionBoursiere;
        }
        public function obtenirSecondeNationalite() {
            return $this->SecondeNationalite;
        }
        public function obtenirStatutNational() {
            return $this->StatutNational;
        }
        public function obtenirRessortissantUE() {
            return $this->RessortissantUE;
        }
        public function obtenirRepriseNiveau() {
            return $this->RepriseNiveau;
        }
        public function obtenirEmail() {
            return $this->Email;
        }
        public function obtenirTelephonesParents() {
            return $this->TelephonesParents;
        }
        
        public function modifierId($Id) {
            $this->Id = $Id;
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
        public function modifierSexe($Sexe) {
            $this->Sexe = $Sexe;
            return $this;
        }
        public function modifierDateNaissance($DateNaissance) {
            $this->DateNaissance = $DateNaissance;
            return $this;
        }
        public function modifierLieuNaissance($LieuNaissance) {
            $this->LieuNaissance = $LieuNaissance;
            return $this;
        }
        public function modifierNationalite($Nationalite) {
            $this->Nationalite = $Nationalite;
            return $this;
        }
        public function modifierIdNiveau($IdNiveau) {
            $this->IdNiveau = $IdNiveau;
            return $this;
        }
        public function modifierClasseActuelle($ClasseActuelle) {
            $this->ClasseActuelle = $ClasseActuelle;
            return $this;
        }
        public function modifierStatut($Statut) {
            $this->Statut = $Statut;
            return $this;
        }
        public function modifierNomPrenomsContactUrgence($NomPrenomsContactUrgence) {
            $this->NomPrenomsContactUrgence = $NomPrenomsContactUrgence;
            return $this;
        }
        public function modifierTelephoneContactUrgence($TelephoneContactUrgence) {
            $this->TelephoneContactUrgence = $TelephoneContactUrgence;
            return $this;
        }
        public function modifierMontant($Montant) {
            $this->Montant = $Montant;
            return $this;
        }
        public function modifierReduction($Reduction) {
            $this->Reduction = $Reduction;
            return $this;
        }
        public function modifierVilleNaissance($VilleNaissance) {
            $this->VilleNaissance = $VilleNaissance;
            return $this;
        }
        public function modifierReductionBoursiere($ReductionBoursiere) {
            $this->ReductionBoursiere = $ReductionBoursiere;
            return $this;
        }
        public function modifierSecondeNationalite($SecondeNationalite) {
            $this->SecondeNationalite = $SecondeNationalite;
            return $this;
        }
        public function modifierStatutNational($StatutNational) {
            $this->StatutNational = $StatutNational;
            return $this;
        }
        public function modifierRessortissantUE($RessortissantUE) {
            $this->RessortissantUE = $RessortissantUE;
            return $this;
        }
        public function modifierRepriseNiveau($RepriseNiveau) {
            $this->RepriseNiveau = $RepriseNiveau;
            return $this;
        }
        public function modifierEmail($Email) {
            $this->Email = $Email;
            return $this;
        }
        public function modifierTelephonesParents($TelephonesParents) {
            $this->TelephonesParents = $TelephonesParents;
            return $this;
        }
    }
?>
