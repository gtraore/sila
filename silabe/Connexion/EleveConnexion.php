<?php
	class EleveConnexion {
		
		private $objetConnexion;
		private $insererEleveRequete;
        private $existeMatriculeRequete;
		private $estAncienEleveRequete;
		private $obtenirEleveParIdRequete;
		private $obtenirEleveParMatriculeRequete;
		private $obtenirEleveListeRequete;
		private $obtenirEleveListePourParentRequete;
		private $modifierEleveRequete;
		private $modifierEleveAvecClasseRequete;
		private $obtenirListeElevesSansClasseRequete;
		
		private $ajouterValeurNumeriqueRequete;
		private $ajouterValeurTextuelleRequete;
		private $ajouterValeurCalendriereRequete;
		private $ajouterValeurBinaireRequete;
		private $ajouterReferenceRequete;
		private $obtenirValeurNumeriqueRequete;
		private $obtenirValeurTextuelleRequete;
		private $obtenirValeurCalendriereRequete;
		private $obtenirValeurBinaireRequete;
		private $obtenirReferenceRequete;
		private $modifierValeurNumeriqueRequete;
		private $modifierValeurTextuelleRequete;
		private $modifierValeurCalendriereRequete;
		private $modifierValeurBinaireRequete;
		private $modifierReferenceRequete;
		private $obtenirListeValeursRequete;
		private $supprimerValeurRequete;
		
		private $ajouterRelationParentRequete;
		private $obtenirRelationParentParTypeRequete;
		private $obtenirListeRelationParentRequete;
		private $supprimerRelationParentRequete;
		
		private $ajouterHistoriqueScolariteRequete;
		private $obtenirHistoriqueScolariteRequete;
		private $modifierHistoriqueScolariteRequete;
		private $supprimerHistoriqueScolariteRequete;
		
		private $ajouterFicheSanteRequete;
		private $obtenirFicheSanteRequete;
		private $modifierFicheSanteRequete;
		
		private $ajouterInscriptionRequete;
		private $obtenirInscriptionsParClasseRequete;
		private $terminerInscriptionRequete;
		private $supprimerInscriptionRequete;
		private $supprimerInscriptionsRequete;
		private $updateInscriptionsRequete;
		private $existeInscriptionRequete;
		
		private $ajouterAbonnementRequete;
		private $supprimerAbonnementActifExistantRequete;
		private $supprimerInscriptionActifExistantRequete;
		private $supprimerInfoClasseExistantRequete;
		private $modifierAbonnementRequete;
		private $obtenirAbonnementsParFraisRequete;
		private $obtenirAbonnementsParFraisEtEleveRequete;
		private $existeAbonnementRequete;
		private $supprimerAbonnementRequete;
		private $supprimerEncaissementsRequete;
		private $supprimerRemboursementsRequete;
		
		private $desinscrireInscriptionEleveRequete;
		private $desinscrireAbonnementEleveRequete;
		private $supprimerEleveRequete;
		private $obtenirClasseActuelleRequete;
		private $obtenirElevesSansClasseRequete;
		private $corrigerClasseActuelleRequete;

		public function __construct() {
			$this->objetConnexion = Connexion::RetounerConnexion();
			
			$this->insererEleveRequete = $this->objetConnexion->prepare("INSERT Eleve (Matricule, Nom, Prenoms, Sexe, DateNaissance, LieuNaissance, Nationalite, IdNiveau, Statut, NomPrenomsContactUrgence, TelephoneContactUrgence, DateCreation) OUTPUT inserted.Id VALUES (?, ?, ?, ?, CONVERT(datetime, ?, 103), ?, ?, ?, ?, ?, ?, getdate())");
			$this->existeMatriculeRequete = $this->objetConnexion->prepare("SELECT Id FROM Eleve WHERE Matricule = ?");
			$this->estAncienEleveRequete = $this->objetConnexion->prepare("SELECT IdEleve FROM Inscription WHERE (Statut = 'ancienne' OR Statut ='actuelle') AND IdEleve = ?");
			$this->obtenirEleveParIdRequete = $this->objetConnexion->prepare("SELECT Id, Matricule, Nom, Prenoms, Sexe, CONVERT(varchar(11), DateNaissance, 103) AS DateNaissance, LieuNaissance, Nationalite, IdNiveau, ClasseActuelle, Statut, NomPrenomsContactUrgence, TelephoneContactUrgence, DateCreation FROM Eleve WHERE Id = ?");
			$this->obtenirEleveParMatriculeRequete = $this->objetConnexion->prepare("SELECT Id, Matricule, Nom, Prenoms, Sexe, CONVERT(varchar(11), DateNaissance, 103) AS DateNaissance, LieuNaissance, Nationalite, IdNiveau, ClasseActuelle, Statut, NomPrenomsContactUrgence, TelephoneContactUrgence, DateCreation FROM Eleve WHERE Matricule = ?");
            $this->obtenirEleveListeRequete = $this->objetConnexion->prepare("SELECT Id, Matricule, Nom, Prenoms, Sexe, CONVERT(varchar(11), DateNaissance, 103) AS DateNaissance, LieuNaissance, Nationalite, IdNiveau, ClasseActuelle, Statut, NomPrenomsContactUrgence, TelephoneContactUrgence, DateCreation FROM Eleve ORDER BY Nom");
            $this->obtenirEleveListePourParentRequete = $this->objetConnexion->prepare("SELECT Id, Matricule, Nom, Prenoms, Sexe, CONVERT(varchar(11), DateNaissance, 103) AS DateNaissance, LieuNaissance, Nationalite, IdNiveau, ClasseActuelle, Statut, NomPrenomsContactUrgence, TelephoneContactUrgence, DateCreation FROM Eleve WHERE Id NOT IN (SELECT IdEleve FROM RelationParentEleve WHERE IdParent = ?) ORDER BY Nom");
            $this->modifierEleveRequete = $this->objetConnexion->prepare("UPDATE Eleve SET Matricule = ?, Nom = ?, Prenoms = ?, Sexe = ?, DateNaissance = CONVERT(datetime, ?, 103), LieuNaissance = ?, Nationalite = ?, IdNiveau = ?, Statut = ?, NomPrenomsContactUrgence = ?, TelephoneContactUrgence = ? WHERE Id = ?");
            $this->modifierEleveAvecClasseRequete = $this->objetConnexion->prepare("UPDATE Eleve SET Matricule = ?, Nom = ?, Prenoms = ?, Sexe = ?, DateNaissance = CONVERT(datetime, ?, 103), LieuNaissance = ?, Nationalite = ?, IdNiveau = ?, ClasseActuelle = ?, Statut = ?, NomPrenomsContactUrgence = ?, TelephoneContactUrgence = ? WHERE Id = ?");
			$this->obtenirListeElevesSansClasseRequete = $this->objetConnexion->prepare("SELECT Id, Matricule, Nom, Prenoms, Sexe, CONVERT(varchar(11), DateNaissance, 103) AS DateNaissance, LieuNaissance, Nationalite, IdNiveau, ClasseActuelle, Statut, NomPrenomsContactUrgence, TelephoneContactUrgence, DateCreation FROM Eleve WHERE ClasseActuelle IS NULL AND Statut <> 'desinscrit' ORDER BY Nom");
            
			$this->ajouterValeurNumeriqueRequete = $this->objetConnexion->prepare("INSERT EleveExtension (IdEleve, Attribut, TypeDonnee, ValeurNumerique, DateCreation) VALUES (?, ?, 'numerique', ?, getdate())");
			$this->ajouterValeurTextuelleRequete = $this->objetConnexion->prepare("INSERT EleveExtension (IdEleve, Attribut, TypeDonnee, ValeurTextuelle, DateCreation) VALUES (?, ?, 'textuelle', ?, getdate())");
			$this->ajouterValeurCalendriereRequete = $this->objetConnexion->prepare("INSERT EleveExtension (IdEleve, Attribut, TypeDonnee, ValeurCalendriere, DateCreation) VALUES (?, ?, 'calendriere', CONVERT(datetime, ?, 111), getdate())");
			$this->ajouterReferenceRequete = $this->objetConnexion->prepare("INSERT EleveExtension (IdEleve, Attribut, TypeDonnee, IdReference, DateCreation) VALUES (?, ?, 'reference', ?, getdate())");
			$this->obtenirValeurNumeriqueRequete = $this->objetConnexion->prepare("SELECT IdEleve, Attribut, TypeDonnee, ValeurNumerique FROM EleveExtension WHERE IdEleve = ? AND Attribut = ?");
			$this->obtenirValeurTextuelleRequete = $this->objetConnexion->prepare("SELECT IdEleve, Attribut, TypeDonnee, ValeurTextuelle FROM EleveExtension WHERE IdEleve = ? AND Attribut = ?");
			$this->obtenirValeurCalendriereRequete = $this->objetConnexion->prepare("SELECT IdEleve, Attribut, TypeDonnee, CONVERT(calendriere, ValeurCalendriere, 103) AS DateFormatee FROM EleveExtension WHERE IdEleve = ? AND Attribut = ?");
			$this->obtenirReferenceRequete = $this->objetConnexion->prepare("SELECT IdEleve, Attribut, TypeDonnee, IdReference FROM EleveExtension WHERE IdEleve = ? AND Attribut = ?");
			$this->modifierValeurNumeriqueRequete = $this->objetConnexion->prepare("UPDATE EleveExtension SET ValeurNumerique = ? WHERE IdEleve = ? AND Attribut = ?");
			$this->modifierValeurTextuelleRequete = $this->objetConnexion->prepare("UPDATE EleveExtension SET ValeurTextuelle = ? WHERE IdEleve = ? AND Attribut = ?");
			$this->modifierValeurCalendriereRequete = $this->objetConnexion->prepare("UPDATE EleveExtension SET ValeurCalendriere = CONVERT(datetime, ?, 111) WHERE IdEleve = ? AND Attribut = ?");
			$this->modifierReferenceRequete = $this->objetConnexion->prepare("UPDATE EleveExtension SET IdReference = ? WHERE IdEleve = ? AND Attribut = ?");
			$this->obtenirListeValeursRequete = $this->objetConnexion->prepare("SELECT * FROM EleveExtension WHERE IdEleve = ?");
			$this->supprimerValeurRequete = $this->objetConnexion->prepare("DELETE EleveExtension WHERE IdEleve = ? AND Attribut = ?");
			
            $this->ajouterRelationParentRequete = $this->objetConnexion->prepare("INSERT RelationParentEleve (IdParent, IdEleve, Type, DateCreation) VALUES (?, ?, ?, getdate())");
            $this->obtenirRelationParentParTypeRequete = $this->objetConnexion->prepare("SELECT IdParent, IdEleve, Type, DateCreation FROM RelationParentEleve WHERE IdEleve = ? AND Type = ?");
            $this->obtenirListeRelationParentRequete = $this->objetConnexion->prepare("SELECT IdParent, IdEleve, Type, DateCreation FROM RelationParentEleve WHERE IdEleve = ?");
            $this->supprimerRelationParentRequete = $this->objetConnexion->prepare("DELETE FROM RelationParentEleve WHERE IdEleve = ?");
			
            $this->ajouterHistoriqueScolariteRequete = $this->objetConnexion->prepare("INSERT HistoriqueScolarite (IdEleve, NomEtablissement, AnneeDebut, AnneeFin, Section, Niveau, DateCreation) OUTPUT inserted.Id VALUES (?, ?, ?, ?, ?, ?, getdate())");
            $this->obtenirHistoriqueScolariteRequete = $this->objetConnexion->prepare("SELECT Id, IdEleve, NomEtablissement, AnneeDebut, AnneeFin, Section, Niveau, DateCreation FROM HistoriqueScolarite WHERE IdEleve = ?");
            $this->modifierHistoriqueScolariteRequete = $this->objetConnexion->prepare("UPDATE HistoriqueScolarite SET IdEleve = ?, NomEtablissement = ?, AnneeDebut = ?, AnneeFin = ?, Section = ?, Niveau = ? WHERE Id = ?");
            $this->supprimerHistoriqueScolariteRequete = $this->objetConnexion->prepare("DELETE FROM HistoriqueScolarite WHERE Id = ?");
			
			$this->ajouterFicheSanteRequete = $this->objetConnexion->prepare("INSERT FicheSante (IdEleve, DateCreation) OUTPUT inserted.Id VALUES (?, getdate())");
			$this->obtenirFicheSanteRequete = $this->objetConnexion->prepare("SELECT * FROM FicheSante WHERE IdEleve = ?");
			$this->modifierFicheSanteRequete = $this->objetConnexion->prepare("UPDATE FicheSante SET Poids = ?, Taille = ?, ProblemesMedicauxFamille = ?, DifficultesEnfance = ?, CrisesPaludisme = ?, DifficultesParticulieresActuelles = ?, TraitementMedicalActuel = ?, MedecineTraditionnelle = ?, InterventionsChirurgicales = ?, MaladiesAnterieures = ?, AllergiesMedicaments = ?, AllergiesAliments = ?, AutresAllergies = ?, VaccinationsEffectuees = ?, NomCompletMedecin = ?, AdresseMedecin = ?, TelephoneMedecin = ?, EtablissementSoinsSouhaite = ? WHERE Id = ?");
			
			$this->ajouterInscriptionRequete = $this->objetConnexion->prepare("INSERT Inscription (IdEleve, IdClasse, Statut, DateCreation) VALUES (?, ?, ?, getdate())");
			$this->obtenirInscriptionsParClasseRequete = $this->objetConnexion->prepare("SELECT Id, Matricule, Nom, Prenoms, Sexe, CONVERT(varchar(11), DateNaissance, 103) AS DateNaissance, LieuNaissance, Nationalite, IdNiveau, ClasseActuelle, Statut, NomPrenomsContactUrgence, TelephoneContactUrgence, DateCreation FROM Eleve WHERE Id IN (SELECT IdEleve FROM Inscription WHERE IdClasse = ? AND Statut = 'actuelle') AND Statut <> 'desinscrit' ORDER BY Nom");
			$this->terminerInscriptionRequete = $this->objetConnexion->prepare("UPDATE Inscription SET Statut = 'ancienne' WHERE IdEleve = ?");
			$this->supprimerInscriptionRequete = $this->objetConnexion->prepare("DELETE FROM Inscription WHERE IdEleve = ? AND IdClasse = ?");
			$this->supprimerInscriptionsRequete = $this->objetConnexion->prepare("DELETE FROM Inscription WHERE IdClasse = ?");
			$this->updateInscriptionsRequete = $this->objetConnexion->prepare("UPDATE Eleve SET Statut = 'aReinscrire', ClasseActuelle = NULL WHERE Id IN (SELECT IdEleve FROM Inscription WHERE IdClasse = ? AND Statut = 'actuelle')");
			$this->existeInscriptionRequete = $this->objetConnexion->prepare("SELECT IdEleve FROM Inscription WHERE IdEleve = ? AND IdClasse = ?");
		
			$this->ajouterAbonnementRequete = $this->objetConnexion->prepare("INSERT Facture (IdFrais, IdEleve, Reduction, PartParent, PartAmbassade, Montant, Reliquat, Surplus, Statut, DateCreation) VALUES (?, ?, ?, ?, ?, ?, ?, 0, ?, getdate())");
			$this->supprimerAbonnementActifExistantRequete = $this->objetConnexion->prepare("DELETE FROM Facture WHERE Id IN (SELECT F.Id FROM Facture F LEFT JOIN Frais Fr ON F.IdFrais = Fr.Id WHERE F.IdEleve = ? AND Fr.IdAnneeScolaire = ? AND Fr.Type = ? AND Fr.Frequence = ? AND F.PartParent = F.Reliquat)");
			$this->supprimerInscriptionActifExistantRequete = $this->objetConnexion->prepare("DELETE FROM Inscription WHERE IdEleve = ? AND IdClasse IN (SELECT Id FROM Classe WHERE IdAnneeScolaire = ?)");
			$this->supprimerInfoClasseExistantRequete = $this->objetConnexion->prepare("UPDATE Eleve SET ClasseActuelle = NULL WHERE Id = ?");
			$this->modifierAbonnementRequete = $this->objetConnexion->prepare("UPDATE Facture SET Reduction = ?, PartParent = ?, PartAmbassade = ?, Montant = ?, Reliquat = ?, Statut = ? WHERE IdFrais = ? AND IdEleve = ?");
			$this->obtenirAbonnementsParFraisRequete = $this->objetConnexion->prepare("SELECT E.Id, F.Montant, F.Reduction, Matricule, Nom, Prenoms, Sexe, CONVERT(varchar(11), DateNaissance, 103) AS DateNaissance, LieuNaissance, Nationalite, IdNiveau, ClasseActuelle, E.Statut, NomPrenomsContactUrgence, TelephoneContactUrgence, E.DateCreation FROM Eleve E LEFT JOIN Facture F ON E.Id = F.IdEleve WHERE F.IdFrais = ? AND E.Statut <> 'desinscrit' ORDER BY Nom");
			$this->obtenirAbonnementsParFraisEtEleveRequete = $this->objetConnexion->prepare("SELECT E.Id, F.Montant, F.Reduction, Matricule, Nom, Prenoms, Sexe, CONVERT(varchar(11), DateNaissance, 103) AS DateNaissance, LieuNaissance, Nationalite, IdNiveau, ClasseActuelle, E.Statut, NomPrenomsContactUrgence, TelephoneContactUrgence, E.DateCreation FROM Eleve E LEFT JOIN Facture F ON E.Id = F.IdEleve WHERE E.Id = ? AND F.IdFrais = ? AND E.Statut <> 'desinscrit' ORDER BY Nom");
			$this->existeAbonnementRequete = $this->objetConnexion->prepare("SELECT IdEleve, PartParent, Reliquat FROM Facture WHERE IdFrais = ? AND IdEleve = ?");
			$this->supprimerAbonnementRequete = $this->objetConnexion->prepare("DELETE FROM Facture WHERE IdFrais = ? AND IdEleve = ?");
			$this->supprimerEncaissementsRequete = $this->objetConnexion->prepare("DELETE FROM Encaissement WHERE IdFacture IN (SELECT Id FROM Facture WHERE IdFrais = ? AND IdEleve = ?)");
			$this->supprimerRemboursementsRequete = $this->objetConnexion->prepare("DELETE FROM Remboursement WHERE IdFacture IN (SELECT Id FROM Facture WHERE IdFrais = ? AND IdEleve = ?)");
			
			$this->desinscrireInscriptionEleveRequete = $this->objetConnexion->prepare("UPDATE Inscription SET Statut = 'desinscrit' WHERE IdEleve = ?");
			$this->desinscrireAbonnementEleveRequete = $this->objetConnexion->prepare("UPDATE Facture SET Statut = 'desinscrit' WHERE IdEleve = ?");
			$this->obtenirClasseActuelleRequete = $this->objetConnexion->prepare("SELECT IdClasse FROM Inscription WHERE IdEleve = ? AND Statut = 'actuelle'");
			
			$this->supprimerEleveRequete = $this->objetConnexion->prepare("DELETE FROM Remboursement WHERE IdFacture IN (SELECT Id FROM Facture WHERE IdEleve = ?);DELETE FROM Encaissement WHERE IdFacture IN (SELECT Id FROM Facture WHERE IdEleve = ?);DELETE FROM Facture WHERE IdEleve = ?;DELETE FROM RelationParentEleve WHERE IdEleve = ?;DELETE FROM FicheSante WHERE IdEleve = ?;DELETE FROM HistoriqueScolarite WHERE IdEleve = ?;DELETE FROM Inscription WHERE IdEleve = ?;DELETE FROM EleveExtension WHERE IdEleve = ?;DELETE FROM Eleve WHERE Id = ?");
			$this->obtenirElevesSansClasseRequete = $this->objetConnexion->prepare("SELECT Id FROM Eleve WHERE ClasseActuelle IS NULL AND Statut = 'inscrit'");
			$this->corrigerClasseActuelleRequete = $this->objetConnexion->prepare("UPDATE Eleve SET ClasseActuelle = (SELECT IdClasse FROM Inscription WHERE Statut = 'actuelle' AND IdEleve = ?) WHERE Id = ?");
		}
		
		public function __destruct() {
			$this->objetConnexion = null;
		}
        
        public function ajouterEleve($eleve) {

			$this->insererEleveRequete->execute(array(
                $eleve->obtenirMatricule(), 
                $eleve->obtenirNom(), 
                $eleve->obtenirPrenoms(),
				$eleve->obtenirSexe(), 
                $eleve->obtenirDateNaissance(), 
                $eleve->obtenirLieuNaissance(),
				$eleve->obtenirNationalite(), 
                $eleve->obtenirIdNiveau(), 
                $eleve->obtenirStatut(), 
                $eleve->obtenirNomPrenomsContactUrgence(), 
                $eleve->obtenirTelephoneContactUrgence()
            ));
            $result = $this->insererEleveRequete->fetch(PDO::FETCH_ASSOC);
			
			$this->ajouterFicheSanteRequete->execute(array(
                $result['Id']
            ));
            return $eleve->modifierId($result['Id']);
        }
        
        public function existeMatricule($matricule) {
            $matriculeExist = false;
            $this->existeMatriculeRequete->execute(array($matricule));
            $nRows = $this->existeMatriculeRequete->fetchColumn();

            if ($nRows)
            {
                $matriculeExist = true;
            }
            return $matriculeExist;
        }

		public function estAncienEleve($idEleve) {
            $ancienEleve = false;
            $this->estAncienEleveRequete->execute(array($idEleve));
            $nRows = $this->estAncienEleveRequete->fetchColumn();

            if ($nRows)
            {
                $ancienEleve = true;
            }
            return $ancienEleve;
        }
        
        public function obtenirEleveParId($idEleve) { 
            $eleve = null;
            $this->obtenirEleveParIdRequete->execute(array($idEleve));
            $result = $this->obtenirEleveParIdRequete->fetch(PDO::FETCH_ASSOC);
            if ($result)
            {
                $eleve = Eleve::create()
                                    ->modifierId($result['Id'])
                                    ->modifierMatricule($result['Matricule'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierPrenoms($result['Prenoms'])
									->modifierSexe($result['Sexe'])
                                    ->modifierDateNaissance($result['DateNaissance'])
                                    ->modifierLieuNaissance($result['LieuNaissance'])
                                    ->modifierNationalite($result['Nationalite'])
                                    ->modifierIdNiveau($result['IdNiveau'])
                                    ->modifierClasseActuelle($result['ClasseActuelle'])
									->modifierStatut($result['Statut'])
                                    ->modifierNomPrenomsContactUrgence($result['NomPrenomsContactUrgence'])
									->modifierTelephoneContactUrgence($result['TelephoneContactUrgence']);

				$VilleNaissance = $this->obtenirValeur($eleve->obtenirId(), 'villeNaissance', 'textuelle');
				$ReductionBoursiere = $this->obtenirValeur($eleve->obtenirId(), 'reductionBoursiere', 'numerique');
				$SecondeNationalite = $this->obtenirValeur($eleve->obtenirId(), 'secondeNationalite', 'textuelle');
				$StatutNational = $this->obtenirValeur($eleve->obtenirId(), 'statutNational', 'textuelle');
				$RessortissantUE = $this->obtenirValeur($eleve->obtenirId(), 'ressortissantUE', 'numerique');
				$RepriseNiveau = $this->obtenirValeur($eleve->obtenirId(), 'repriseNiveau', 'numerique');
				
				if($VilleNaissance)
				{
					$eleve->modifierVilleNaissance($VilleNaissance);
				}
				if($ReductionBoursiere)
				{
					$eleve->modifierReductionBoursiere($ReductionBoursiere);
				}
				if($SecondeNationalite)
				{
					$eleve->modifierSecondeNationalite($SecondeNationalite);
				}
				if($StatutNational)
				{
					$eleve->modifierStatutNational($StatutNational);
				}
				if($RessortissantUE)
				{
					$eleve->modifierRessortissantUE($RessortissantUE);
				}
				if($RepriseNiveau)
				{
					$eleve->modifierRepriseNiveau($RepriseNiveau);
				}
            }
            return $eleve;
		}
		
		public function obtenirEleveParMatricule($matricule) {
            $eleve = null;
            $this->obtenirEleveParMatriculeRequete->execute(array($matricule));
            $result = $this->obtenirEleveParMatriculeRequete->fetch(PDO::FETCH_ASSOC);
            if ($result)
            {
                $eleve = Eleve::create()
                                    ->modifierId($result['Id'])
                                    ->modifierMatricule($result['Matricule'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierPrenoms($result['Prenoms'])
									->modifierSexe($result['Sexe'])
                                    ->modifierDateNaissance($result['DateNaissance'])
                                    ->modifierLieuNaissance($result['LieuNaissance'])
                                    ->modifierNationalite($result['Nationalite'])
                                    ->modifierIdNiveau($result['IdNiveau'])
                                    ->modifierClasseActuelle($result['ClasseActuelle'])
									->modifierStatut($result['Statut'])
                                    ->modifierNomPrenomsContactUrgence($result['NomPrenomsContactUrgence'])
									->modifierTelephoneContactUrgence($result['TelephoneContactUrgence']);

				$VilleNaissance = $this->obtenirValeur($eleve->obtenirId(), 'villeNaissance', 'textuelle');
				$ReductionBoursiere = $this->obtenirValeur($eleve->obtenirId(), 'reductionBoursiere', 'numerique');
				$SecondeNationalite = $this->obtenirValeur($eleve->obtenirId(), 'secondeNationalite', 'textuelle');
				$StatutNational = $this->obtenirValeur($eleve->obtenirId(), 'statutNational', 'textuelle');
				$RessortissantUE = $this->obtenirValeur($eleve->obtenirId(), 'ressortissantUE', 'numerique');
				$RepriseNiveau = $this->obtenirValeur($eleve->obtenirId(), 'repriseNiveau', 'numerique');
				
				if($VilleNaissance)
				{
					$eleve->modifierVilleNaissance($VilleNaissance);
				}
				if($ReductionBoursiere)
				{
					$eleve->modifierReductionBoursiere($ReductionBoursiere);
				}
				if($SecondeNationalite)
				{
					$eleve->modifierSecondeNationalite($SecondeNationalite);
				}
				if($StatutNational)
				{
					$eleve->modifierStatutNational($StatutNational);
				}
				if($RessortissantUE)
				{
					$eleve->modifierRessortissantUE($RessortissantUE);
				}
				if($RepriseNiveau)
				{
					$eleve->modifierRepriseNiveau($RepriseNiveau);
				}
            }
            return $eleve;
        }

        public function corrigerClasseActuelle() {
            $this->obtenirElevesSansClasseRequete->execute();
            while ($result = $this->obtenirElevesSansClasseRequete->fetch(PDO::FETCH_ASSOC))
            {
				$this->corrigerClasseActuelleRequete->execute(array(
					$result['Id'], 
					$result['Id']
				));
            }
		}
        
        public function obtenirEleveListe() { 
            $eleveListe = array();
            $this->obtenirEleveListeRequete->execute();
            while ($result = $this->obtenirEleveListeRequete->fetch(PDO::FETCH_ASSOC))
            {
                $eleve = Eleve::create()
                                    ->modifierId($result['Id'])
                                    ->modifierMatricule($result['Matricule'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierPrenoms($result['Prenoms'])
									->modifierSexe($result['Sexe'])
                                    ->modifierDateNaissance($result['DateNaissance'])
                                    ->modifierLieuNaissance($result['LieuNaissance'])
                                    ->modifierNationalite($result['Nationalite'])
                                    ->modifierIdNiveau($result['IdNiveau'])
                                    ->modifierClasseActuelle($result['ClasseActuelle'])
									->modifierStatut($result['Statut'])
                                    ->modifierNomPrenomsContactUrgence($result['NomPrenomsContactUrgence'])
									->modifierTelephoneContactUrgence($result['TelephoneContactUrgence']);

				$VilleNaissance = $this->obtenirValeur($eleve->obtenirId(), 'villeNaissance', 'textuelle');
				$ReductionBoursiere = $this->obtenirValeur($eleve->obtenirId(), 'reductionBoursiere', 'numerique');
				$SecondeNationalite = $this->obtenirValeur($eleve->obtenirId(), 'secondeNationalite', 'textuelle');
				$StatutNational = $this->obtenirValeur($eleve->obtenirId(), 'statutNational', 'textuelle');
				$RessortissantUE = $this->obtenirValeur($eleve->obtenirId(), 'ressortissantUE', 'numerique');
				$RepriseNiveau = $this->obtenirValeur($eleve->obtenirId(), 'repriseNiveau', 'numerique');
				
				if($VilleNaissance)
				{
					$eleve->modifierVilleNaissance($VilleNaissance);
				}
				if($ReductionBoursiere)
				{
					$eleve->modifierReductionBoursiere($ReductionBoursiere);
				}
				if($SecondeNationalite)
				{
					$eleve->modifierSecondeNationalite($SecondeNationalite);
				}
				if($StatutNational)
				{
					$eleve->modifierStatutNational($StatutNational);
				}
				if($RessortissantUE)
				{
					$eleve->modifierRessortissantUE($RessortissantUE);
				}
				if($RepriseNiveau)
				{
					$eleve->modifierRepriseNiveau($RepriseNiveau);
				}
                $eleveListe[$result['Id']] = $eleve;
            }
            return $eleveListe;
		}
		
        public function obtenirListeElevesSansClasse() { 
            $eleveListe = array();
            $this->obtenirListeElevesSansClasseRequete->execute();
            while ($result = $this->obtenirListeElevesSansClasseRequete->fetch(PDO::FETCH_ASSOC))
            {
                $eleve = Eleve::create()
                                    ->modifierId($result['Id'])
                                    ->modifierMatricule($result['Matricule'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierPrenoms($result['Prenoms'])
									->modifierSexe($result['Sexe'])
                                    ->modifierDateNaissance($result['DateNaissance'])
                                    ->modifierLieuNaissance($result['LieuNaissance'])
                                    ->modifierNationalite($result['Nationalite'])
                                    ->modifierIdNiveau($result['IdNiveau'])
                                    ->modifierClasseActuelle($result['ClasseActuelle'])
									->modifierStatut($result['Statut'])
                                    ->modifierNomPrenomsContactUrgence($result['NomPrenomsContactUrgence'])
									->modifierTelephoneContactUrgence($result['TelephoneContactUrgence']);
				
				$VilleNaissance = $this->obtenirValeur($eleve->obtenirId(), 'villeNaissance', 'textuelle');
				$ReductionBoursiere = $this->obtenirValeur($eleve->obtenirId(), 'reductionBoursiere', 'numerique');
				$SecondeNationalite = $this->obtenirValeur($eleve->obtenirId(), 'secondeNationalite', 'textuelle');
				$StatutNational = $this->obtenirValeur($eleve->obtenirId(), 'statutNational', 'textuelle');
				$RessortissantUE = $this->obtenirValeur($eleve->obtenirId(), 'ressortissantUE', 'numerique');
				$RepriseNiveau = $this->obtenirValeur($eleve->obtenirId(), 'repriseNiveau', 'numerique');
				
				if($VilleNaissance)
				{
					$eleve->modifierVilleNaissance($VilleNaissance);
				}
				if($ReductionBoursiere)
				{
					$eleve->modifierReductionBoursiere($ReductionBoursiere);
				}
				if($SecondeNationalite)
				{
					$eleve->modifierSecondeNationalite($SecondeNationalite);
				}
				if($StatutNational)
				{
					$eleve->modifierStatutNational($StatutNational);
				}
				if($RessortissantUE)
				{
					$eleve->modifierRessortissantUE($RessortissantUE);
				}
				if($RepriseNiveau)
				{
					$eleve->modifierRepriseNiveau($RepriseNiveau);
				}
                $eleveListe[$result['Id']] = $eleve;
            }
            return $eleveListe;
		}
        
        public function obtenirEleveListePourParent($idParent) { 
            $eleveListe = array();
            $this->obtenirEleveListePourParentRequete->execute(array(
                $idParent
            ));
            while ($result = $this->obtenirEleveListePourParentRequete->fetch(PDO::FETCH_ASSOC))
            {
                $eleve = Eleve::create()
                                    ->modifierId($result['Id'])
                                    ->modifierMatricule($result['Matricule'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierPrenoms($result['Prenoms'])
									->modifierSexe($result['Sexe'])
                                    ->modifierDateNaissance($result['DateNaissance'])
                                    ->modifierLieuNaissance($result['LieuNaissance'])
                                    ->modifierNationalite($result['Nationalite'])
                                    ->modifierIdNiveau($result['IdNiveau'])
                                    ->modifierClasseActuelle($result['ClasseActuelle'])
									->modifierStatut($result['Statut'])
                                    ->modifierNomPrenomsContactUrgence($result['NomPrenomsContactUrgence'])
									->modifierTelephoneContactUrgence($result['TelephoneContactUrgence']);
                $eleveListe[$result['Id']] = $eleve;
            }
            return $eleveListe;
        }
        
        public function modifierEleve($eleve) { 

			$NomPrenomsContactUrgence = "";
			$TelephoneContactUrgence = 0;

			if($eleve->obtenirNomPrenomsContactUrgence())
			{
				$NomPrenomsContactUrgence = $eleve->obtenirNomPrenomsContactUrgence();
			}

			if($eleve->obtenirTelephoneContactUrgence())
			{
				$TelephoneContactUrgence = $eleve->obtenirTelephoneContactUrgence();
			}

			if($eleve->obtenirClasseActuelle()){
				$this->modifierEleveAvecClasseRequete->execute(array(
					$eleve->obtenirMatricule(), 
					$eleve->obtenirNom(), 
					$eleve->obtenirPrenoms(),
					$eleve->obtenirSexe(), 
					$eleve->obtenirDateNaissance(), 
					$eleve->obtenirLieuNaissance(),
					$eleve->obtenirNationalite(), 
					$eleve->obtenirIdNiveau(), 
					$eleve->obtenirClasseActuelle(),
					$eleve->obtenirStatut(), 
					$NomPrenomsContactUrgence, 
					$TelephoneContactUrgence,
					$eleve->obtenirId()
				));
			}
			else{
				$this->modifierEleveRequete->execute(array(
					$eleve->obtenirMatricule(), 
					$eleve->obtenirNom(), 
					$eleve->obtenirPrenoms(),
					$eleve->obtenirSexe(), 
					$eleve->obtenirDateNaissance(), 
					$eleve->obtenirLieuNaissance(),
					$eleve->obtenirNationalite(), 
					$eleve->obtenirIdNiveau(), 
					$eleve->obtenirStatut(), 
					$NomPrenomsContactUrgence, 
					$TelephoneContactUrgence,
					$eleve->obtenirId()
				));
			}
            return $eleve;
        }
		
		public function ajouterValeur($idEleve, $attribut, $typeDonnee, $valeurDonnee) {
			$succes = true;
			
			if($typeDonnee == 'numerique'){
				$this->ajouterValeurNumeriqueRequete->execute(array($idEleve,$attribut,$valeurDonnee));
			}
			else if($typeDonnee == 'textuelle'){
				$this->ajouterValeurTextuelleRequete->execute(array($idEleve,$attribut,$valeurDonnee));
			}
			else if($typeDonnee == 'calendriere'){
				$this->ajouterValeurCalendriereRequete->execute(array($idEleve,$attribut,$valeurDonnee));
			}
			else if($typeDonnee == 'binaire'){
				$this->ajouterValeurBinaireRequete->execute(array($idEleve,$attribut,$valeurDonnee));
			}
			else if($typeDonnee == 'reference'){
				$this->ajouterReferenceRequete->execute(array($idEleve,$attribut,$valeurDonnee));
			}
			
			return $succes;
		}

		public function obtenirValeur($idEleve, $attribut, $typeDonnee) { 
			$valeurDonnee = null;
			
			if($typeDonnee == 'numerique'){
				$this->obtenirValeurNumeriqueRequete->execute(array($idEleve,$attribut));
				$result = $this->obtenirValeurNumeriqueRequete->fetch(PDO::FETCH_ASSOC);
				if($result){
					$valeurDonnee = $result['ValeurNumerique'];
				}
			}
			else if($typeDonnee == 'textuelle'){
				$this->obtenirValeurTextuelleRequete->execute(array($idEleve,$attribut));
				$result = $this->obtenirValeurTextuelleRequete->fetch(PDO::FETCH_ASSOC);
				if($result){
					$valeurDonnee = $result['ValeurTextuelle'];
				}
			}
			else if($typeDonnee == 'calendriere'){
				$this->obtenirValeurCalendriereRequete->execute(array($idEleve,$attribut));
				$result = $this->obtenirValeurCalendriereRequete->fetch(PDO::FETCH_ASSOC);
				if($result){
					$valeurDonnee = $result['DateFormatee'];
				}
			}
			else if($typeDonnee == 'binaire'){
				$this->obtenirValeurBinaireRequete->execute(array($idEleve,$attribut));
				$result = $this->obtenirValeurBinaireRequete->fetch(PDO::FETCH_ASSOC);
				if($result){
					$valeurDonnee = $result['DateFormatee'];
				}
			}
			else if($typeDonnee == 'reference'){
				$this->obtenirReferenceRequete->execute(array($idEleve,$attribut));
				$result = $this->obtenirReferenceRequete->fetch(PDO::FETCH_ASSOC);
				if($result){
					$valeurDonnee = $result['IdReference'];
				}
			}
			return $valeurDonnee;
		}

		public function modifierValeur($idEleve, $attribut, $typeDonnee, $valeurDonnee) {
			$succes = true;
			
			if($typeDonnee == 'numerique'){
				$this->modifierValeurNumeriqueRequete->execute(array($valeurDonnee,$idEleve,$attribut));
			}
			else if($typeDonnee == 'textuelle'){
				$this->modifierValeurTextuelleRequete->execute(array($valeurDonnee,$idEleve,$attribut));
			}
			else if($typeDonnee == 'calendriere'){
				$this->modifierValeurCalendriereRequete->execute(array($valeurDonnee,$idEleve,$attribut));
			}
			else if($typeDonnee == 'binaire'){
				$this->modifierValeurBinaireRequete->execute(array($valeurDonnee,$idEleve,$attribut));
			}
			else if($typeDonnee == 'reference'){
				$this->modifierReferenceRequete->execute(array($valeurDonnee,$idEleve,$attribut));
			}
			
			return $succes;
		}

		public function obtenirListeValeurs($idEleve) { 

			$listeValeurs = array();
			
			$this->obtenirListeValeursRequete->execute(array($idEleve));
			
			while($result = $this->obtenirListeValeursRequete->fetch(PDO::FETCH_ASSOC)){
				if($result['TypeDonnee'] == 'numerique'){
					$listeValeurs[$result['Attribut']] = $result['ValeurNumerique'];
				}
				else if($result['TypeDonnee'] == 'textuelle'){
					$listeValeurs[$result['Attribut']] = $result['ValeurTextuelle'];
				}
				else if($result['TypeDonnee'] == 'calendriere'){
					$listeValeurs[$result['Attribut']] = $result['ValeurCalendriere'];
				}
				else if($result['TypeDonnee'] == 'binaire'){
					$listeValeurs[$result['Attribut']] = $result['ValeurBinaire'];
				}
				else if($result['TypeDonnee'] == 'reference'){
					$listeValeurs[$result['Attribut']] = $result['IdReference'];
				}
			}
			
			return $listeValeurs;
		}

		public function supprimerValeur($idEleve, $attribut) {
			
			$succes = true;
			
			$this->supprimerValeurRequete->execute(array($idEleve, $attribut));
			
			return $succes;
		}
        
        public function ajouterRelationParent($relationParentEleve) {
            $this->ajouterRelationParentRequete->execute(array(
                $relationParentEleve->obtenirIdParent(), 
                $relationParentEleve->obtenirIdEleve(), 
                $relationParentEleve->obtenirType()
            ));
            return $relationParentEleve;
        }
        
        public function obtenirRelationParentParType($idEleve, $type) {
            $relationParentListe = array();
            $this->obtenirRelationParentParTypeRequete->execute(array(
                $idEleve,
                $type
            ));
			$index = 0;
            while ($result = $this->obtenirRelationParentParTypeRequete->fetch(PDO::FETCH_ASSOC))
            {
                $relationParentEleve = RelationParentEleve::create()
                                    ->modifierIdParent($result['IdParent'])
                                    ->modifierIdEleve($result['IdEleve'])
                                    ->modifierType($result['Type']);
				$index++;
                $relationParentListe[$index] = $relationParentEleve;
            }
            return $relationParentListe;
        }
        
        public function obtenirListeRelationParent($idEleve) {
            $relationParentListe = array();
            $this->obtenirListeRelationParentRequete->execute(array(
                $idEleve
            ));
			$index = 0;
            while ($result = $this->obtenirListeRelationParentRequete->fetch(PDO::FETCH_ASSOC))
            {
                $relationParentEleve = RelationParentEleve::create()
                                    ->modifierIdParent($result['IdParent'])
                                    ->modifierIdEleve($result['IdEleve'])
                                    ->modifierType($result['Type']);
				$index++;
                $relationParentListe[$index] = $relationParentEleve;
            }
            return $relationParentListe;
        }
        
        public function supprimerRelationParent($idEleve) {
            $this->supprimerRelationParentRequete->execute(array(
                $idEleve
            ));
            return $idEleve;
        }
        
        public function ajouterHistoriqueScolarite($historiqueScolarite) {
            $this->ajouterHistoriqueScolariteRequete->execute(array(
                $historiqueScolarite->obtenirIdEleve(),
                $historiqueScolarite->obtenirNomEtablissement(), 
                $historiqueScolarite->obtenirAnneeDebut(), 
                $historiqueScolarite->obtenirAnneeFin(), 
                $historiqueScolarite->obtenirSection(), 
                $historiqueScolarite->obtenirNiveau()
            ));
            $result = $this->ajouterHistoriqueScolariteRequete->fetch(PDO::FETCH_ASSOC);
            return $historiqueScolarite->modifierId($result['Id']);
        }
        
        public function obtenirHistoriqueScolarite($idEleve) {
            $historiqueScolariteListe = array();
            $this->obtenirHistoriqueScolariteRequete->execute(array(
                $idEleve
            ));
			$index = 0;
            while ($result = $this->obtenirHistoriqueScolariteRequete->fetch(PDO::FETCH_ASSOC))
            {
				$historiqueScolarite = HistoriqueScolarite::create()
									->modifierId($result['Id'])
									->modifierIdEleve($result['IdEleve'])
									->modifierNomEtablissement($result['NomEtablissement'])
									->modifierAnneeDebut($result['AnneeDebut'])
									->modifierAnneeFin($result['AnneeFin'])
									->modifierSection($result['Section'])
									->modifierNiveau($result['Niveau']);
				$index++;
                $historiqueScolariteListe[$index] = $historiqueScolarite;
            }
            return $historiqueScolariteListe;
        }
		
        public function modifierHistoriqueScolarite($historiqueScolarite) {
            $this->modifierHistoriqueScolariteRequete->execute(array(
                $historiqueScolarite->obtenirIdEleve(), 
                $historiqueScolarite->obtenirNomEtablissement(), 
                $historiqueScolarite->obtenirAnneeDebut(), 
                $historiqueScolarite->obtenirAnneeFin(), 
                $historiqueScolarite->obtenirSection(), 
                $historiqueScolarite->obtenirNiveau(), 
                $historiqueScolarite->obtenirId()
            ));
            return $historiqueScolarite;
        }
        
        public function supprimerHistoriqueScolarite($id) {
            $this->supprimerHistoriqueScolariteRequete->execute(array(
                $id
            ));
            return $id;
        }
        
        public function obtenirFicheSante($idEleve) { 
            $ficheSante = null;
            $this->obtenirFicheSanteRequete->execute(array($idEleve));
            $result = $this->obtenirFicheSanteRequete->fetch(PDO::FETCH_ASSOC);
            if ($result)
            {
                $ficheSante = FicheSante::create()
					->modifierId($result['Id'])
					->modifierIdEleve($result['IdEleve'])
					->modifierPoids($result['Poids'])
					->modifierTaille($result['Taille'])
					->modifierProblemesMedicauxFamille($result['ProblemesMedicauxFamille'])
					->modifierDifficultesEnfance($result['DifficultesEnfance'])
					->modifierCrisesPaludisme($result['CrisesPaludisme'])
					->modifierDifficultesParticulieresActuelles($result['DifficultesParticulieresActuelles'])
					->modifierTraitementMedicalActuel($result['TraitementMedicalActuel'])
					->modifierMedecineTraditionnelle($result['MedecineTraditionnelle'])
					->modifierInterventionsChirurgicales($result['InterventionsChirurgicales'])
					->modifierMaladiesAnterieures($result['MaladiesAnterieures'])
					->modifierAllergiesMedicaments($result['AllergiesMedicaments'])
					->modifierAllergiesAliments($result['AllergiesAliments'])
					->modifierAutresAllergies($result['AutresAllergies'])
					->modifierVaccinationsEffectuees($result['VaccinationsEffectuees'])
					->modifierNomCompletMedecin($result['NomCompletMedecin'])
					->modifierAdresseMedecin($result['AdresseMedecin'])
					->modifierTelephoneMedecin($result['TelephoneMedecin'])
					->modifierEtablissementSoinsSouhaite($result['EtablissementSoinsSouhaite']);
            }
			else
			{
				$this->ajouterFicheSanteRequete->execute(array(
					$idEleve
				));
				$result = $this->ajouterFicheSanteRequete->fetch(PDO::FETCH_ASSOC);
				$ficheSante = FicheSante::create()
						->modifierId($result['Id'])
						->modifierIdEleve($idEleve);
			}
            return $ficheSante;
        }

        public function modifierFicheSante($ficheSante) {
			$this->modifierFicheSanteRequete->execute(array(
				$ficheSante->obtenirPoids() ? $ficheSante->obtenirPoids() : "",
				$ficheSante->obtenirTaille() ? $ficheSante->obtenirTaille() : "",
                $ficheSante->obtenirProblemesMedicauxFamille() ? $ficheSante->obtenirProblemesMedicauxFamille() : "", 
                $ficheSante->obtenirDifficultesEnfance() ? $ficheSante->obtenirDifficultesEnfance() : "", 
                $ficheSante->obtenirCrisesPaludisme() ? $ficheSante->obtenirCrisesPaludisme() : "", 
                $ficheSante->obtenirDifficultesParticulieresActuelles() ? $ficheSante->obtenirDifficultesParticulieresActuelles() : "", 
                $ficheSante->obtenirTraitementMedicalActuel() ? $ficheSante->obtenirTraitementMedicalActuel() : "", 
                $ficheSante->obtenirMedecineTraditionnelle() ? $ficheSante->obtenirMedecineTraditionnelle() : "", 
                $ficheSante->obtenirInterventionsChirurgicales() ? $ficheSante->obtenirInterventionsChirurgicales() : "", 
                $ficheSante->obtenirMaladiesAnterieures() ? $ficheSante->obtenirMaladiesAnterieures() : "", 
                $ficheSante->obtenirAllergiesMedicaments() ? $ficheSante->obtenirAllergiesMedicaments() : "", 
                $ficheSante->obtenirAllergiesAliments() ? $ficheSante->obtenirAllergiesAliments() : "", 
                $ficheSante->obtenirAutresAllergies() ? $ficheSante->obtenirAutresAllergies() : "", 
                $ficheSante->obtenirVaccinationsEffectuees() ? $ficheSante->obtenirVaccinationsEffectuees() : "", 
                $ficheSante->obtenirNomCompletMedecin() ? $ficheSante->obtenirNomCompletMedecin() : "", 
                $ficheSante->obtenirAdresseMedecin() ? $ficheSante->obtenirAdresseMedecin() : "", 
                $ficheSante->obtenirTelephoneMedecin() ? $ficheSante->obtenirTelephoneMedecin() : 0, 
                $ficheSante->obtenirEtablissementSoinsSouhaite() ? $ficheSante->obtenirEtablissementSoinsSouhaite() : "", 
                $ficheSante->obtenirId()
            ));
            return $ficheSante;
        }
        
        public function ajouterInscription($idEleve, $idClasse, $statut) {
            $this->ajouterInscriptionRequete->execute(array(
                $idEleve, 
                $idClasse, 
                $statut
            ));
            return $idEleve;
        }
		
        public function obtenirInscriptionsParClasse($idClasse) { 
            $eleveListe = array();
            $this->obtenirInscriptionsParClasseRequete->execute(array(
                $idClasse
            ));
            while ($result = $this->obtenirInscriptionsParClasseRequete->fetch(PDO::FETCH_ASSOC))
            {
                $eleve = Eleve::create()
                                    ->modifierId($result['Id'])
                                    ->modifierMatricule($result['Matricule'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierPrenoms($result['Prenoms'])
									->modifierSexe($result['Sexe'])
                                    ->modifierDateNaissance($result['DateNaissance'])
                                    ->modifierLieuNaissance($result['LieuNaissance'])
                                    ->modifierNationalite($result['Nationalite'])
                                    ->modifierIdNiveau($result['IdNiveau'])
                                    ->modifierClasseActuelle($result['ClasseActuelle'])
									->modifierStatut($result['Statut'])
                                    ->modifierNomPrenomsContactUrgence($result['NomPrenomsContactUrgence'])
									->modifierTelephoneContactUrgence($result['TelephoneContactUrgence']);
                $eleveListe[$result['Id']] = $eleve;
            }
            return $eleveListe;
        }
		
        public function terminerInscription($idEleve) {
            $this->terminerInscriptionRequete->execute(array(
                $idEleve
            ));
            return $idEleve;
        }
        
        public function supprimerInscription($idEleve, $idClasse) {
            $this->supprimerInscriptionRequete->execute(array(
                $idEleve, 
                $idClasse
            ));
            return $idEleve;
        }
        
        public function supprimerInscriptions($idClasse) {
            $this->updateInscriptionsRequete->execute(array(
                $idClasse
            ));
            $this->supprimerInscriptionsRequete->execute(array(
                $idClasse
            ));
            return $idClasse;
        }
		
        public function existeInscription($idEleve, $idClasse) {
            $inscriptionExist = false;
            $this->existeInscriptionRequete->execute(array($idEleve, $idClasse));
            $nRows = $this->existeInscriptionRequete->fetchColumn();

            if ($nRows)
            {
                $inscriptionExist = true;
            }
            return $inscriptionExist;
        }

        public function obtenirClasseActuelle($idEleve){
			$classeActuelle = null;

			$this->obtenirClasseActuelleRequete->execute(array($idEleve));
			$result = $this->obtenirClasseActuelleRequete->fetch(PDO::FETCH_ASSOC);
			if($result){
				$classeActuelle = $result['IdClasse'];
			}
            return $classeActuelle;
        }
		
        public function ajouterAbonnement($idFrais, $idEleve, $montantTotal, $reduction, $idAnneeScolaire, $typeFrais, $frequenceFrais) {
			
			$reduction = $reduction ? $reduction : 0;
			$partAmbassade = floor($montantTotal * $reduction / 100);
			$partParent = $montantTotal - $partAmbassade;

            $this->supprimerAbonnementActifExistantRequete->execute(array(
                $idEleve, 
                $idAnneeScolaire,
				$typeFrais,
				$frequenceFrais
            ));
			
            $this->supprimerInscriptionActifExistantRequete->execute(array(
                $idEleve, 
                $idAnneeScolaire
            ));
			
            $this->supprimerInfoClasseExistantRequete->execute(array(
                $idEleve
            ));
			
            $this->ajouterAbonnementRequete->execute(array(
                $idFrais, 
                $idEleve, 
                $reduction,
				$partParent,
				$partAmbassade,
				$montantTotal,
				$partParent,
				'actif'
            ));
            return $idFrais;
        }
		
        public function modifierAbonnement($idFrais, $idEleve, $montantTotal, $reduction) {
			
			$reduction = $reduction ? $reduction : 0;
			$partAmbassade = floor($montantTotal * $reduction / 100);
			$partParent = $montantTotal - $partAmbassade;

            $this->existeAbonnementRequete->execute(array($idFrais, $idEleve));
			$result = $this->existeAbonnementRequete->fetch(PDO::FETCH_ASSOC);
			if($result){
				$priorPartParent = $result['PartParent'];
				$reliquat = $result['Reliquat'];
				
				if($priorPartParent == $reliquat)
				{
					$this->modifierAbonnementRequete->execute(array(
						$reduction,
						$partParent,
						$partAmbassade,
						$montantTotal,
						$partParent,
						'actif',
						$idFrais, 
						$idEleve
					));
				}
				else
				{
					$balance = $priorPartParent - $reliquat;
					
					$this->modifierAbonnementRequete->execute(array(
						$reduction,
						$partParent,
						$partAmbassade,
						$montantTotal,
						$partParent - $balance,
						'actif',
						$idFrais, 
						$idEleve
					));
				}
			}
            return $idFrais;
		}
		
		public function obtenirAbonnementsParFraisEtEleveRequete($idEleve, $idFrais) { 
            $litseInfos = array();
			$this->obtenirAbonnementsParFraisEtEleveRequete->execute(array(
				$idEleve,
				$idFrais
			));

			$result = $this->obtenirAbonnementsParFraisEtEleveRequete->fetch(PDO::FETCH_ASSOC);

            if ($result)
            {
				$litseInfos['Montant'] = $result['Montant'];
				$litseInfos['Reduction'] = $result['Reduction'];
			}
			
            return $litseInfos;
		}
        
		public function obtenirAbonnementsParFrais($idFrais) { 
            $eleveListe = array();
			$this->obtenirAbonnementsParFraisRequete->execute(array(
				$idFrais
			));
			while ($eleves = $this->obtenirAbonnementsParFraisRequete->fetch(PDO::FETCH_ASSOC))
			{
				$eleve = Eleve::create()
									->modifierId($eleves['Id'])
									->modifierMatricule($eleves['Matricule'])
									->modifierNom($eleves['Nom'])
									->modifierPrenoms($eleves['Prenoms'])
									->modifierSexe($eleves['Sexe'])
									->modifierDateNaissance($eleves['DateNaissance'])
									->modifierLieuNaissance($eleves['LieuNaissance'])
									->modifierNationalite($eleves['Nationalite'])
									->modifierIdNiveau($eleves['IdNiveau'])
									->modifierClasseActuelle($eleves['ClasseActuelle'])
									->modifierStatut($eleves['Statut'])
									->modifierNomPrenomsContactUrgence($eleves['NomPrenomsContactUrgence'])
									->modifierTelephoneContactUrgence($eleves['TelephoneContactUrgence'])
									->modifierMontant($eleves['Montant'])
									->modifierReduction($eleves['Reduction']);
				$eleveListe[$eleves['Id']] = $eleve;
			}
			
            return $eleveListe;
		}
        
        public function existeAbonnement($idFrais, $idEleve) {
            $abonnementExist = false;
            $this->existeAbonnementRequete->execute(array($idFrais, $idEleve));
            $nRows = $this->existeAbonnementRequete->fetchColumn();

            if ($nRows)
            {
                $abonnementExist = true;
            }
            return $abonnementExist;
        }
        
        public function supprimerAbonnement($idFrais, $idEleve) {
            $this->supprimerEncaissementsRequete->execute(array(
                $idFrais, 
                $idEleve
            ));
            $this->supprimerRemboursementsRequete->execute(array(
                $idFrais, 
                $idEleve
            ));
            $this->supprimerAbonnementRequete->execute(array(
                $idFrais, 
                $idEleve
            ));
            return $idEleve;
        }
		
		public function supprimerAbonnements($idFrais, $listeAffectations){
			$requeteSQL = "DELETE FROM Facture WHERE IdFrais = ? AND IdEleve NOT IN ('00000000-0000-0000-0000-000000000000'";
			
			$tableAffectations = explode(';', $listeAffectations);
			
			foreach ($tableAffectations as $affectation) {
				if(!empty($affectation)){
					list($index, $idEleve) = explode(":", $affectation);
					$requeteSQL = $requeteSQL . ", '" . $idEleve . "' ";
				}
			}
			
			$requeteSQL = $requeteSQL . ")";
			
			$requete = $this->objetConnexion->prepare($requeteSQL);
			$requete->execute(array(
                $idFrais
            ));
			$requete = null;
			return true;
		}

		public function construireListeElevesRequete($critere, $condition) {
			
			if (isset($critere->numeroUniquement)) {
				$requeteSQL = "SELECT DISTINCT P.TelephonePortable";
			}
			else if (isset($critere->emailUniquement)) {
				$requeteSQL = "SELECT DISTINCT P.Email";
			}
			else if (isset($critere->liste)) {
				$requeteSQL = "SELECT DISTINCT (SELECT SUBSTRING((SELECT ', ' + TelephonePortable AS 'data()' FROM (SELECT CONVERT(varchar, TelephonePortable) AS TelephonePortable FROM Parent Pa LEFT JOIN RelationParentEleve Rpa ON Pa.Id = RPa.IdParent WHERE RPa.IdEleve = E.Id ) T FOR XML PATH('') ), 2 , 9999)) As TelephonesParents, E.Id, E.Matricule, E.Nom, E.Prenoms, E.Sexe, CONVERT(varchar(11), E.DateNaissance, 103) AS DateNaissance, E.LieuNaissance, E.Nationalite, E.IdNiveau, E.ClasseActuelle, E.Statut, E.NomPrenomsContactUrgence, E.TelephoneContactUrgence, E.DateCreation";
			} 
			else {
				$requeteSQL = "SELECT COUNT(DISTINCT E.Id) AS Nombre";
			}

			$requeteSQL = $requeteSQL .	" FROM Eleve E LEFT JOIN RelationParentEleve RPE ON E.Id = RPE.IdEleve LEFT JOIN Parent P ON RPE.IdParent = P.Id LEFT JOIN Facture F ON E.Id = F.IdEleve WHERE 1=1 ";
			
			if ($condition && 'listeAffectes' == $condition) {
				$requeteSQL = $requeteSQL . " AND E.Id IN (SELECT IdEleve FROM Inscription WHERE IdClasse = :idClasse AND Statut = 'actuelle') ";
			}
			if ($condition && 'listeAAffecter' == $condition) {
				$requeteSQL = $requeteSQL . " AND E.Statut IN ('aInscrire', 'aReinscrire', 'enInscription') ";
			}
			if ($condition && 'listeSansAbonnement' == $condition) {
				$requeteSQL = $requeteSQL . " AND E.Statut IN ('aInscrire', 'aReinscrire', 'enInscription', 'inscrit') AND E.Id NOT IN (SELECT IdEleve FROM Facture WHERE IdFrais = :idFrais) ";
			}
			if ($condition && 'listeAvecAbonnement' == $condition) {
				$requeteSQL = $requeteSQL . " AND F.IdFrais = :idFrais ";
			}

			if (isset($critere->id)) {
				$requeteSQL = $requeteSQL . " AND E.Id = :id ";
			}
			if (isset($critere->matricule)) {
				$critere->matricule = '%' . $critere->matricule . '%';
				$requeteSQL = $requeteSQL . " AND E.Matricule LIKE :matricule ";
			}
			if (isset($critere->nom)) {
				$critere->nom = '%' . $critere->nom . '%';
				$requeteSQL = $requeteSQL . " AND E.Nom LIKE :nom ";
			}
			if (isset($critere->prenoms)) {
				$critere->prenoms = '%' . $critere->prenoms . '%';
				$requeteSQL = $requeteSQL . " AND E.Prenoms LIKE :prenoms ";
			}
			if (isset($critere->sexe)) {
				$requeteSQL = $requeteSQL . " AND E.Sexe = :sexe ";
			}
			if (isset($critere->dateNaissance)) {
				$requeteSQL = $requeteSQL . " AND E.DateNaissance = CONVERT(datetime, :dateNaissance, 103) ";
			}
			if (isset($critere->lieuNaissance)) {
				$requeteSQL = $requeteSQL . " AND E.LieuNaissance = :lieuNaissance ";
			}
			if (isset($critere->nationalite)) {
				$requeteSQL = $requeteSQL . " AND (E.Nationalite = :nationalite OR E.LieuNaissance = :nationalite2 OR E.Id IN (SELECT IdEleve FROM EleveExtension WHERE Attribut = 'secondeNationalite' AND ValeurTextuelle = :nationalite3))";
			}
			if (isset($critere->idSection)) {
				$requeteSQL = $requeteSQL . " AND E.IdNiveau IN (SELECT Id FROM Niveau WHERE IdSection = :idSection) ";
			}
			if (isset($critere->idNiveau)) {
				$requeteSQL = $requeteSQL . " AND E.IdNiveau = :idNiveau ";
			}
			if (isset($critere->classeActuelle)) {
				$requeteSQL = $requeteSQL . " AND E.ClasseActuelle = :classeActuelle ";
			}
			if (isset($critere->statut)) {
				$requeteSQL = $requeteSQL . " AND E.Statut = :statut ";
			}
			else{
				$requeteSQL = $requeteSQL . " AND E.Statut <> 'desinscrit' ";
			}
			if (isset($critere->telephone)) {
				$requeteSQL = $requeteSQL . " AND (E.TelephoneContactUrgence LIKE :telephone1 OR P.TelephonePortable LIKE :telephone2 OR P.TelephoneFixe LIKE :telephone3) ";
			}
			if (isset($critere->parent)) {
				$requeteSQL = $requeteSQL . " AND P.Id = :parent ";
			}
			if (isset($critere->cantine)) {
				if($critere->cantine == "inscrits"){
					$requeteSQL = $requeteSQL . " AND E.Statut IN ('aInscrire', 'aReinscrire', 'enInscription', 'inscrit') AND E.Id IN (SELECT DISTINCT IdEleve FROM Facture WHERE IdFrais IN (SELECT Id FROM Frais WHERE Type = 'cantine' AND IdAnneeScolaire IN (SELECT Id FROM AnneeScolaire WHERE Statut = 'enCours' OR Statut = 'suivante' OR Statut = 'aFermer'))) ";
				}
				else if($critere->cantine == "nonInscrits"){
					$requeteSQL = $requeteSQL . " AND E.Statut IN ('aInscrire', 'aReinscrire', 'enInscription', 'inscrit') AND E.Id NOT IN (SELECT DISTINCT IdEleve FROM Facture WHERE IdFrais IN (SELECT Id FROM Frais WHERE Type = 'cantine' AND IdAnneeScolaire IN (SELECT Id FROM AnneeScolaire WHERE Statut = 'enCours' OR Statut = 'suivante' OR Statut = 'aFermer'))) ";
				}
			}
			if (isset($critere->boursier)) {
				if($critere->boursier == "boursiers"){
					$requeteSQL = $requeteSQL . " AND E.Id IN (SELECT IdEleve FROM EleveExtension WHERE Attribut = 'reductionBoursiere' AND ValeurNumerique <> 0) ";
				}
				else if($critere->boursier == "nonboursiers"){
					$requeteSQL = $requeteSQL . " AND E.Id IN (SELECT IdEleve FROM EleveExtension WHERE Attribut = 'reductionBoursiere' AND ValeurNumerique = 0) ";
				}
			}
			if (isset($critere->statutNational)) {
				if($critere->statutNational == "francais"){
					$requeteSQL = $requeteSQL . " AND E.Id IN (SELECT IdEleve FROM EleveExtension WHERE Attribut = 'statutNational' AND ValeurTextuelle = 'Francais') ";
				}
				else if($critere->statutNational == "national"){
					$requeteSQL = $requeteSQL . " AND E.Id IN (SELECT IdEleve FROM EleveExtension WHERE Attribut = 'statutNational' AND ValeurTextuelle = 'National') ";
				}
				else if($critere->statutNational == "etranger"){
					$requeteSQL = $requeteSQL . " AND E.Id IN (SELECT IdEleve FROM EleveExtension WHERE Attribut = 'statutNational' AND ValeurTextuelle = 'Étranger Tier')";
				}
			}
			if (isset($critere->binationaux)) {
				if($critere->binationaux == "avec"){
					$requeteSQL = $requeteSQL . " AND ((E.Nationalite = 'France' AND E.Id IN (SELECT IdEleve FROM EleveExtension WHERE Attribut = 'secondeNationalite' AND ValeurTextuelle = 'Mali')) OR (E.Nationalite = 'Mali' AND E.Id IN (SELECT IdEleve FROM EleveExtension WHERE Attribut = 'secondeNationalite' AND ValeurTextuelle = 'France'))) ";
				}
				else if($critere->binationaux == "sans"){
					$requeteSQL = $requeteSQL . " AND (E.Nationalite = 'France' AND E.Id NOT IN (SELECT IdEleve FROM EleveExtension WHERE Attribut = 'secondeNationalite' AND ValeurTextuelle = 'Mali')) ";
				}
			}
			if (isset($critere->ressortissantUE)) {
				if($critere->ressortissantUE == "ressortissants"){
					$requeteSQL = $requeteSQL . " AND E.Id IN (SELECT IdEleve FROM EleveExtension WHERE Attribut = 'ressortissantUE' AND ValeurNumerique = 1) ";
				}
				if($critere->ressortissantUE == "ressortissantsNonFrancais"){
					$requeteSQL = $requeteSQL . " AND E.Id IN (SELECT IdEleve FROM EleveExtension WHERE Attribut = 'ressortissantUE' AND ValeurNumerique = 1) AND E.Nationalite <> 'France' ";
				}
				else if($critere->ressortissantUE == "nonressortissants"){
					$requeteSQL = $requeteSQL . " AND E.Id IN (SELECT IdEleve FROM EleveExtension WHERE Attribut = 'ressortissantUE' AND ValeurNumerique = 0) ";
				}
			}
			if (isset($critere->repriseNiveau)) {
				if($critere->repriseNiveau == "reprise"){
					$requeteSQL = $requeteSQL . " AND E.Id IN (SELECT IdEleve FROM EleveExtension WHERE Attribut = 'repriseNiveau' AND ValeurNumerique = 1) ";
				}
				else if($critere->repriseNiveau == "continuite"){
					$requeteSQL = $requeteSQL . " AND E.Id IN (SELECT IdEleve FROM EleveExtension WHERE Attribut = 'repriseNiveau' AND ValeurNumerique = 0) ";
				};
			}
			if (isset($critere->anciennete)) {
				if($critere->anciennete == "ancien"){
					$requeteSQL = $requeteSQL . " AND E.Id IN (SELECT IdEleve FROM Inscription WHERE Statut = 'ancienne')";
				}
				else if($critere->anciennete == "nouveau"){
					
					$requeteSQL = $requeteSQL . " AND E.Id NOT IN (SELECT IdEleve FROM Inscription WHERE Statut = 'ancienne')";
				}
			}
			if (!isset($critere->numeroUniquement) && !isset($critere->emailUniquement)) {
				if (isset($critere->liste)) {
					$requeteSQL = $requeteSQL . " ORDER BY E.Nom ";
				}
				if (isset($critere->ligneParPage)) {
					$requeteSQL = $requeteSQL . " OFFSET :poffset ROWS FETCH NEXT :perpage ROWS ONLY";
				}
			}

			$requete = $this->objetConnexion->prepare($requeteSQL);

			if ($condition && 'listeAffectes' == $condition) {
				$requete->bindValue(':idClasse', $critere->idClasse, PDO::PARAM_STR);
			}
			if ($condition && 'listeSansAbonnement' == $condition) {
				$requete->bindValue(':idFrais', $critere->idFrais, PDO::PARAM_STR);
			}
			if ($condition && 'listeAvecAbonnement' == $condition) {
				$requete->bindValue(':idFrais', $critere->idFrais, PDO::PARAM_STR);
			}
			if (isset($critere->id)) {
				$requete->bindValue(':id', $critere->id, PDO::PARAM_STR);
			}
			if (isset($critere->matricule)) {
				$requete->bindValue(':matricule', $critere->matricule, PDO::PARAM_STR);
			}
			if (isset($critere->nom)) {
				$requete->bindValue(':nom', $critere->nom, PDO::PARAM_STR);
			}
			if (isset($critere->prenoms)) {
				$requete->bindValue(':prenoms', $critere->prenoms, PDO::PARAM_STR);
			}
			if (isset($critere->sexe)) {
				$requete->bindValue(':sexe', $critere->sexe, PDO::PARAM_STR);
			}
			if (isset($critere->dateNaissance)) {
				$requete->bindValue(':dateNaissance', $critere->dateNaissance, PDO::PARAM_STR);
			}
			if (isset($critere->lieuNaissance)) {
				$requete->bindValue(':lieuNaissance', $critere->lieuNaissance, PDO::PARAM_STR);
			}
			if (isset($critere->nationalite)) {
				$requete->bindValue(':nationalite', $critere->nationalite, PDO::PARAM_STR);
				$requete->bindValue(':nationalite2', $critere->nationalite, PDO::PARAM_STR);
				$requete->bindValue(':nationalite3', $critere->nationalite, PDO::PARAM_STR);
			}
			if (isset($critere->idSection)) {
				$requete->bindValue(':idSection', $critere->idSection, PDO::PARAM_STR);
			}
			if (isset($critere->idNiveau)) {
				$requete->bindValue(':idNiveau', $critere->idNiveau, PDO::PARAM_STR);
			}
			if (isset($critere->classeActuelle)) {
				$requete->bindValue(':classeActuelle', $critere->classeActuelle, PDO::PARAM_STR);
			}
			if (isset($critere->statut)) {
				$requete->bindValue(':statut', $critere->statut, PDO::PARAM_STR);
			}
			if (isset($critere->telephone)) {
				$requete->bindValue(':telephone1', $critere->telephone . '%', PDO::PARAM_STR);
				$requete->bindValue(':telephone2', $critere->telephone . '%', PDO::PARAM_STR);
				$requete->bindValue(':telephone3', $critere->telephone . '%', PDO::PARAM_STR);
			}
			if (isset($critere->parent)) {
				$requete->bindValue(':parent', $critere->parent, PDO::PARAM_STR);
			}
			if (!isset($critere->numeroUniquement) && !isset($critere->emailUniquement)) {
				if (isset($critere->ligneParPage)) {
					$requete->bindValue(':poffset', ($critere->numPage - 1) * $critere->ligneParPage, PDO::PARAM_INT);
					$requete->bindValue(':perpage', $critere->ligneParPage, PDO::PARAM_INT);
				}
			}
			return $requete;
		}

		public function obtenirNombreElevesFiltre($critere) {
			$requete = $this->construireListeElevesRequete($critere, null);
			$requete->execute();
			$result = $requete->fetch(PDO::FETCH_ASSOC);
			$requete = null;
			return $result['Nombre'];
		}
		
		public function obtenirListeElevesFiltre($critere) { 
			$etudiantListe = array();
			$critere->liste = true;
			$requete = $this->construireListeElevesRequete($critere, null);
			$requete->execute();
			$Index = 0;
			while ($result = $requete->fetch(PDO::FETCH_ASSOC))
			{
				$etudiantListe[$Index++] = $this->convertirEnEleve($result);
			}
			$requete = null;
			return $etudiantListe;
		}

		public function obtenirNombreElevesAAffecter($critere) {
			$requete = $this->construireListeElevesRequete($critere, 'listeAAffecter');
			$requete->execute();
			$result = $requete->fetch(PDO::FETCH_ASSOC);			
			$requete = null;
			return $result['Nombre'];
		}
		
		public function obtenirListeElevesAffectes($critere) { 
			$etudiantListe = array();
			$critere->liste = true;
			$requete = $this->construireListeElevesRequete($critere, 'listeAffectes');
			$requete->execute();
			while ($result = $requete->fetch(PDO::FETCH_ASSOC))
			{
				$etudiantListe[$result['Id']] = $this->convertirEnEleve($result);
			}
			$requete = null;
			return $etudiantListe;
		}
		
		public function obtenirListeElevesAAffecter($critere) { 
			$etudiantListe = array();
			$critere->liste = true;
			$requete = $this->construireListeElevesRequete($critere, 'listeAAffecter');
			$requete->execute();
			while ($result = $requete->fetch(PDO::FETCH_ASSOC))
			{
				$etudiantListe[$result['Id']] = $this->convertirEnEleve($result);
			}
			$requete = null;
			return $etudiantListe;
		}
		
		public function obtenirListeElevesSansAbonnement($critere) { 
			$etudiantListe = array();
			$critere->liste = true;
			$requete = $this->construireListeElevesRequete($critere, 'listeSansAbonnement');
			$requete->execute();
			while ($result = $requete->fetch(PDO::FETCH_ASSOC))
			{
				$etudiantListe[$result['Id']] = $this->convertirEnEleve($result);
			}
			$requete = null;
			return $etudiantListe;
		}
		
		public function obtenirListeElevesAvecAbonnement($critere) { 
			$etudiantListe = array();
			$critere->liste = true;
			$requete = $this->construireListeElevesRequete($critere, 'listeAvecAbonnement');
			$requete->execute();
			while ($result = $requete->fetch(PDO::FETCH_ASSOC))
			{
				$etudiantListe[$result['Id']] = $this->convertirEnEleve($result);
			}
			$requete = null;
			return $etudiantListe;
		}

		private function convertirEnEleve($result) {

			if($result == null)
			{
				return null;
			}

			$eleve = Eleve::create()
			->modifierId($result['Id'])
			->modifierMatricule($result['Matricule'])
			->modifierNom($result['Nom'])
			->modifierPrenoms($result['Prenoms'])
			->modifierSexe($result['Sexe'])
			->modifierDateNaissance($result['DateNaissance'])
			->modifierLieuNaissance($result['LieuNaissance'])
			->modifierNationalite($result['Nationalite'])
			->modifierIdNiveau($result['IdNiveau'])
			->modifierClasseActuelle($result['ClasseActuelle'])
			->modifierStatut($result['Statut'])
			->modifierNomPrenomsContactUrgence($result['NomPrenomsContactUrgence'])
			->modifierTelephonesParents($result['TelephonesParents']);

			if($result['TelephonePortable'])
			{
				$eleve->modifierTelephoneContactUrgence($result['TelephonePortable']);
			}
			else if($result['Email'])
			{
				$eleve->modifierEmail($result['Email']);
			}
			else
			{
				$eleve->modifierTelephoneContactUrgence($result['TelephoneContactUrgence']);
			
				$VilleNaissance = $this->obtenirValeur($eleve->obtenirId(), 'villeNaissance', 'textuelle');
				$ReductionBoursiere = $this->obtenirValeur($eleve->obtenirId(), 'reductionBoursiere', 'numerique');
				$SecondeNationalite = $this->obtenirValeur($eleve->obtenirId(), 'secondeNationalite', 'textuelle');
				$StatutNational = $this->obtenirValeur($eleve->obtenirId(), 'statutNational', 'textuelle');
				$RessortissantUE = $this->obtenirValeur($eleve->obtenirId(), 'ressortissantUE', 'numerique');
				$RepriseNiveau = $this->obtenirValeur($eleve->obtenirId(), 'repriseNiveau', 'numerique');
				
				if($VilleNaissance)
				{
					$eleve->modifierVilleNaissance($VilleNaissance);
				}
				if($ReductionBoursiere)
				{
					$eleve->modifierReductionBoursiere($ReductionBoursiere);
				}
				if($SecondeNationalite)
				{
					$eleve->modifierSecondeNationalite($SecondeNationalite);
				}
				if($StatutNational)
				{
					$eleve->modifierStatutNational($StatutNational);
				}
				if($RessortissantUE)
				{
					$eleve->modifierRessortissantUE($RessortissantUE);
				}
				if($RepriseNiveau)
				{
					$eleve->modifierRepriseNiveau($RepriseNiveau);
				}
			}
			
			return $eleve;
		}
        
        public function desinscrireEleve($idEleve) {
            $this->desinscrireInscriptionEleveRequete->execute(array(
                $idEleve
            ));
            $this->desinscrireAbonnementEleveRequete->execute(array(
                $idEleve
            ));
        }
        
        public function supprimerEleve($idEleve) {
            $this->supprimerEleveRequete->execute(array(
                $idEleve,
                $idEleve,
                $idEleve,
                $idEleve,
                $idEleve,
                $idEleve,
                $idEleve,
                $idEleve,
                $idEleve
            ));
        }
	}
?>
