<?php   
    class FichierGestionnaire {

        private $fichierConnexion;
		private $revisionFichierConnexion;

        public function __construct() {
            $this->fichierConnexion = new FichierConnexion();
			$this->revisionFichierConnexion = new RevisionFichierConnexion();
        }

        public function __destruct() {
            $this->fichierConnexion = null;
			$this->revisionFichierConnexion = null;
        }

        public function existeNom($nom, $idParent) {
            return $this->fichierConnexion->existeNom($nom, $idParent);
        }

        public function existeAutreNom($nom, $id, $idParent) {
            return $this->fichierConnexion->existeAutreNom($nom, $id, $idParent);
        }

        public function existeRacineNom($nom) {
            return $this->fichierConnexion->existeRacineNom($nom);
        }

        public function existeRacineAutreNom($nom, $id) {
            return $this->fichierConnexion->existeRacineAutreNom($nom, $id);
        }
        
        public function creerFichier($fichier) {
            $fichier = $this->fichierConnexion->ajouterFichier($fichier);
            return $fichier;
        }
        
        public function obtenirFichier($Id) {
            return $this->fichierConnexion->obtenirFichierParId($Id);
        }
        
        public function modifierFichier($fichier) {
            return $this->fichierConnexion->modifierFichier($fichier);
        }
        
        public function obtenirListeRevisionsFichierParFichier($id) {
            return $this->revisionFichierConnexion->obtenirListeRevisionsFichierParFichier($id);
        }
        
        public function ajouterRevisionFichier($id, $numero, $lien) {
            $revision = RevisionFichier::create()
                            ->modifierIdFichier($id)
                            ->modifierNumeroRevision($numero)
                            ->modifierLien($lien);
            $revision = $this->revisionFichierConnexion->ajouterRevisionFichier($revision);
            return $revision;
        }
        
        public function ajouterVersionFichier($id, $lien) {
            $fichier = $this->fichierConnexion->obtenirFichierParId($id);
            $revisionFichierListe = $this->revisionFichierConnexion->obtenirListeRevisionsFichierParFichier($id);

            if($fichier){
                $fichier->modifierLien($lien);
                $fichier = $this->fichierConnexion->modifierFichier($fichier);
                $revision = RevisionFichier::create()
                                ->modifierIdFichier($fichier->obtenirId())
                                ->modifierNumeroRevision(count($revisionFichierListe) + 1)
                                ->modifierLien($fichier->obtenirLien());
                $revision = $this->revisionFichierConnexion->ajouterRevisionFichier($revision);
            }

            return $id;
        }
        
        public function supprimerVersionFichier($id, $numero) {
            $revision = $this->revisionFichierConnexion->obtenirRevisionFichier($id, $numero);
            if($revision && $revision->obtenirLien()){
                unlink($revision->obtenirLien());
            }
            $id = $this->revisionFichierConnexion->supprimerRevisionFichier($id, $numero);
            $revisionFichierListe = $this->revisionFichierConnexion->obtenirListeRevisionsFichierParFichier($id);
            foreach ($revisionFichierListe as $revision) {
                if($revision->obtenirNumeroRevision() > $numero){
                    $revision->modifierNumeroRevision($revision->obtenirNumeroRevision() - 1);
                    $revision = $this->revisionFichierConnexion->modifierRevisionFichier($revision);
                }
            }

            return $id;
        }
        
        public function supprimerFichier($id) {
            $revisionFichierListe = $this->revisionFichierConnexion->obtenirListeRevisionsFichierParFichier($id);
            foreach ($revisionFichierListe as $revision) {
                if($revision && $revision->obtenirLien()){
                    unlink($revision->obtenirLien());
                }
            }
            $fichier = $this->fichierConnexion->obtenirFichierParId($id);
            if($fichier && $fichier->obtenirLien()){
                unlink($fichier->obtenirLien());
            }
            return $this->fichierConnexion->supprimerFichier($id);
        }

        public function obtenirListeFichiers() {
            return $this->fichierConnexion->obtenirFichierListe();
        }

        public function obtenirListeFichiersParDossier($idDossier) {
            return $this->fichierConnexion->obtenirListeFichiersParDossier($idDossier);
        }

        public function rechercheFichierParNom($idDossier, $nom) {
            return $this->fichierConnexion->rechercheFichierParNom($idDossier, $nom);
        }

        public function obtenirNombreFichiersFiltre($critere) {
            return $this->fichierConnexion->obtenirNombreFichiersFiltre($critere);
        }

        public function obtenirListeFichiersFiltre($critere) {
            return $this->fichierConnexion->obtenirListeFichiersFiltre($critere);
        }
    }
?>
