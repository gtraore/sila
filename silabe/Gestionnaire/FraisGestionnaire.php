<?php   
    class FraisGestionnaire {

        private $fraisConnexion;

        public function __construct() {
            $this->fraisConnexion = new FraisConnexion();
        }

        public function __destruct() {
            $this->fraisConnexion = null;
        }

        public function existeFraisGeneral($type, $frequence, $section, $anneeScolaire) {
            if($type == "autre"){
                return false;
            }
            else{
                return $this->fraisConnexion->existeFraisGeneral($type, $frequence, $section, $anneeScolaire);
            }
        }

        public function existeFraisSpecifique($type, $frequence, $section, $niveau, $anneeScolaire) {
            if($type == "autre"){
                return false;
            }
            else{
                return $this->fraisConnexion->existeFraisSpecifique($type, $frequence, $section, $niveau, $anneeScolaire);
            }
        }

        public function existeAutreFraisGeneral($type, $frequence, $section, $anneeScolaire, $id) {
            if($type == "autre"){
                return false;
            }
            else{
                return $this->fraisConnexion->existeAutreFraisGeneral($type, $frequence, $section, $anneeScolaire, $id);
            }
        }

        public function existeAutreFraisSpecifique($type, $frequence, $section, $niveau, $anneeScolaire, $id) {
            if($type == "autre"){
                return false;
            }
            else{
                return $this->fraisConnexion->existeAutreFraisSpecifique($type, $frequence, $section, $niveau, $anneeScolaire, $id);
            }
        }
        
        public function creerFrais($frais) {
            return $this->fraisConnexion->ajouterFrais($frais);
        }
        
        public function obtenirFrais($Id) {
            return $this->fraisConnexion->obtenirFraisParId($Id);
        }
        
        public function modifierFrais($frais) {
            return $this->fraisConnexion->modifierFrais($frais);
        }

        public function obtenirListeFrais() {
            return $this->fraisConnexion->obtenirFraisListe();
        }

        public function obtenirListeInactifFrais() {
            return $this->fraisConnexion->obtenirFraisInactifListe();
        }

        public function obtenirListeFraisPourSelection() {
            return $this->fraisConnexion->obtenirListeFraisPourSelection();
        }

        public function obtenirFraisPourEleve($idFrais, $idEleve) {
            return $this->fraisConnexion->obtenirFraisPourEleve($idFrais, $idEleve);
        }
        
        public function obtenirListeFraisParEleve($idEleve, $idAnneeScolaire) {
            return $this->fraisConnexion->obtenirListeFraisParEleve($idEleve, $idAnneeScolaire);
        }
		
        public function obtenirNombreFraisFiltre($critere) {
            return $this->fraisConnexion->obtenirNombreFraisFiltre($critere);
        }

        public function obtenirListeFraisFiltre($critere) {
            return $this->fraisConnexion->obtenirListeFraisFiltre($critere);
        }

        public function obtenirFactureTotalParEleve($idEleve) {
            return $this->fraisConnexion->obtenirFactureTotalParEleve($idEleve);
        }

        public function reglerToutesLesFactures($idEleve) {
            return $this->fraisConnexion->reglerToutesLesFactures($idEleve);
        }

        public function encaisserPlusieursFrais($idEleve, $idsFrais, $montant, $typePaiement, $referenceExterne, $dateReference) {
            return $this->fraisConnexion->encaisserPlusieursFrais($idEleve, $idsFrais, $montant, $typePaiement, $referenceExterne, $dateReference);
        }

        public function repartirCreditSurReliquat($idEleve) {
            return $this->fraisConnexion->repartirCreditSurReliquat($idEleve);
        }

        public function encaisserFrais($idFacture, $montant, $typePaiement, $referenceExterne, $dateReference) {
            return $this->fraisConnexion->encaisserFrais($idFacture, $montant, $typePaiement, $referenceExterne, $dateReference);
        }

        public function rembourserFrais($idFacture, $montant) {
            return $this->fraisConnexion->rembourserFrais($idFacture, $montant);
        }

        public function modifierEncaissementFrais($montant, $typePaiement, $referenceExterne, $dateReference, $id) {
            return $this->fraisConnexion->modifierEncaissementFrais($montant, $typePaiement, $referenceExterne, $dateReference, $id);
        }

        public function modifierRemboursementFrais($montant, $id) {
            return $this->fraisConnexion->modifierRemboursementFrais($montant, $id);
        }

        public function obtenirListeTransactionsParEleve($idEleve, $idAnneeScolaire) {
            return $this->fraisConnexion->obtenirListeTransactionsParEleve($idEleve, $idAnneeScolaire);
        }

        public function obtenirListeImpayesParSection($idAnneeScolaire, $idSection) {
            return $this->fraisConnexion->obtenirListeImpayesParSection($idAnneeScolaire, $idSection);
        }

        public function obtenirListeImpayesParNiveau($idAnneeScolaire, $idNiveau, $idSection) {
            return $this->fraisConnexion->obtenirListeImpayesParNiveau($idAnneeScolaire, $idNiveau, $idSection);
        }

        public function obtenirListePayesParSection($idAnneeScolaire, $idSection) {
            return $this->fraisConnexion->obtenirListePayesParSection($idAnneeScolaire, $idSection);
        }

        public function obtenirListePayesParNiveau($idAnneeScolaire, $idNiveau, $idSection) {
            return $this->fraisConnexion->obtenirListePayesParNiveau($idAnneeScolaire, $idNiveau, $idSection);
        }

        public function obtenirListeSurplusParSection($idAnneeScolaire, $idSection) {
            return $this->fraisConnexion->obtenirListeSurplusParSection($idAnneeScolaire, $idSection);
        }

        public function obtenirListeSurplusParNiveau($idAnneeScolaire, $idNiveau, $idSection) {
            return $this->fraisConnexion->obtenirListeSurplusParNiveau($idAnneeScolaire, $idNiveau, $idSection);
        }

        public function obtenirNombreImpayesParSection($idAnneeScolaire, $idSection) {
            return $this->fraisConnexion->obtenirNombreImpayesParSection($idAnneeScolaire, $idSection);
        }

        public function obtenirNombreImpayesParNiveau($idAnneeScolaire, $idNiveau, $idSection) {
            return $this->fraisConnexion->obtenirNombreImpayesParNiveau($idAnneeScolaire, $idNiveau, $idSection);
        }

        public function obtenirNombrePayesParSection($idAnneeScolaire, $idSection) {
            return $this->fraisConnexion->obtenirNombrePayesParSection($idAnneeScolaire, $idSection);
        }

        public function obtenirNombrePayesParNiveau($idAnneeScolaire, $idNiveau, $idSection) {
            return $this->fraisConnexion->obtenirNombrePayesParNiveau($idAnneeScolaire, $idNiveau, $idSection);
        }

        public function obtenirNombreSurplusParSection($idAnneeScolaire, $idSection) {
            return $this->fraisConnexion->obtenirNombreSurplusParSection($idAnneeScolaire, $idSection);
        }

        public function obtenirNombreSurplusParNiveau($idAnneeScolaire, $idNiveau, $idSection) {
            return $this->fraisConnexion->obtenirNombreSurplusParNiveau($idAnneeScolaire, $idNiveau, $idSection);
        }

        public function obtenirEtatFinancier($critere) {
            return $this->fraisConnexion->obtenirEtatFinancier($critere);
        }

        public function obtenirListeFraisParSection($idSection) {
            return $this->fraisConnexion->obtenirListeFraisParSection($idSection);
        }

        public function obtenirListeFraisParNiveau($idNiveau, $idSection) {
            return $this->fraisConnexion->obtenirListeFraisParNiveau($idNiveau, $idSection);
        }

        public function initialiserAnneeScolaire($idAnneeScolaire) {
            return $this->fraisConnexion->initialiserAnneeScolaire($idAnneeScolaire);
        }

        public function abonnerEleveNouvelleAnnee($idEleve, $reductionBoursiere, $idNiveau, $idSection, $idAnneeScolaire, $statutEleve, $nomSection, $nomNiveau) {
            return $this->fraisConnexion->abonnerEleveNouvelleAnnee($idEleve, $reductionBoursiere, $idNiveau, $idSection, $idAnneeScolaire, $statutEleve, $nomSection, $nomNiveau);
        }

        public function obtenirMontantTotalRecu($idFacture) {
            return $this->fraisConnexion->obtenirMontantTotalRecu($idFacture);
        }

        public function obtenirDernierPaiementRecu($idFacture) {
            return $this->fraisConnexion->obtenirDernierPaiementRecu($idFacture);
        }

        public function obtenirDateDePaiementRecu($idFacture) {
            return $this->fraisConnexion->obtenirDateDePaiementRecu($idFacture);
        }

        public function obtenirFacturesNonComptabilisees($idAnneeScolaire) {
            return $this->fraisConnexion->obtenirFacturesNonComptabilisees($idAnneeScolaire);
        }
        
        public function corrigerListeEncaissementsNonComptbilises() {
            return $this->fraisConnexion->corrigerListeEncaissementsNonComptbilises() && $this->fraisConnexion->corrigerListeEncaissementsNonRepartis() && $this->fraisConnexion->verifierListeEntiereEncaissementsNonComptbilises();
        }

        public function endsWith($haystack, $needle)
        {
            $length = strlen($needle);
            if ($length == 0) {
                return true;
            }

            return (substr($haystack, -$length) === $needle);
        }
    }
?>
