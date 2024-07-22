<?php
    class FicheSante {

        private $Id;
        private $IdEleve;
        private $Poids;
        private $Taille;
        private $ProblemesMedicauxFamille;
        private $DifficultesEnfance;
        private $CrisesPaludisme;
        private $DifficultesParticulieresActuelles;
        private $TraitementMedicalActuel;
        private $MedecineTraditionnelle;
        private $InterventionsChirurgicales;
        private $MaladiesAnterieures;
        private $AllergiesMedicaments;
        private $AllergiesAliments;
        private $AutresAllergies;
        private $VaccinationsEffectuees;
        private $NomCompletMedecin;
        private $AdresseMedecin;
        private $TelephoneMedecin;
        private $EtablissementSoinsSouhaite;

        public static function create() {
            $instance = new self();
            return $instance;
        }

        public function __construct() {

        }
		
        public function obtenirId() {
            return $this->Id;
        }
        public function obtenirIdEleve() {
            return $this->IdEleve;
        }
        public function obtenirPoids() {
            return $this->Poids;
        }
        public function obtenirTaille() {
            return $this->Taille;
        }
        public function obtenirProblemesMedicauxFamille() {
            return $this->ProblemesMedicauxFamille;
        }
        public function obtenirDifficultesEnfance() {
            return $this->DifficultesEnfance;
        }
        public function obtenirCrisesPaludisme() {
            return $this->CrisesPaludisme;
        }
        public function obtenirDifficultesParticulieresActuelles() {
            return $this->DifficultesParticulieresActuelles;
        }
        public function obtenirTraitementMedicalActuel() {
            return $this->TraitementMedicalActuel;
        }
        public function obtenirMedecineTraditionnelle() {
            return $this->MedecineTraditionnelle;
        }
        public function obtenirInterventionsChirurgicales() {
            return $this->InterventionsChirurgicales;
        }
        public function obtenirMaladiesAnterieures() {
            return $this->MaladiesAnterieures;
        }
        public function obtenirAllergiesMedicaments() {
            return $this->AllergiesMedicaments;
        }
        public function obtenirAllergiesAliments() {
            return $this->AllergiesAliments;
        }
        public function obtenirAutresAllergies() {
            return $this->AutresAllergies;
        }
        public function obtenirVaccinationsEffectuees() {
            return $this->VaccinationsEffectuees;
        }
        public function obtenirNomCompletMedecin() {
            return $this->NomCompletMedecin;
        }
        public function obtenirAdresseMedecin() {
            return $this->AdresseMedecin;
        }
        public function obtenirTelephoneMedecin() {
            return $this->TelephoneMedecin;
        }
        public function obtenirEtablissementSoinsSouhaite() {
            return $this->EtablissementSoinsSouhaite;
        }

        public function modifierId($Id) {
            $this->Id = $Id;
            return $this;
        }
        public function modifierIdEleve($IdEleve) {
            $this->IdEleve = $IdEleve;
            return $this;
        }
        public function modifierPoids($Poids) {
            $this->Poids = $Poids;
            return $this;
        }
        public function modifierTaille($Taille) {
            $this->Taille = $Taille;
            return $this;
        }
        public function modifierProblemesMedicauxFamille($ProblemesMedicauxFamille) {
            $this->ProblemesMedicauxFamille = $ProblemesMedicauxFamille;
            return $this;
        }
        public function modifierDifficultesEnfance($DifficultesEnfance) {
            $this->DifficultesEnfance = $DifficultesEnfance;
            return $this;
        }
        public function modifierCrisesPaludisme($CrisesPaludisme) {
            $this->CrisesPaludisme = $CrisesPaludisme;
            return $this;
        }
        public function modifierDifficultesParticulieresActuelles($DifficultesParticulieresActuelles) {
            $this->DifficultesParticulieresActuelles = $DifficultesParticulieresActuelles;
            return $this;
        }
        public function modifierTraitementMedicalActuel($TraitementMedicalActuel) {
            $this->TraitementMedicalActuel = $TraitementMedicalActuel;
            return $this;
        }
        public function modifierMedecineTraditionnelle($MedecineTraditionnelle) {
            $this->MedecineTraditionnelle = $MedecineTraditionnelle;
            return $this;
        }
        public function modifierInterventionsChirurgicales($InterventionsChirurgicales) {
            $this->InterventionsChirurgicales = $InterventionsChirurgicales;
            return $this;
        }
        public function modifierMaladiesAnterieures($MaladiesAnterieures) {
            $this->MaladiesAnterieures = $MaladiesAnterieures;
            return $this;
        }
        public function modifierAllergiesMedicaments($AllergiesMedicaments) {
            $this->AllergiesMedicaments = $AllergiesMedicaments;
            return $this;
        }
        public function modifierAllergiesAliments($AllergiesAliments) {
            $this->AllergiesAliments = $AllergiesAliments;
            return $this;
        }
        public function modifierAutresAllergies($AutresAllergies) {
            $this->AutresAllergies = $AutresAllergies;
            return $this;
        }
        public function modifierVaccinationsEffectuees($VaccinationsEffectuees) {
            $this->VaccinationsEffectuees = $VaccinationsEffectuees;
            return $this;
        }
        public function modifierNomCompletMedecin($NomCompletMedecin) {
            $this->NomCompletMedecin = $NomCompletMedecin;
            return $this;
        }
        public function modifierAdresseMedecin($AdresseMedecin) {
            $this->AdresseMedecin = $AdresseMedecin;
            return $this;
        }
        public function modifierTelephoneMedecin($TelephoneMedecin) {
            $this->TelephoneMedecin = $TelephoneMedecin;
            return $this;
        }
        public function modifierEtablissementSoinsSouhaite($EtablissementSoinsSouhaite) {
            $this->EtablissementSoinsSouhaite = $EtablissementSoinsSouhaite;
            return $this;
        }
    }
?>
