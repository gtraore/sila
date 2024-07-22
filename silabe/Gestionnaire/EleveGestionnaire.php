<?php   
    class EleveGestionnaire {

        private $eleveConnexion;

        public function __construct() {
            $this->eleveConnexion = new EleveConnexion();
        }

        public function __destruct() {
            $this->eleveConnexion = null;
        }

        public function creerEleve($eleve) {
            $nouvelEleve = $this->eleveConnexion->ajouterEleve($eleve);
            
			if($eleve->obtenirVilleNaissance()){
				$nouvelEleve->modifierVilleNaissance($eleve->obtenirVilleNaissance());
				$this->eleveConnexion->ajouterValeur($nouvelEleve->obtenirId(), 'villeNaissance', 'textuelle', $nouvelEleve->obtenirVilleNaissance());
			}
			if($eleve->obtenirReductionBoursiere()){
				$nouvelEleve->modifierReductionBoursiere($eleve->obtenirReductionBoursiere());
				$this->eleveConnexion->ajouterValeur($nouvelEleve->obtenirId(), 'reductionBoursiere', 'numerique', $nouvelEleve->obtenirReductionBoursiere());
            }
            else{
				$nouvelEleve->modifierReductionBoursiere(0);
				$this->eleveConnexion->ajouterValeur($nouvelEleve->obtenirId(), 'reductionBoursiere', 'numerique', 0);
            }
			if($eleve->obtenirSecondeNationalite()){
				$nouvelEleve->modifierSecondeNationalite($eleve->obtenirSecondeNationalite());
				$this->eleveConnexion->ajouterValeur($nouvelEleve->obtenirId(), 'secondeNationalite', 'textuelle', $nouvelEleve->obtenirSecondeNationalite());
			}
			if($eleve->obtenirStatutNational()){
				$nouvelEleve->modifierStatutNational($eleve->obtenirStatutNational());
				$this->eleveConnexion->ajouterValeur($nouvelEleve->obtenirId(), 'statutNational', 'textuelle', $nouvelEleve->obtenirStatutNational());
			}
			if($eleve->obtenirRessortissantUE()){
				$nouvelEleve->modifierRessortissantUE($eleve->obtenirRessortissantUE());
				$this->eleveConnexion->ajouterValeur($nouvelEleve->obtenirId(), 'ressortissantUE', 'numerique', $nouvelEleve->obtenirRessortissantUE());
			}
            else{
				$nouvelEleve->modifierRessortissantUE(0);
				$this->eleveConnexion->ajouterValeur($nouvelEleve->obtenirId(), 'ressortissantUE', 'numerique', 0);
            }
			if($eleve->obtenirRepriseNiveau()){
				$nouvelEleve->modifierRepriseNiveau($eleve->obtenirRepriseNiveau());
				$this->eleveConnexion->ajouterValeur($nouvelEleve->obtenirId(), 'repriseNiveau', 'numerique', $nouvelEleve->obtenirRepriseNiveau());
			}
            else{
				$nouvelEleve->modifierRepriseNiveau(0);
				$this->eleveConnexion->ajouterValeur($nouvelEleve->obtenirId(), 'repriseNiveau', 'numerique', 0);
            }
            return $nouvelEleve;
        }
        
        public function existeMatricule($matricule) {
            return $this->eleveConnexion->existeMatricule($matricule);
        }
        
        public function estAncienEleve($idEleve) {
            return $this->eleveConnexion->estAncienEleve($idEleve);
        }
        
        public function obtenirEleve($Id) {
            return $this->eleveConnexion->obtenirEleveParId($Id);
        }

        public function modifierEleve($eleve) {			
            $this->eleveConnexion->supprimerValeur($eleve->obtenirId(), 'villeNaissance');
            $this->eleveConnexion->supprimerValeur($eleve->obtenirId(), 'reductionBoursiere');
            $this->eleveConnexion->supprimerValeur($eleve->obtenirId(), 'secondeNationalite');
            $this->eleveConnexion->supprimerValeur($eleve->obtenirId(), 'statutNational');
            $this->eleveConnexion->supprimerValeur($eleve->obtenirId(), 'ressortissantUE');
            $this->eleveConnexion->supprimerValeur($eleve->obtenirId(), 'repriseNiveau');
            
			if($eleve->obtenirVilleNaissance()){
				$this->eleveConnexion->ajouterValeur($eleve->obtenirId(), 'villeNaissance', 'textuelle', $eleve->obtenirVilleNaissance());
			}
			if($eleve->obtenirReductionBoursiere()){
				$this->eleveConnexion->ajouterValeur($eleve->obtenirId(), 'reductionBoursiere', 'numerique', $eleve->obtenirReductionBoursiere());
			}
            else{
				$this->eleveConnexion->ajouterValeur($eleve->obtenirId(), 'reductionBoursiere', 'numerique', 0);
            }
			if($eleve->obtenirSecondeNationalite()){
				$this->eleveConnexion->ajouterValeur($eleve->obtenirId(), 'secondeNationalite', 'textuelle', $eleve->obtenirSecondeNationalite());
			}
			if($eleve->obtenirStatutNational()){
				$this->eleveConnexion->ajouterValeur($eleve->obtenirId(), 'statutNational', 'textuelle', $eleve->obtenirStatutNational());
			}
			if($eleve->obtenirRessortissantUE()){
                if($eleve->obtenirRessortissantUE() == 1){
                    $this->eleveConnexion->ajouterValeur($eleve->obtenirId(), 'ressortissantUE', 'numerique', $eleve->obtenirRessortissantUE());
                }
			}
            else{
				$this->eleveConnexion->ajouterValeur($eleve->obtenirId(), 'ressortissantUE', 'numerique', 0);
            }
			if($eleve->obtenirRepriseNiveau()){
				$this->eleveConnexion->ajouterValeur($eleve->obtenirId(), 'repriseNiveau', 'numerique', $eleve->obtenirRepriseNiveau());
			}
            else{
				$this->eleveConnexion->ajouterValeur($eleve->obtenirId(), 'repriseNiveau', 'numerique', 0);
            }
			
            return $this->eleveConnexion->modifierEleve($eleve);
        }

        public function obtenirListeEleves() {
            return $this->eleveConnexion->obtenirEleveListe();
        }

        public function obtenirListeElevesPourParent($idParent) {
            return $this->eleveConnexion->obtenirEleveListePourParent($idParent);
        }

        public function ajouterRelationParent($relationParentEleve) {
            return $this->eleveConnexion->ajouterRelationParent($relationParentEleve);
        }

        public function obtenirRelationParentParType($idEleve, $type) {
            return $this->eleveConnexion->obtenirRelationParentParType($idEleve, $type);
        }

        public function obtenirListeRelationParent($idEleve) {
            return $this->eleveConnexion->obtenirListeRelationParent($idEleve);
        }

        public function supprimerRelationParent($idEleve) {
            return $this->eleveConnexion->supprimerRelationParent($idEleve);
        }

        public function ajouterHistoriqueScolarite($historiqueScolarite) {
            return $this->eleveConnexion->ajouterHistoriqueScolarite($historiqueScolarite);
        }

        public function obtenirHistoriqueScolarite($idEleve) {
            return $this->eleveConnexion->obtenirHistoriqueScolarite($idEleve);
        }

        public function modifierHistoriqueScolarite($historiqueScolarite) {
            return $this->eleveConnexion->modifierHistoriqueScolarite($historiqueScolarite);
        }

        public function supprimerHistoriqueScolarite($id) {
            return $this->eleveConnexion->supprimerHistoriqueScolarite($id);
        }
		
        public function obtenirFicheSante($idEleve) {
            return $this->eleveConnexion->obtenirFicheSante($idEleve);
        }

        public function modifierFicheSante($ficheSante) {
            return $this->eleveConnexion->modifierFicheSante($ficheSante);
        }

        public function ajouterInscription($idEleve, $idClasse, $statut) {
            if(!$this->eleveConnexion->existeInscription($idEleve, $idClasse)){
                $eleve = $this->eleveConnexion->obtenirEleveParId($idEleve);

                if($eleve->obtenirStatut() != 'inscrit'){
                    $eleve = $eleve->modifierStatut('inscrit');
                }
                
                $eleve = $eleve->modifierClasseActuelle($idClasse);
                $eleve = $this->eleveConnexion->modifierEleve($eleve);
                return $this->eleveConnexion->ajouterInscription($idEleve, $idClasse, $statut);
            }
            else
                return null;
        }

        public function obtenirEleveParMatricule($matricule) {
            return $this->eleveConnexion->obtenirEleveParMatricule($matricule);
        }

        public function obtenirInscriptionsParClasse($idClasse) {
            return $this->eleveConnexion->obtenirInscriptionsParClasse($idClasse);
        }

        public function terminerInscription($idEleve) {
            return $this->eleveConnexion->terminerInscription($idEleve);
        }

        public function supprimerInscription($idEleve, $idClasse) {
			$eleve = $this->eleveConnexion->obtenirEleveParId($idEleve);
			//$eleve = $eleve->modifierStatut('enInscription');
			//$eleve = $eleve->modifierClasseActuelle(null);
			$eleve = $this->eleveConnexion->modifierEleve($eleve);
			
            return $this->eleveConnexion->supprimerInscription($idEleve, $idClasse);
        }

        public function supprimerInscriptions($idClasse) {
            return $this->eleveConnexion->supprimerInscriptions($idClasse);
        }

        public function obtenirNombreElevesFiltre($critere) {
            return $this->eleveConnexion->obtenirNombreElevesFiltre($critere);
        }

        public function obtenirListeElevesFiltre($critere) {
            return $this->eleveConnexion->obtenirListeElevesFiltre($critere);
        }

        public function obtenirNombreElevesAAffecter($critere) {
            return $this->eleveConnexion->obtenirNombreElevesAAffecter($critere);
        }

        public function obtenirListeElevesAffectes($critere) {
            return $this->eleveConnexion->obtenirListeElevesAffectes($critere);
        }

        public function obtenirListeElevesAAffecter($critere) {
            return $this->eleveConnexion->obtenirListeElevesAAffecter($critere);
        }

        public function obtenirListeElevesSansAbonnement($critere) {
            $eleves = array();
            $listeInter = $this->eleveConnexion->obtenirListeElevesSansAbonnement($critere);

            foreach($listeInter as $eleve){
				$ReductionBoursiere = $this->eleveConnexion->obtenirValeur($eleve->obtenirId(), 'reductionBoursiere', 'numerique');
				
				if($ReductionBoursiere)
				{
					$eleve->modifierReduction($ReductionBoursiere);
				}
                $eleves[$eleve->obtenirId()] = $eleve;
            }

            return $eleves;
        }

        public function obtenirListeElevesAvecAbonnement($critere) {
            $eleves = array();
            $listeInter = $this->eleveConnexion->obtenirListeElevesAvecAbonnement($critere);

            foreach($listeInter as $eleve){
                $litseInfos = $this->eleveConnexion->obtenirAbonnementsParFraisEtEleveRequete($eleve->obtenirId(), $critere->idFrais);
                
				if($litseInfos['Montant'])
				{
					$eleve->modifierMontant($litseInfos['Montant']);
				}
				if($litseInfos['Reduction'])
				{
					$eleve->modifierReduction($litseInfos['Reduction']);
				}
                $eleves[$eleve->obtenirId()] = $eleve;
            }

            return $eleves;
        }

        public function obtenirListeElevesSansClasse() {
            return $this->eleveConnexion->obtenirListeElevesSansClasse();
        }

        public function ajouterAbonnement($idFrais, $idEleve, $montantTotal, $reduction, $idAnneeScolaire, $typeFrais, $frequenceFrais) {
			if(!$this->eleveConnexion->existeAbonnement($idFrais, $idEleve, $montantTotal, $reduction))
				return $this->eleveConnexion->ajouterAbonnement($idFrais, $idEleve, $montantTotal, $reduction, $idAnneeScolaire, $typeFrais, $frequenceFrais);
			else
				return $this->eleveConnexion->modifierAbonnement($idFrais, $idEleve, $montantTotal, $reduction);
        }

        public function obtenirAbonnementsParFrais($idFrais) {
            return $this->eleveConnexion->obtenirAbonnementsParFrais($idFrais);
        }

        public function supprimerAbonnement($idFrais, $idEleve) {
            return $this->eleveConnexion->supprimerAbonnement($idFrais, $idEleve);
        }

        public function supprimerAbonnements($idFrais, $listeAffectations) {
            return $this->eleveConnexion->supprimerAbonnements($idFrais, $listeAffectations);
        }

        public function commencerInscriptionEleve($eleve) {
			$eleve->modifierStatut('enInscription');
            return $this->eleveConnexion->modifierEleve($eleve);
        }

        public function desinscrireEleve($eleve) {
            $this->eleveConnexion->desinscrireEleve($eleve->obtenirId());
			$eleve->modifierStatut('desinscrit');
            return $this->eleveConnexion->modifierEleve($eleve);
        }

        public function supprimerEleve($idEleve) {
            return $this->eleveConnexion->supprimerEleve($idEleve);
        }

        public function obtenirClasseActuelle($idEleve){
            return $this->eleveConnexion->obtenirClasseActuelle($idEleve);
        }
        
        public function corrigerClasseActuelle(){
            return $this->eleveConnexion->corrigerClasseActuelle();
        }
    }
?>
