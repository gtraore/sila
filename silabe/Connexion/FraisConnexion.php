<?php
    class FraisConnexion {

        private $objetConnexion;
        private $insererFraisRequete;
        private $insererFraisCompletRequete;
        private $obtenirFraisParIdRequete;
        private $obtenirFraisListeRequete;
        private $obtenirFraisInactifListeRequete;
		private $obtenirListeFraisPourSelectionRequete;
		private $obtenirFraisPourEleveRequete;
		private $obtenirListeFraisParEleveRequete;
		private $obtenirListeFraisParEleveParAnneeRequete;
        private $existeFraisGeneralRequete;
        private $existeFraisSpecifiqueRequete;
        private $existeAutreFraisGeneralRequete;
        private $existeAutreFraisSpecifiqueRequete;
        private $modifierFraisRequete;
        private $modifierFraisCompletRequete;
		
		private $existeEncaissementAmbassadeRequete;
        private $obtenirEncaissementParIdRequete;
        private $obtenirRemboursementParIdRequete;
		private $obtenirInfosAnneeRequete;
		private $obtenirNombreEncaissementsRequete;
        private $encaisserFraisRequete;
		private $encaisserFraisAmbassadeRequete;
        private $rembourserFraisRequete;
		private $modifierEncaissementFraisRequete;
		private $modifierRemboursementFraisRequete;
        private $obtenirListeTransactionsParEleveRequete;
		private $obtenirListeTransactionsParEleveParAnneeRequete;
		
		private $obtenirFactureParIdRequete;
		private $obtenirFactureAnnuelleParEleveEtParFraisRequete;
		private $obtenirFactureTrimestrielleParEleveEtParFraisRequete;
		private $obtenirFactureAnnuelleParFactureEtParFraisRequete;
		private $obtenirFactureTrimestrielleParFactureEtParFraisRequete;
		private $obtenirFactureTotalParEleveRequete;
		private $modifierFactureRequete;

		private $obtenirListeImpayesParSectionRequete;
		private $obtenirListeImpayesParNiveauRequete;
		private $obtenirListePayesParSectionRequete;
		private $obtenirListePayesParNiveauRequete;
		private $obtenirListeSurplusParSectionRequete;
		private $obtenirListeSurplusParNiveauRequete;

		private $obtenirNombreImpayesParSectionRequete;
		private $obtenirNombreImpayesParNiveauRequete;
		private $obtenirNombrePayesParSectionRequete;
		private $obtenirNombrePayesParNiveauRequete;
		private $obtenirNombreSurplusParSectionRequete;
		private $obtenirNombreSurplusParNiveauRequete;
		
		private $obtenirListeFraisParNiveauRequete;
		private $obtenirListeFraisParSectionRequete;

		private $obtenirListeFraisNouvelleAnneeRequete;
		private $ajouterAbonnementRequete;
		
		private $obtenirMontantTotalRecuRequete;
		private $obtenirDernierPaiementRecuRequete;
		private $obtenirDateDePaiementRecuRequete;

		private $obtenirFacturesNonComptabiliseesRequete;
		private $obtenirEncaissementsNonComptbilisesRequete;
		private $obtenirEncaissementsNonRepartisRequete;
		private $obtenirTousEncaissementsNonComptbilisesRequete;

        public function __construct() {
            $this->objetConnexion = Connexion::RetounerConnexion();

            $this->insererFraisRequete = $this->objetConnexion->prepare("INSERT Frais (Type, Nom, Montant, Frequence, IdSection, IdAnneeScolaire, Statut, DateCreation) OUTPUT inserted.Id VALUES (?, ?, ?, ?, ?, ?, ?, getdate())");

            $this->insererFraisCompletRequete = $this->objetConnexion->prepare("INSERT Frais (Type, Nom, Montant, Frequence, IdSection, IdNiveau, IdAnneeScolaire, Statut, DateCreation) OUTPUT inserted.Id VALUES (?, ?, ?, ?, ?, ?, ?, ?, getdate())");

            $this->obtenirFraisParIdRequete = $this->objetConnexion->prepare("SELECT Id, Type, Nom, Montant, Frequence, IdSection, IdNiveau, IdAnneeScolaire, Statut, DateCreation FROM Frais WHERE Id = ?");

            $this->obtenirFraisListeRequete = $this->objetConnexion->prepare("SELECT Id, Type, Nom, Montant, Frequence, IdSection, IdNiveau, IdAnneeScolaire, Statut, DateCreation FROM Frais WHERE Statut = 'actif' ORDER BY Nom");
			
            $this->obtenirFraisInactifListeRequete = $this->objetConnexion->prepare("SELECT Id, Type, Nom, Montant, Frequence, IdSection, IdNiveau, IdAnneeScolaire, Statut, DateCreation FROM Frais WHERE Statut = 'inactif' ORDER BY Nom");

            $this->obtenirListeFraisPourSelectionRequete = $this->objetConnexion->prepare("SELECT Id, Type, Nom, Montant, Frequence, IdSection, IdNiveau, IdAnneeScolaire, Statut, DateCreation FROM Frais WHERE IdAnneeScolaire IN (SELECT Id FROM AnneeScolaire WHERE Statut = 'suivante' OR Statut = 'enCours' OR Statut = 'aFermer') ORDER BY Nom");
			
			$this->obtenirFraisPourEleveRequete = $this->objetConnexion->prepare("SELECT F.Id, F.Type, F.Nom, F.Montant, F.Frequence, F.IdSection, F.IdNiveau, F.IdAnneeScolaire, F.Statut, F.DateCreation, Fa.Id AS IdFacture, Fa.PartParent, Fa.PartAmbassade, Fa.Reliquat, Fa.Surplus FROM Frais F LEFT JOIN Facture Fa ON F.Id = Fa.IdFrais WHERE Fa.IdFrais = ? AND Fa.IdEleve = ?");
			
			$this->obtenirListeFraisParEleveRequete = $this->objetConnexion->prepare("SELECT F.Id, F.Type, F.Nom, F.Montant, F.Frequence, F.IdSection, F.IdNiveau, F.IdAnneeScolaire, F.Statut, F.DateCreation, Fa.Id AS IdFacture, Fa.PartParent, Fa.PartAmbassade FROM Frais F LEFT JOIN Facture Fa ON F.Id = Fa.IdFrais WHERE Fa.IdEleve = ? AND F.IdAnneeScolaire IN (SELECT Id FROM AnneeScolaire WHERE Statut = 'enCours' OR Statut = 'suivante' OR Statut = 'aFermer') ORDER BY F.Nom");

			$this->obtenirListeFraisParEleveParAnneeRequete = $this->objetConnexion->prepare("SELECT F.Id, F.Type, F.Nom, F.Montant, F.Frequence, F.IdSection, F.IdNiveau, F.IdAnneeScolaire, F.Statut, F.DateCreation, Fa.Id AS IdFacture, Fa.PartParent, Fa.PartAmbassade FROM Frais F LEFT JOIN Facture Fa ON F.Id = Fa.IdFrais WHERE Fa.IdEleve = ? AND F.IdAnneeScolaire = ? ORDER BY F.Nom");

            $this->existeFraisGeneralRequete = $this->objetConnexion->prepare("SELECT Id FROM Frais WHERE Type = ? AND Frequence = ? AND IdSection = ? AND IdAnneeScolaire = ?");

            $this->existeFraisSpecifiqueRequete = $this->objetConnexion->prepare("SELECT Id FROM Frais WHERE Type = ? AND Frequence = ? AND IdSection = ? AND IdNiveau = ? AND IdAnneeScolaire = ?");

            $this->existeAutreFraisGeneralRequete = $this->objetConnexion->prepare("SELECT Id FROM Frais WHERE Type = ? AND Frequence = ? AND IdSection = ? AND IdAnneeScolaire = ? AND Id <> ?");

            $this->existeAutreFraisSpecifiqueRequete = $this->objetConnexion->prepare("SELECT Id FROM Frais WHERE Type = ? AND Frequence = ? AND IdSection = ? AND IdNiveau = ? AND IdAnneeScolaire = ? AND Id <> ?");

            $this->modifierFraisCompletRequete = $this->objetConnexion->prepare(
                "UPDATE Frais ".
                "SET Type = ?, Nom = ?, Montant = ?, Frequence = ?, IdSection = ?, IdNiveau = ?, IdAnneeScolaire = ?, Statut = ? ".
                "WHERE Id = ?"
            );

            $this->modifierFraisRequete = $this->objetConnexion->prepare(
                "UPDATE Frais ".
                "SET Type = ?, Nom = ?, Montant = ?, Frequence = ?, IdSection = ?, IdNiveau = NULL, IdAnneeScolaire = ?, Statut = ? ".
                "WHERE Id = ?"
            );

			$this->existeEncaissementAmbassadeRequete = $this->objetConnexion->prepare("SELECT * FROM Encaissement WHERE IdFacture = ? AND TypePaiement = 'ambassade'");
			
			$this->obtenirEncaissementParIdRequete = $this->objetConnexion->prepare("SELECT * FROM Encaissement WHERE Id = ?");
			
			$this->obtenirRemboursementParIdRequete = $this->objetConnexion->prepare("SELECT * FROM Remboursement WHERE Id = ?");
			
			$this->obtenirInfosAnneeRequete = $this->objetConnexion->prepare("SELECT IdAnneeScolaire, An.Nom FROM Facture F LEFT JOIN Frais Fr ON F.IdFrais = Fr.Id LEFT JOIN AnneeScolaire An ON Fr.IdAnneeScolaire = An.Id WHERE F.Id = ?");

			$this->obtenirNombreEncaissementsRequete = $this->objetConnexion->prepare("SELECT COUNT(*) AS nbInc FROM Encaissement En LEFT JOIN Facture F ON En.IdFacture = F.Id LEFT JOIN Frais Fr ON F.IdFrais = Fr.Id WHERE Fr.IdAnneeScolaire = ?");

            $this->encaisserFraisRequete = $this->objetConnexion->prepare("INSERT Encaissement (IdFacture, Montant, TypePaiement, ReferenceExterne, DateReference, NumeroAnnee, Statut, DateCreation) OUTPUT inserted.Id VALUES (?, ?, ?, ?, CONVERT(datetime, ?, 103), ?, 'enregistre', getdate())");
			
            $this->encaisserFraisAmbassadeRequete = $this->objetConnexion->prepare("INSERT Encaissement (IdFacture, Montant, TypePaiement, ReferenceExterne, DateReference, NumeroAnnee, Statut, DateCreation) OUTPUT inserted.Id VALUES (?, ?, ?, '', getdate(), ?, 'enregistre', getdate())");
			
            $this->rembourserFraisRequete = $this->objetConnexion->prepare("INSERT Remboursement (IdFacture, Montant, Statut, DateCreation) OUTPUT inserted.Id VALUES (?, ?, 'enregistre', getdate())");
			
            $this->modifierEncaissementFraisRequete = $this->objetConnexion->prepare("UPDATE Encaissement SET Montant = ?,  TypePaiement = ?, ReferenceExterne = ?, DateReference = CONVERT(datetime, ?, 103), Statut = 'modifie' WHERE Id = ?");
			
            $this->modifierRemboursementFraisRequete = $this->objetConnexion->prepare("UPDATE Remboursement SET Montant = ?, Statut = 'modifie' WHERE Id = ?");
			
			$this->obtenirListeTransactionsParEleveRequete = $this->objetConnexion->prepare("SELECT * FROM (SELECT E.Id, CONVERT(varchar(11), E.DateCreation, 103) AS DateTrx, 'Encaissement' AS Type, F.Nom AS Frais, E.Montant, E.TypePaiement, E.Apparie, E.ReferenceExterne, CONVERT(varchar(11), E.DateReference, 103) AS DateReference, E.NumeroAnnee, ANSC.Nom AS Annee, E.DateCreation FROM Encaissement E LEFT JOIN Facture Fa ON E.IdFacture = Fa.Id LEFT JOIN Frais F ON Fa.IdFrais = F.Id LEFT JOIN AnneeScolaire ANSC ON F.IdAnneeScolaire = ANSC.Id WHERE Fa.IdEleve = ? AND F.IdAnneeScolaire IN (SELECT Id FROM AnneeScolaire WHERE Statut = 'enCours' OR Statut = 'suivante' OR Statut = 'aFermer') UNION SELECT R.Id, CONVERT(varchar(11), R.DateCreation, 103) AS DateTrx, 'Remboursement' AS Type, F.Nom AS Frais, R.Montant, '' AS TypePaiement, 0 AS Apparie, '' AS ReferenceExterne, '' AS DateReference, '' AS NumeroAnnee, ANSC.Nom AS Annee, R.DateCreation FROM Remboursement R LEFT JOIN Facture Fa ON R.IdFacture = Fa.Id LEFT JOIN Frais F ON Fa.IdFrais = F.Id LEFT JOIN AnneeScolaire ANSC ON F.IdAnneeScolaire = ANSC.Id WHERE Fa.IdEleve = ? AND F.IdAnneeScolaire IN (SELECT Id FROM AnneeScolaire WHERE Statut = 'enCours' OR Statut = 'suivante' OR Statut = 'aFermer')) T ORDER BY DateCreation DESC");
			
			$this->obtenirListeTransactionsParEleveParAnneeRequete = $this->objetConnexion->prepare("SELECT * FROM (SELECT E.Id, CONVERT(varchar(11), E.DateCreation, 103) AS DateTrx, 'Encaissement' AS Type, F.Nom AS Frais, E.Montant, E.TypePaiement, E.Apparie, E.ReferenceExterne, CONVERT(varchar(11), E.DateReference, 103) AS DateReference, E.NumeroAnnee, ANSC.Nom AS Annee, E.DateCreation FROM Encaissement E LEFT JOIN Facture Fa ON E.IdFacture = Fa.Id LEFT JOIN Frais F ON Fa.IdFrais = F.Id LEFT JOIN AnneeScolaire ANSC ON F.IdAnneeScolaire = ANSC.Id WHERE Fa.IdEleve = ? AND F.IdAnneeScolaire = ? UNION SELECT R.Id, CONVERT(varchar(11), R.DateCreation, 103) AS DateTrx, 'Remboursement' AS Type, F.Nom AS Frais, R.Montant, '' AS TypePaiement, 0 AS Apparie, '' AS ReferenceExterne, '' AS DateReference, '' AS NumeroAnnee, ANSC.Nom AS Annee, R.DateCreation FROM Remboursement R LEFT JOIN Facture Fa ON R.IdFacture = Fa.Id LEFT JOIN Frais F ON Fa.IdFrais = F.Id LEFT JOIN AnneeScolaire ANSC ON F.IdAnneeScolaire = ANSC.Id WHERE Fa.IdEleve = ? AND F.IdAnneeScolaire = ?) T ORDER BY DateCreation DESC");

			$this->obtenirFactureParIdRequete = $this->objetConnexion->prepare("SELECT * FROM Facture WHERE Id = ?");
			
			$this->obtenirFactureAnnuelleParEleveEtParFraisRequete = $this->objetConnexion->prepare("SELECT * FROM Facture WHERE IdEleve = ? AND IdFrais IN (SELECT Id FROM Frais WHERE Type = ? AND IdAnneeScolaire IN (SELECT Id FROM AnneeScolaire WHERE Statut = 'enCours'))");
			
			$this->obtenirFactureTrimestrielleParEleveEtParFraisRequete = $this->objetConnexion->prepare("SELECT * FROM Facture WHERE IdEleve = ? AND IdFrais IN (SELECT Id FROM Frais WHERE Type = ? AND Frequence = ? AND IdAnneeScolaire IN (SELECT Id FROM AnneeScolaire WHERE Statut = 'enCours'))");
			
			$this->obtenirFactureAnnuelleParFactureEtParFraisRequete = $this->objetConnexion->prepare("SELECT * FROM Facture WHERE IdEleve = ? AND IdFrais IN (SELECT Id FROM Frais WHERE Type = ?) AND IdFrais = ?");
			
			$this->obtenirFactureTrimestrielleParFactureEtParFraisRequete = $this->objetConnexion->prepare("SELECT * FROM Facture WHERE IdEleve = ? AND IdFrais IN (SELECT Id FROM Frais WHERE Type = ? AND Frequence = ?) AND IdFrais = ?");

			$this->obtenirFactureTotalParEleveRequete = $this->objetConnexion->prepare("SELECT * FROM Facture WHERE IdEleve = ? AND Statut = 'actif'");
			
			$this->modifierFactureRequete = $this->objetConnexion->prepare("UPDATE Facture SET Reliquat = ?, Surplus = ? WHERE Id = ?");

            $this->obtenirListeImpayesParSectionRequete = $this->objetConnexion->prepare("SELECT S.Nom AS Section, N.Nom AS Niveau, C.Nom AS Classe, E.Matricule, E.Nom, E.Prenoms, F.Nom AS Frais, Fa.Montant, Fa.Reduction, Fa.PartParent, Fa.PartAmbassade, Fa.Reliquat, Fa.Surplus FROM Eleve E LEFT JOIN Classe C ON E.ClasseActuelle = C.Id LEFT JOIN Niveau N ON C.IdNiveau = N.Id LEFT JOIN Section S ON C.IdSection = S.Id LEFT JOIN AnneeScolaire ANS ON C.IdAnneeScolaire = ANS.Id LEFT JOIN Facture Fa ON Fa.IdEleve = E.Id LEFT JOIN Frais F ON Fa.IdFrais = F.Id WHERE Fa.Reliquat > 0 AND ANS.Id = ? AND S.Id = ? AND (Fa.Statut = 'actif' OR Fa.Statut = 'modifiee')");
			
			$this->obtenirListeImpayesParNiveauRequete = $this->objetConnexion->prepare("SELECT S.Nom AS Section, N.Nom AS Niveau, C.Nom AS Classe, E.Matricule, E.Nom, E.Prenoms, F.Nom AS Frais, Fa.Montant, Fa.Reduction, Fa.PartParent, Fa.PartAmbassade, Fa.Reliquat, Fa.Surplus FROM Eleve E LEFT JOIN Classe C ON E.ClasseActuelle = C.Id LEFT JOIN Niveau N ON C.IdNiveau = N.Id LEFT JOIN Section S ON C.IdSection = S.Id LEFT JOIN AnneeScolaire ANS ON C.IdAnneeScolaire = ANS.Id LEFT JOIN Facture Fa ON Fa.IdEleve = E.Id LEFT JOIN Frais F ON Fa.IdFrais = F.Id WHERE Fa.Reliquat > 0 AND ANS.Id = ? AND (N.Id = ? OR (F.IdNiveau IS NULL AND F.IdSection = ? AND C.IdNiveau = ?)) AND (Fa.Statut = 'actif' OR Fa.Statut = 'modifiee')");
			
			$this->obtenirListePayesParSectionRequete = $this->objetConnexion->prepare("SELECT S.Nom AS Section, N.Nom AS Niveau, C.Nom AS Classe, E.Matricule, E.Nom, E.Prenoms, F.Nom AS Frais, Fa.Montant, Fa.Reduction, Fa.PartParent, Fa.PartAmbassade, Fa.Reliquat, Fa.Surplus FROM Eleve E LEFT JOIN Classe C ON E.ClasseActuelle = C.Id LEFT JOIN Niveau N ON C.IdNiveau = N.Id LEFT JOIN Section S ON C.IdSection = S.Id LEFT JOIN AnneeScolaire ANS ON C.IdAnneeScolaire = ANS.Id LEFT JOIN Facture Fa ON Fa.IdEleve = E.Id LEFT JOIN Frais F ON Fa.IdFrais = F.Id WHERE Fa.Reliquat = 0 AND Fa.Surplus = 0 AND ANS.Id = ? AND S.Id = ? AND (Fa.Statut = 'actif' OR Fa.Statut = 'modifiee')");
			
			$this->obtenirListePayesParNiveauRequete = $this->objetConnexion->prepare("SELECT S.Nom AS Section, N.Nom AS Niveau, C.Nom AS Classe, E.Matricule, E.Nom, E.Prenoms, F.Nom AS Frais, Fa.Montant, Fa.Reduction, Fa.PartParent, Fa.PartAmbassade, Fa.Reliquat, Fa.Surplus FROM Eleve E LEFT JOIN Classe C ON E.ClasseActuelle = C.Id LEFT JOIN Niveau N ON C.IdNiveau = N.Id LEFT JOIN Section S ON C.IdSection = S.Id LEFT JOIN AnneeScolaire ANS ON C.IdAnneeScolaire = ANS.Id LEFT JOIN Facture Fa ON Fa.IdEleve = E.Id LEFT JOIN Frais F ON Fa.IdFrais = F.Id WHERE Fa.Reliquat = 0 AND Fa.Surplus = 0 AND ANS.Id = ? AND (N.Id = ? OR (F.IdNiveau IS NULL AND F.IdSection = ? AND C.IdNiveau = ?)) AND (Fa.Statut = 'actif' OR Fa.Statut = 'modifiee')");
			
			$this->obtenirListeSurplusParSectionRequete = $this->objetConnexion->prepare("SELECT S.Nom AS Section, N.Nom AS Niveau, C.Nom AS Classe, E.Matricule, E.Nom, E.Prenoms, F.Nom AS Frais, Fa.Montant, Fa.Reduction, Fa.PartParent, Fa.PartAmbassade, Fa.Reliquat, Fa.Surplus FROM Eleve E LEFT JOIN Classe C ON E.ClasseActuelle = C.Id LEFT JOIN Niveau N ON C.IdNiveau = N.Id LEFT JOIN Section S ON C.IdSection = S.Id LEFT JOIN AnneeScolaire ANS ON C.IdAnneeScolaire = ANS.Id LEFT JOIN Facture Fa ON Fa.IdEleve = E.Id LEFT JOIN Frais F ON Fa.IdFrais = F.Id WHERE Fa.Surplus > 0 AND ANS.Id = ? AND S.Id = ? AND (Fa.Statut = 'actif' OR Fa.Statut = 'modifiee')");
			
			$this->obtenirListeSurplusParNiveauRequete = $this->objetConnexion->prepare("SELECT S.Nom AS Section, N.Nom AS Niveau, C.Nom AS Classe, E.Matricule, E.Nom, E.Prenoms, F.Nom AS Frais, Fa.Montant, Fa.Reduction, Fa.PartParent, Fa.PartAmbassade, Fa.Reliquat, Fa.Surplus FROM Eleve E LEFT JOIN Classe C ON E.ClasseActuelle = C.Id LEFT JOIN Niveau N ON C.IdNiveau = N.Id LEFT JOIN Section S ON C.IdSection = S.Id LEFT JOIN AnneeScolaire ANS ON C.IdAnneeScolaire = ANS.Id LEFT JOIN Facture Fa ON Fa.IdEleve = E.Id LEFT JOIN Frais F ON Fa.IdFrais = F.Id WHERE Fa.Surplus > 0 AND ANS.Id = ? AND (N.Id = ? OR (F.IdNiveau IS NULL AND F.IdSection = ? AND C.IdNiveau = ?)) AND (Fa.Statut = 'actif' OR Fa.Statut = 'modifiee')");

            $this->obtenirNombreImpayesParSectionRequete = $this->objetConnexion->prepare("SELECT COUNT(*) AS Nombre FROM [Facture] Fa LEFT JOIN Frais F ON Fa.IdFrais = F.Id LEFT JOIN Niveau N ON F.IdNiveau = N.Id LEFT JOIN Section S ON F.IdSection = S.Id LEFT JOIN AnneeScolaire ANS ON F.IdAnneeScolaire = ANS.Id WHERE [Reliquat] > 0 AND ANS.Id = ? AND S.Id = ? AND (Fa.Statut = 'actif' OR Fa.Statut = 'modifiee')");
			
			$this->obtenirNombreImpayesParNiveauRequete = $this->objetConnexion->prepare("SELECT COUNT(*) AS Nombre FROM [Facture] Fa LEFT JOIN Frais F ON Fa.IdFrais = F.Id LEFT JOIN Niveau N ON F.IdNiveau = N.Id LEFT JOIN Section S ON F.IdSection = S.Id LEFT JOIN AnneeScolaire ANS ON F.IdAnneeScolaire = ANS.Id LEFT JOIN Eleve E ON Fa.IdEleve = E.Id LEFT JOIN Classe C ON E.ClasseActuelle = C.Id WHERE [Reliquat] > 0 AND ANS.Id = ? AND (N.Id = ? OR (F.IdNiveau IS NULL AND F.IdSection = ? AND C.IdNiveau = ?)) AND (Fa.Statut = 'actif' OR Fa.Statut = 'modifiee')");
			
			$this->obtenirNombrePayesParSectionRequete = $this->objetConnexion->prepare("SELECT COUNT(*) AS Nombre FROM [Facture] Fa LEFT JOIN Frais F ON Fa.IdFrais = F.Id LEFT JOIN Niveau N ON F.IdNiveau = N.Id LEFT JOIN Section S ON F.IdSection = S.Id LEFT JOIN AnneeScolaire ANS ON F.IdAnneeScolaire = ANS.Id WHERE [Reliquat] = 0 AND [Surplus] = 0 AND ANS.Id = ? AND S.Id = ? AND (Fa.Statut = 'actif' OR Fa.Statut = 'modifiee')");
			
			$this->obtenirNombrePayesParNiveauRequete = $this->objetConnexion->prepare("SELECT COUNT(*) AS Nombre FROM [Facture] Fa LEFT JOIN Frais F ON Fa.IdFrais = F.Id LEFT JOIN Niveau N ON F.IdNiveau = N.Id LEFT JOIN Section S ON F.IdSection = S.Id LEFT JOIN AnneeScolaire ANS ON F.IdAnneeScolaire = ANS.Id LEFT JOIN Eleve E ON Fa.IdEleve = E.Id LEFT JOIN Classe C ON E.ClasseActuelle = C.Id WHERE [Reliquat] = 0 AND [Surplus] = 0 AND ANS.Id = ? AND (N.Id = ? OR (F.IdNiveau IS NULL AND F.IdSection = ? AND C.IdNiveau = ?)) AND (Fa.Statut = 'actif' OR Fa.Statut = 'modifiee')");
			
			$this->obtenirNombreSurplusParSectionRequete = $this->objetConnexion->prepare("SELECT COUNT(*) AS Nombre FROM [Facture] Fa LEFT JOIN Frais F ON Fa.IdFrais = F.Id LEFT JOIN Niveau N ON F.IdNiveau = N.Id LEFT JOIN Section S ON F.IdSection = S.Id LEFT JOIN AnneeScolaire ANS ON F.IdAnneeScolaire = ANS.Id WHERE [Surplus] > 0 AND ANS.Id = ? AND S.Id = ? AND (Fa.Statut = 'actif' OR Fa.Statut = 'modifiee')");
			
			$this->obtenirNombreSurplusParNiveauRequete = $this->objetConnexion->prepare("SELECT COUNT(*) AS Nombre FROM [Facture] Fa LEFT JOIN Frais F ON Fa.IdFrais = F.Id LEFT JOIN Niveau N ON F.IdNiveau = N.Id LEFT JOIN Section S ON F.IdSection = S.Id LEFT JOIN AnneeScolaire ANS ON F.IdAnneeScolaire = ANS.Id LEFT JOIN Eleve E ON Fa.IdEleve = E.Id LEFT JOIN Classe C ON E.ClasseActuelle = C.Id WHERE [Surplus] > 0 AND ANS.Id = ? AND (N.Id = ? OR (F.IdNiveau IS NULL AND F.IdSection = ? AND C.IdNiveau = ?)) AND (Fa.Statut = 'actif' OR Fa.Statut = 'modifiee')");

            $this->obtenirListeFraisParNiveauRequete = $this->objetConnexion->prepare("SELECT Id, Type, Nom, Montant, Frequence, IdSection, IdNiveau, IdAnneeScolaire, Statut, DateCreation FROM Frais WHERE Statut = 'actif' AND IdAnneeScolaire IN (SELECT Id FROM AnneeScolaire WHERE Statut = 'suivante' OR Statut = 'enCours' OR Statut = 'aFermer') AND (IdNiveau = ? OR (IdNiveau IS NULL AND IdSection IN (SELECT IdSection FROM Niveau WHERE Id = ?))) ORDER BY Nom");
			
			$this->obtenirListeFraisParSectionRequete = $this->objetConnexion->prepare("SELECT Id, Type, Nom, Montant, Frequence, IdSection, IdNiveau, IdAnneeScolaire, Statut, DateCreation FROM Frais WHERE Statut = 'actif' AND IdAnneeScolaire IN (SELECT Id FROM AnneeScolaire WHERE Statut = 'suivante' OR Statut = 'enCours' OR Statut = 'aFermer') AND IdSection = ? ORDER BY Nom");
			
			$this->obtenirListeFraisNouvelleAnneeRequete = $this->objetConnexion->prepare("SELECT Id, Type, Nom, Montant, Frequence, IdSection, IdNiveau, IdAnneeScolaire, Statut, DateCreation FROM Frais WHERE Statut = 'actif' AND Type IN ('reinscription', 'manuel', 'fourniture', 'scolarite', 'cantine', 'assurance', 'cotisation') AND IdAnneeScolaire = ? AND (IdNiveau = ? OR (IdNiveau IS NULL AND IdSection = ?))");
		
			$this->ajouterAbonnementRequete = $this->objetConnexion->prepare("INSERT Facture (IdFrais, IdEleve, Reduction, PartParent, PartAmbassade, Montant, Reliquat, Surplus, Statut, DateCreation) VALUES (?, ?, ?, ?, ?, ?, ?, 0, ?, getdate())");

			$this->obtenirMontantTotalRecuRequete = $this->objetConnexion->prepare("SELECT SUM(Montant) AS Montant FROM Encaissement WHERE IdFacture = ?");
			
			$this->obtenirDernierPaiementRecuRequete = $this->objetConnexion->prepare("SELECT Montant FROM Encaissement WHERE IdFacture = ? ORDER BY DateCreation DESC");

			$this->obtenirDateDePaiementRecuRequete = $this->objetConnexion->prepare("SELECT CONVERT(varchar(11), DateCreation, 103) AS DateTrx FROM Encaissement WHERE IdFacture = ? ORDER BY DateCreation DESC");

            $this->obtenirFacturesNonComptabiliseesRequete = $this->objetConnexion->prepare("SELECT * FROM Eleve WHERE Statut = 'aReinscrire' AND Id NOT IN (SELECT IdEleve FROM Facture Fa JOIN Frais Fr ON Fr.Id = Fa.IdFrais WHERE IdAnneeScolaire = ?)");

			$this->obtenirEncaissementsNonComptbilisesRequete = $this->objetConnexion->prepare("SELECT * FROM [Encaissement] WHERE IdFacture IN (SELECT Id FROM Facture WHERE [Reliquat] = [PartParent] AND [Reliquat] > 0 AND [Surplus] = 0)");

			$this->obtenirEncaissementsNonRepartisRequete = $this->objetConnexion->prepare("SELECT * FROM [Encaissement] WHERE IdFacture IN (SELECT Id FROM Facture WHERE [Reliquat] = [PartParent] AND [Reliquat] > 0)");

			$this->obtenirTousEncaissementsNonComptbilisesRequete = $this->objetConnexion->prepare("SELECT * FROM [Encaissement] WHERE IdFacture IN (SELECT Id FROM Facture WHERE [Reliquat] <> 0)");
		}
        
        public function __destruct() {
            $this->objetConnexion = null;
        }
        
        public function ajouterFrais($frais) {
			if($frais->obtenirIdNiveau()){				
				$this->insererFraisCompletRequete->execute(array(
					$frais->obtenirType(), 
					$frais->obtenirNom(), 
					$frais->obtenirMontant(), 
					$frais->obtenirFrequence(), 
					$frais->obtenirIdSection(), 
					$frais->obtenirIdNiveau(), 
					$frais->obtenirIdAnneeScolaire(), 
					$frais->obtenirStatut()
				));
				$result = $this->insererFraisCompletRequete->fetch(PDO::FETCH_ASSOC);
			}
			else{				
				$this->insererFraisRequete->execute(array(
					$frais->obtenirType(), 
					$frais->obtenirNom(), 
					$frais->obtenirMontant(), 
					$frais->obtenirFrequence(), 
					$frais->obtenirIdSection(), 
					$frais->obtenirIdAnneeScolaire(), 
					$frais->obtenirStatut()
				));
				$result = $this->insererFraisRequete->fetch(PDO::FETCH_ASSOC);
			}
			return $frais->modifierId($result['Id']);
        }
        
        public function obtenirFraisParId($idFrais) { 
            $frais = null;
            $this->obtenirFraisParIdRequete->execute(array($idFrais));
            $result = $this->obtenirFraisParIdRequete->fetch(PDO::FETCH_ASSOC);
            if ($result)
            {
                $frais = Frais::create()
                                    ->modifierId($result['Id'])
                                    ->modifierType($result['Type'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierMontant($result['Montant'])
                                    ->modifierFrequence($result['Frequence'])
                                    ->modifierIdSection($result['IdSection'])
                                    ->modifierIdNiveau($result['IdNiveau'])
                                    ->modifierIdAnneeScolaire($result['IdAnneeScolaire'])
                                    ->modifierStatut($result['Statut']);
            }
            return $frais;
        }
        
        public function obtenirFraisListe() { 
            $fraisListe = array();
            $this->obtenirFraisListeRequete->execute();
            while ($result = $this->obtenirFraisListeRequete->fetch(PDO::FETCH_ASSOC))
            {
                $frais = Frais::create()
                                    ->modifierId($result['Id'])
                                    ->modifierType($result['Type'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierMontant($result['Montant'])
                                    ->modifierFrequence($result['Frequence'])
                                    ->modifierIdSection($result['IdSection'])
                                    ->modifierIdNiveau($result['IdNiveau'])
                                    ->modifierIdAnneeScolaire($result['IdAnneeScolaire'])
                                    ->modifierStatut($result['Statut']);
                $fraisListe[$result['Id']] = $frais;
            }
            return $fraisListe;
        }
        
        public function obtenirFraisInactifListe() { 
            $fraisListe = array();
            $this->obtenirFraisInactifListeRequete->execute();
            while ($result = $this->obtenirFraisInactifListeRequete->fetch(PDO::FETCH_ASSOC))
            {
                $frais = Frais::create()
                                    ->modifierId($result['Id'])
                                    ->modifierType($result['Type'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierMontant($result['Montant'])
                                    ->modifierFrequence($result['Frequence'])
                                    ->modifierIdSection($result['IdSection'])
                                    ->modifierIdNiveau($result['IdNiveau'])
                                    ->modifierIdAnneeScolaire($result['IdAnneeScolaire'])
                                    ->modifierStatut($result['Statut']);
                $fraisListe[$result['Id']] = $frais;
            }
            return $fraisListe;
        }
        
        public function obtenirListeFraisPourSelection() { 
            $fraisListe = array();
            $this->obtenirListeFraisPourSelectionRequete->execute();
            while ($result = $this->obtenirListeFraisPourSelectionRequete->fetch(PDO::FETCH_ASSOC))
            {
                $frais = Frais::create()
                                    ->modifierId($result['Id'])
                                    ->modifierType($result['Type'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierMontant($result['Montant'])
                                    ->modifierFrequence($result['Frequence'])
                                    ->modifierIdSection($result['IdSection'])
                                    ->modifierIdNiveau($result['IdNiveau'])
                                    ->modifierIdAnneeScolaire($result['IdAnneeScolaire'])
                                    ->modifierStatut($result['Statut']);
                $fraisListe[$result['Id']] = $frais;
            }
            return $fraisListe;
        }
        
        public function obtenirFraisPourEleve($idFrais, $idEleve) { 
            $frais = null;
            $this->obtenirFraisPourEleveRequete->execute(array($idFrais, $idEleve));
            $result = $this->obtenirFraisPourEleveRequete->fetch(PDO::FETCH_ASSOC);
            if ($result)
            {
                $frais = Frais::create()
                                    ->modifierId($result['Id'])
                                    ->modifierType($result['Type'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierMontant($result['Montant'])
                                    ->modifierFrequence($result['Frequence'])
                                    ->modifierIdSection($result['IdSection'])
                                    ->modifierIdNiveau($result['IdNiveau'])
                                    ->modifierIdAnneeScolaire($result['IdAnneeScolaire'])
                                    ->modifierStatut($result['Statut'])
                                    ->modifierIdFacture($result['IdFacture'])
                                    ->modifierPartParent($result['PartParent'])
                                    ->modifierPartAmbassade($result['PartAmbassade'])
                                    ->modifierReliquat($result['Reliquat'])
                                    ->modifierSurplus($result['Surplus']);
            }
            return $frais;
        }
        
		public function obtenirListeFraisParEleve($idEleve, $idAnneeScolaire) { 
            $fraisListe = array();
			if($idAnneeScolaire)
			{
				$this->obtenirListeFraisParEleveParAnneeRequete->execute(array(
					$idEleve,
					$idAnneeScolaire
				));
				while ($result = $this->obtenirListeFraisParEleveParAnneeRequete->fetch(PDO::FETCH_ASSOC))
				{
					$frais = Frais::create()
										->modifierId($result['Id'])
										->modifierType($result['Type'])
										->modifierNom($result['Nom'])
										->modifierMontant($result['Montant'])
										->modifierFrequence($result['Frequence'])
										->modifierIdSection($result['IdSection'])
										->modifierIdNiveau($result['IdNiveau'])
										->modifierIdAnneeScolaire($result['IdAnneeScolaire'])
										->modifierStatut($result['Statut'])
										->modifierIdFacture($result['IdFacture'])
										->modifierPartParent($result['PartParent'])
										->modifierPartAmbassade($result['PartAmbassade']);
					$fraisListe[$result['Id']] = $frais;
				}
			}
			else
			{
				$this->obtenirListeFraisParEleveRequete->execute(array(
					$idEleve
				));
				while ($result = $this->obtenirListeFraisParEleveRequete->fetch(PDO::FETCH_ASSOC))
				{
					$frais = Frais::create()
										->modifierId($result['Id'])
										->modifierType($result['Type'])
										->modifierNom($result['Nom'])
										->modifierMontant($result['Montant'])
										->modifierFrequence($result['Frequence'])
										->modifierIdSection($result['IdSection'])
										->modifierIdNiveau($result['IdNiveau'])
										->modifierIdAnneeScolaire($result['IdAnneeScolaire'])
										->modifierStatut($result['Statut'])
										->modifierIdFacture($result['IdFacture'])
										->modifierPartParent($result['PartParent'])
										->modifierPartAmbassade($result['PartAmbassade']);
					$fraisListe[$result['Id']] = $frais;
				}
			}
            return $fraisListe;
		}
        
        public function obtenirListeFraisParSection($idSection) { 
            $fraisListe = array();
            $this->obtenirListeFraisParSectionRequete->execute(array(
				$idSection
			));
            while ($result = $this->obtenirListeFraisParSectionRequete->fetch(PDO::FETCH_ASSOC))
            {
                $frais = Frais::create()
                                    ->modifierId($result['Id'])
                                    ->modifierType($result['Type'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierMontant($result['Montant'])
                                    ->modifierFrequence($result['Frequence'])
                                    ->modifierIdSection($result['IdSection'])
                                    ->modifierIdNiveau($result['IdNiveau'])
                                    ->modifierIdAnneeScolaire($result['IdAnneeScolaire'])
                                    ->modifierStatut($result['Statut']);
                $fraisListe[$result['Id']] = $frais;
            }
            return $fraisListe;
        }
        
        public function obtenirListeFraisParNiveau($idNiveau, $idSection) { 
            $fraisListe = array();
            $this->obtenirListeFraisParNiveauRequete->execute(array(
				$idNiveau,
				$idNiveau
			));
            while ($result = $this->obtenirListeFraisParNiveauRequete->fetch(PDO::FETCH_ASSOC))
            {
                $frais = Frais::create()
                                    ->modifierId($result['Id'])
                                    ->modifierType($result['Type'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierMontant($result['Montant'])
                                    ->modifierFrequence($result['Frequence'])
                                    ->modifierIdSection($result['IdSection'])
                                    ->modifierIdNiveau($result['IdNiveau'])
                                    ->modifierIdAnneeScolaire($result['IdAnneeScolaire'])
                                    ->modifierStatut($result['Statut']);
                $fraisListe[$result['Id']] = $frais;
            }
            return $fraisListe;
        }
        
        public function existeFraisGeneral($type, $frequence, $section, $anneeScolaire) {
            $fraisExist = false;
            $this->existeFraisGeneralRequete->execute(array($type, $frequence, $section, $anneeScolaire));
            $nRows = $this->existeFraisGeneralRequete->fetchColumn();

            if ($nRows)
            {
                $fraisExist = true;
            }
            return $fraisExist;
        }
        
        public function existeFraisSpecifique($type, $frequence, $section, $niveau, $anneeScolaire) {
            $fraisExist = false;
            $this->existeFraisSpecifiqueRequete->execute(array($type, $frequence, $section, $niveau, $anneeScolaire));
            $nRows = $this->existeFraisSpecifiqueRequete->fetchColumn();

            if ($nRows)
            {
                $fraisExist = true;
            }
            return $fraisExist;
        }
        
        public function existeAutreFraisGeneral($type, $frequence, $section, $anneeScolaire, $id) {
            $autreFraisExist = false;
            $this->existeAutreFraisGeneralRequete->execute(array($type, $frequence, $section, $anneeScolaire, $id));
            $nRows = $this->existeAutreFraisGeneralRequete->fetchColumn();

            if ($nRows)
            {
                $autreFraisExist = true;
            }
            return $autreFraisExist;
        }
        
        public function existeAutreFraisSpecifique($type, $frequence, $section, $niveau, $anneeScolaire, $id) {
            $autreFraisExist = false;
            $this->existeAutreFraisSpecifiqueRequete->execute(array($type, $frequence, $section, $niveau, $anneeScolaire, $id));
            $nRows = $this->existeAutreFraisSpecifiqueRequete->fetchColumn();

            if ($nRows)
            {
                $autreFraisExist = true;
            }
            return $autreFraisExist;
        }
        
        public function modifierFrais($frais) { 
			if($frais->obtenirIdNiveau()){					
			    $this->modifierFraisCompletRequete->execute(array(
					$frais->obtenirType(), 
					$frais->obtenirNom(), 
					$frais->obtenirMontant(), 
					$frais->obtenirFrequence(), 
					$frais->obtenirIdSection(), 
					$frais->obtenirIdNiveau(), 
					$frais->obtenirIdAnneeScolaire(), 
					$frais->obtenirStatut(),
					$frais->obtenirId()
				));
			}
			else{		
			    $this->modifierFraisRequete->execute(array(
					$frais->obtenirType(),  
					$frais->obtenirNom(), 
					$frais->obtenirMontant(), 
					$frais->obtenirFrequence(), 
					$frais->obtenirIdSection(), 
					$frais->obtenirIdAnneeScolaire(), 
					$frais->obtenirStatut(),
					$frais->obtenirId()
				));
			}		
            return $frais;
		}
		
		public function reglerToutesLesFactures($idEleve) { 
			$creditTotal = 0;
			$this->obtenirFactureTotalParEleveRequete->execute(array(
				$idEleve
			));
			while ($result = $this->obtenirFactureTotalParEleveRequete->fetch(PDO::FETCH_ASSOC))
            {
				$creditTotal += $result['Reliquat'];
			}

			$this->obtenirFactureAnnuelleParEleveEtParFraisRequete->execute(array(
				$idEleve, 'inscription'
			));

			$inscription = $this->obtenirFactureAnnuelleParEleveEtParFraisRequete->fetch(PDO::FETCH_ASSOC);

			if ($inscription)
            {
				$debit = $inscription['Reliquat'];

				while($debit > 0 && $creditTotal > 0){
					$debit--;
					$creditTotal--;
				}

				$this->modifierFactureRequete->execute(array(
					$debit,
					0,
					$inscription['Id']
				));
			}
			
			$this->obtenirFactureAnnuelleParEleveEtParFraisRequete->execute(array(
				$idEleve, 'reinscription'
			));

			$reinscription = $this->obtenirFactureAnnuelleParEleveEtParFraisRequete->fetch(PDO::FETCH_ASSOC);

			if ($reinscription)
            {
				$debit = $reinscription['Reliquat'];

				while($debit > 0 && $creditTotal > 0){
					$debit--;
					$creditTotal--;
				}

				$this->modifierFactureRequete->execute(array(
					$debit,
					0,
					$reinscription['Id']
				));
			}
			
			$this->obtenirFactureAnnuelleParEleveEtParFraisRequete->execute(array(
				$idEleve, 'assurance'
			));

			$assurance = $this->obtenirFactureAnnuelleParEleveEtParFraisRequete->fetch(PDO::FETCH_ASSOC);

			if ($assurance)
            {
				$debit = $assurance['Reliquat'];

				while($debit > 0 && $creditTotal > 0){
					$debit--;
					$creditTotal--;
				}

				$this->modifierFactureRequete->execute(array(
					$debit,
					0,
					$assurance['Id']
				));
			}
			
			$this->obtenirFactureAnnuelleParEleveEtParFraisRequete->execute(array(
				$idEleve, 'cotisation'
			));

			$cotisation = $this->obtenirFactureAnnuelleParEleveEtParFraisRequete->fetch(PDO::FETCH_ASSOC);

			if ($cotisation)
            {
				$debit = $cotisation['Reliquat'];

				while($debit > 0 && $creditTotal > 0){
					$debit--;
					$creditTotal--;
				}

				$this->modifierFactureRequete->execute(array(
					$debit,
					0,
					$cotisation['Id']
				));
			}

			$this->obtenirFactureAnnuelleParEleveEtParFraisRequete->execute(array(
				$idEleve, 'fourniture'
			));

			$fourniture = $this->obtenirFactureAnnuelleParEleveEtParFraisRequete->fetch(PDO::FETCH_ASSOC);

			if ($fourniture)
            {
				$debit = $fourniture['Reliquat'];

				while($debit > 0 && $creditTotal > 0){
					$debit--;
					$creditTotal--;
				}

				$this->modifierFactureRequete->execute(array(
					$debit,
					0,
					$fourniture['Id']
				));
			}
			
			$this->obtenirFactureAnnuelleParEleveEtParFraisRequete->execute(array(
				$idEleve, 'manuel'
			));

			$manuel = $this->obtenirFactureAnnuelleParEleveEtParFraisRequete->fetch(PDO::FETCH_ASSOC);

			if ($manuel)
            {
				$debit = $manuel['Reliquat'];

				while($debit > 0 && $creditTotal > 0){
					$debit--;
					$creditTotal--;
				}

				$this->modifierFactureRequete->execute(array(
					$debit,
					0,
					$manuel['Id']
				));
			}

			$this->obtenirFactureTrimestrielleParEleveEtParFraisRequete->execute(array(
				$idEleve, 'scolarite', 'trimestre1'
			));

			$scolarite1 = $this->obtenirFactureTrimestrielleParEleveEtParFraisRequete->fetch(PDO::FETCH_ASSOC);

			if ($scolarite1)
            {
				$debit = $scolarite1['Reliquat'];

				while($debit > 0 && $creditTotal > 0){
					$debit--;
					$creditTotal--;
				}

				$this->modifierFactureRequete->execute(array(
					$debit,
					0,
					$scolarite1['Id']
				));
			}

			$this->obtenirFactureTrimestrielleParEleveEtParFraisRequete->execute(array(
				$idEleve, 'cantine', 'trimestre1'
			));

			$cantine1 = $this->obtenirFactureTrimestrielleParEleveEtParFraisRequete->fetch(PDO::FETCH_ASSOC);

			if ($cantine1)
            {
				$debit = $cantine1['Reliquat'];

				while($debit > 0 && $creditTotal > 0){
					$debit--;
					$creditTotal--;
				}

				$this->modifierFactureRequete->execute(array(
					$debit,
					0,
					$cantine1['Id']
				));
			}

			$this->obtenirFactureTrimestrielleParEleveEtParFraisRequete->execute(array(
				$idEleve, 'scolarite', 'trimestre2'
			));

			$scolarite2 = $this->obtenirFactureTrimestrielleParEleveEtParFraisRequete->fetch(PDO::FETCH_ASSOC);

			if ($scolarite2)
            {
				$debit = $scolarite2['Reliquat'];

				while($debit > 0 && $creditTotal > 0){
					$debit--;
					$creditTotal--;
				}

				$this->modifierFactureRequete->execute(array(
					$debit,
					0,
					$scolarite2['Id']
				));
			}
			
			$this->obtenirFactureTrimestrielleParEleveEtParFraisRequete->execute(array(
				$idEleve, 'cantine', 'trimestre2'
			));

			$cantine2 = $this->obtenirFactureTrimestrielleParEleveEtParFraisRequete->fetch(PDO::FETCH_ASSOC);

			if ($cantine2)
            {
				$debit = $cantine2['Reliquat'];

				while($debit > 0 && $creditTotal > 0){
					$debit--;
					$creditTotal--;
				}

				$this->modifierFactureRequete->execute(array(
					$debit,
					0,
					$cantine2['Id']
				));
			}

			$this->obtenirFactureTrimestrielleParEleveEtParFraisRequete->execute(array(
				$idEleve, 'scolarite', 'trimestre3'
			));

			$scolarite3 = $this->obtenirFactureTrimestrielleParEleveEtParFraisRequete->fetch(PDO::FETCH_ASSOC);

			if ($scolarite3)
            {
				$debit = $scolarite3['Reliquat'];

				while($debit > 0 && $creditTotal > 0){
					$debit--;
					$creditTotal--;
				}

				$this->modifierFactureRequete->execute(array(
					$debit,
					0,
					$scolarite3['Id']
				));
			}

			$this->obtenirFactureTrimestrielleParEleveEtParFraisRequete->execute(array(
				$idEleve, 'cantine', 'trimestre3'
			));

			$cantine3 = $this->obtenirFactureTrimestrielleParEleveEtParFraisRequete->fetch(PDO::FETCH_ASSOC);

			if ($cantine3)
            {
				$debit = $cantine3['Reliquat'];

				while($debit > 0 && $creditTotal > 0){
					$debit--;
					$creditTotal--;
				}

				$this->modifierFactureRequete->execute(array(
					$debit,
					0,
					$cantine3['Id']
				));
			}

			$this->obtenirFactureAnnuelleParEleveEtParFraisRequete->execute(array(
				$idEleve, 'autre'
			));

			while ($autre = $this->obtenirFactureAnnuelleParEleveEtParFraisRequete->fetch(PDO::FETCH_ASSOC))
            {
				$debit = $autre['Reliquat'];

				while($debit > 0 && $creditTotal > 0){
					$debit--;
					$creditTotal--;
				}

				$this->modifierFactureRequete->execute(array(
					$debit,
					0,
					$autre['Id']
				));
			}

			if($inscription && $creditTotal > 0){
				$this->modifierFactureRequete->execute(array(
					0,
					$creditTotal,
					$inscription['Id']
				));
			}
			else if($reinscription && $creditTotal > 0){
				$this->modifierFactureRequete->execute(array(
					0,
					$creditTotal,
					$reinscription['Id']
				));
			}
			
			return true;
		}
        
        public function obtenirNouveauNumero($idFacture) { 
			
            $nouveauNumero = "INIT";
            $this->obtenirInfosAnneeRequete->execute(array($idFacture));
            $annee = $this->obtenirInfosAnneeRequete->fetch(PDO::FETCH_ASSOC);
            if ($annee)
            {
                $this->obtenirNombreEncaissementsRequete->execute(array($annee['IdAnneeScolaire']));
				$nombre = $this->obtenirNombreEncaissementsRequete->fetch(PDO::FETCH_ASSOC);
				if ($nombre)
				{
					$nouveauNumero = $nombre['nbInc'] + 1;
					$nouveauNumero = str_replace( array( '-'), '', $nouveauNumero . $annee['Nom']);

					while(strlen($nouveauNumero) < 13)
					{
						$nouveauNumero = "0" . $nouveauNumero;
					}
				}
            }
            return $nouveauNumero;
        }
		
		public function encaisserPlusieursFrais($idEleve, $idsFrais, $montant, $typePaiement, $referenceExterne, $dateReference) {
			$TableFrais = explode(';', $idsFrais);
			$montantInitial = $montant;
			
			foreach ($TableFrais as $idFrais) {
				if(!empty($idFrais)){
					$this->obtenirFactureAnnuelleParFactureEtParFraisRequete->execute(array(
						$idEleve, 'inscription', $idFrais
					));

					$inscription = $this->obtenirFactureAnnuelleParFactureEtParFraisRequete->fetch(PDO::FETCH_ASSOC);

					if ($inscription)
					{
						$debit = $inscription['Reliquat'];

						while($debit > 0 && $montant > 0){
							$debit--;
							$montant--;
						}

						$this->modifierFactureRequete->execute(array(
							$debit,
							0,
							$inscription['Id']
						));

						$montantEncaisse = $montantInitial - $montant;

						if($montantEncaisse > 0)
						{
							$numeroAnnee = $this->obtenirNouveauNumero($inscription['Id']);
							$this->encaisserFraisRequete->execute(array($inscription['Id'], $montantEncaisse, $typePaiement, $referenceExterne, $dateReference, $numeroAnnee));
							$encaissement = $this->encaisserFraisRequete->fetch(PDO::FETCH_ASSOC);
							$montantInitial = $montant;
						}
					}
				}
			}
					
			foreach ($TableFrais as $idFrais) {
				if(!empty($idFrais)){
					$this->obtenirFactureAnnuelleParFactureEtParFraisRequete->execute(array(
						$idEleve, 'reinscription', $idFrais
					));

					$reinscription = $this->obtenirFactureAnnuelleParFactureEtParFraisRequete->fetch(PDO::FETCH_ASSOC);

					if ($reinscription)
					{
						$debit = $reinscription['Reliquat'];

						while($debit > 0 && $montant > 0){
							$debit--;
							$montant--;
						}

						$this->modifierFactureRequete->execute(array(
							$debit,
							0,
							$reinscription['Id']
						));

						$montantEncaisse = $montantInitial - $montant;

						if($montantEncaisse > 0)
						{
							$numeroAnnee = $this->obtenirNouveauNumero($reinscription['Id']);
							$this->encaisserFraisRequete->execute(array($reinscription['Id'], $montantEncaisse, $typePaiement, $referenceExterne, $dateReference, $numeroAnnee));
							$encaissement = $this->encaisserFraisRequete->fetch(PDO::FETCH_ASSOC);
							$montantInitial = $montant;
						}
					}
				}
			}
					
			foreach ($TableFrais as $idFrais) {
				if(!empty($idFrais)){
					$this->obtenirFactureAnnuelleParFactureEtParFraisRequete->execute(array(
						$idEleve, 'assurance', $idFrais
					));

					$assurance = $this->obtenirFactureAnnuelleParFactureEtParFraisRequete->fetch(PDO::FETCH_ASSOC);

					if ($assurance)
					{
						$debit = $assurance['Reliquat'];

						while($debit > 0 && $montant > 0){
							$debit--;
							$montant--;
						}

						$this->modifierFactureRequete->execute(array(
							$debit,
							0,
							$assurance['Id']
						));

						$montantEncaisse = $montantInitial - $montant;

						if($montantEncaisse > 0)
						{
							$numeroAnnee = $this->obtenirNouveauNumero($assurance['Id']);
							$this->encaisserFraisRequete->execute(array($assurance['Id'], $montantEncaisse, $typePaiement, $referenceExterne, $dateReference, $numeroAnnee));
							$encaissement = $this->encaisserFraisRequete->fetch(PDO::FETCH_ASSOC);
							$montantInitial = $montant;
						}
					}
				}
			}
					
			foreach ($TableFrais as $idFrais) {
				if(!empty($idFrais)){
					$this->obtenirFactureAnnuelleParFactureEtParFraisRequete->execute(array(
						$idEleve, 'cotisation', $idFrais
					));

					$cotisation = $this->obtenirFactureAnnuelleParFactureEtParFraisRequete->fetch(PDO::FETCH_ASSOC);

					if ($cotisation)
					{
						$debit = $cotisation['Reliquat'];

						while($debit > 0 && $montant > 0){
							$debit--;
							$montant--;
						}

						$this->modifierFactureRequete->execute(array(
							$debit,
							0,
							$cotisation['Id']
						));

						$montantEncaisse = $montantInitial - $montant;

						if($montantEncaisse > 0)
						{
							$numeroAnnee = $this->obtenirNouveauNumero($cotisation['Id']);
							$this->encaisserFraisRequete->execute(array($cotisation['Id'], $montantEncaisse, $typePaiement, $referenceExterne, $dateReference, $numeroAnnee));
							$encaissement = $this->encaisserFraisRequete->fetch(PDO::FETCH_ASSOC);
							$montantInitial = $montant;
						}
					}
				}
			}
					
			foreach ($TableFrais as $idFrais) {
				if(!empty($idFrais)){
					$this->obtenirFactureAnnuelleParFactureEtParFraisRequete->execute(array(
						$idEleve, 'fourniture', $idFrais
					));

					$fourniture = $this->obtenirFactureAnnuelleParFactureEtParFraisRequete->fetch(PDO::FETCH_ASSOC);

					if ($fourniture)
					{
						$debit = $fourniture['Reliquat'];

						while($debit > 0 && $montant > 0){
							$debit--;
							$montant--;
						}

						$this->modifierFactureRequete->execute(array(
							$debit,
							0,
							$fourniture['Id']
						));

						$montantEncaisse = $montantInitial - $montant;

						if($montantEncaisse > 0)
						{
							$numeroAnnee = $this->obtenirNouveauNumero($fourniture['Id']);
							$this->encaisserFraisRequete->execute(array($fourniture['Id'], $montantEncaisse, $typePaiement, $referenceExterne, $dateReference, $numeroAnnee));
							$encaissement = $this->encaisserFraisRequete->fetch(PDO::FETCH_ASSOC);
							$montantInitial = $montant;
						}
					}
				}
			}
					
			foreach ($TableFrais as $idFrais) {
				if(!empty($idFrais)){
					$this->obtenirFactureAnnuelleParFactureEtParFraisRequete->execute(array(
						$idEleve, 'manuel', $idFrais
					));

					$manuel = $this->obtenirFactureAnnuelleParFactureEtParFraisRequete->fetch(PDO::FETCH_ASSOC);

					if ($manuel)
					{
						$debit = $manuel['Reliquat'];

						while($debit > 0 && $montant > 0){
							$debit--;
							$montant--;
						}

						$this->modifierFactureRequete->execute(array(
							$debit,
							0,
							$manuel['Id']
						));

						$montantEncaisse = $montantInitial - $montant;

						if($montantEncaisse > 0)
						{
							$numeroAnnee = $this->obtenirNouveauNumero($manuel['Id']);
							$this->encaisserFraisRequete->execute(array($manuel['Id'], $montantEncaisse, $typePaiement, $referenceExterne, $dateReference, $numeroAnnee));
							$encaissement = $this->encaisserFraisRequete->fetch(PDO::FETCH_ASSOC);
							$montantInitial = $montant;
						}
					}
				}
			}
					
			foreach ($TableFrais as $idFrais) {
				if(!empty($idFrais)){
					$this->obtenirFactureTrimestrielleParFactureEtParFraisRequete->execute(array(
						$idEleve, 'scolarite', 'trimestre1', $idFrais
					));

					$scolarite1 = $this->obtenirFactureTrimestrielleParFactureEtParFraisRequete->fetch(PDO::FETCH_ASSOC);

					if ($scolarite1)
					{
						$debit = $scolarite1['Reliquat'];

						while($debit > 0 && $montant > 0){
							$debit--;
							$montant--;
						}

						$this->modifierFactureRequete->execute(array(
							$debit,
							0,
							$scolarite1['Id']
						));

						$montantEncaisse = $montantInitial - $montant;

						if($montantEncaisse > 0)
						{
							$numeroAnnee = $this->obtenirNouveauNumero($scolarite1['Id']);
							$this->encaisserFraisRequete->execute(array($scolarite1['Id'], $montantEncaisse, $typePaiement, $referenceExterne, $dateReference, $numeroAnnee));
							$encaissement = $this->encaisserFraisRequete->fetch(PDO::FETCH_ASSOC);
							$montantInitial = $montant;
						}
					}
				}
			}
					
			foreach ($TableFrais as $idFrais) {
				if(!empty($idFrais)){
					$this->obtenirFactureTrimestrielleParFactureEtParFraisRequete->execute(array(
						$idEleve, 'cantine', 'trimestre1', $idFrais
					));

					$cantine1 = $this->obtenirFactureTrimestrielleParFactureEtParFraisRequete->fetch(PDO::FETCH_ASSOC);

					if ($cantine1)
					{
						$debit = $cantine1['Reliquat'];

						while($debit > 0 && $montant > 0){
							$debit--;
							$montant--;
						}

						$this->modifierFactureRequete->execute(array(
							$debit,
							0,
							$cantine1['Id']
						));

						$montantEncaisse = $montantInitial - $montant;

						if($montantEncaisse > 0)
						{
							$numeroAnnee = $this->obtenirNouveauNumero($cantine1['Id']);
							$this->encaisserFraisRequete->execute(array($cantine1['Id'], $montantEncaisse, $typePaiement, $referenceExterne, $dateReference, $numeroAnnee));
							$encaissement = $this->encaisserFraisRequete->fetch(PDO::FETCH_ASSOC);
							$montantInitial = $montant;
						}
					}
				}
			}
					
			foreach ($TableFrais as $idFrais) {
				if(!empty($idFrais)){
					$this->obtenirFactureTrimestrielleParFactureEtParFraisRequete->execute(array(
						$idEleve, 'scolarite', 'trimestre2', $idFrais
					));

					$scolarite2 = $this->obtenirFactureTrimestrielleParFactureEtParFraisRequete->fetch(PDO::FETCH_ASSOC);

					if ($scolarite2)
					{
						$debit = $scolarite2['Reliquat'];

						while($debit > 0 && $montant > 0){
							$debit--;
							$montant--;
						}

						$this->modifierFactureRequete->execute(array(
							$debit,
							0,
							$scolarite2['Id']
						));

						$montantEncaisse = $montantInitial - $montant;

						if($montantEncaisse > 0)
						{
							$numeroAnnee = $this->obtenirNouveauNumero($scolarite2['Id']);
							$this->encaisserFraisRequete->execute(array($scolarite2['Id'], $montantEncaisse, $typePaiement, $referenceExterne, $dateReference, $numeroAnnee));
							$encaissement = $this->encaisserFraisRequete->fetch(PDO::FETCH_ASSOC);
							$montantInitial = $montant;
						}
					}
				}
			}
					
			foreach ($TableFrais as $idFrais) {
				if(!empty($idFrais)){
					$this->obtenirFactureTrimestrielleParFactureEtParFraisRequete->execute(array(
						$idEleve, 'cantine', 'trimestre2', $idFrais
					));

					$cantine2 = $this->obtenirFactureTrimestrielleParFactureEtParFraisRequete->fetch(PDO::FETCH_ASSOC);

					if ($cantine2)
					{
						$debit = $cantine2['Reliquat'];

						while($debit > 0 && $montant > 0){
							$debit--;
							$montant--;
						}

						$this->modifierFactureRequete->execute(array(
							$debit,
							0,
							$cantine2['Id']
						));

						$montantEncaisse = $montantInitial - $montant;

						if($montantEncaisse > 0)
						{
							$numeroAnnee = $this->obtenirNouveauNumero($cantine2['Id']);
							$this->encaisserFraisRequete->execute(array($cantine2['Id'], $montantEncaisse, $typePaiement, $referenceExterne, $dateReference, $numeroAnnee));
							$encaissement = $this->encaisserFraisRequete->fetch(PDO::FETCH_ASSOC);
							$montantInitial = $montant;
						}
					}
				}
			}
					
			foreach ($TableFrais as $idFrais) {
				if(!empty($idFrais)){
					$this->obtenirFactureTrimestrielleParFactureEtParFraisRequete->execute(array(
						$idEleve, 'scolarite', 'trimestre3', $idFrais
					));

					$scolarite3 = $this->obtenirFactureTrimestrielleParFactureEtParFraisRequete->fetch(PDO::FETCH_ASSOC);

					if ($scolarite3)
					{
						$debit = $scolarite3['Reliquat'];

						while($debit > 0 && $montant > 0){
							$debit--;
							$montant--;
						}

						$this->modifierFactureRequete->execute(array(
							$debit,
							0,
							$scolarite3['Id']
						));

						$montantEncaisse = $montantInitial - $montant;

						if($montantEncaisse > 0)
						{
							$numeroAnnee = $this->obtenirNouveauNumero($scolarite3['Id']);
							$this->encaisserFraisRequete->execute(array($scolarite3['Id'], $montantEncaisse, $typePaiement, $referenceExterne, $dateReference, $numeroAnnee));
							$encaissement = $this->encaisserFraisRequete->fetch(PDO::FETCH_ASSOC);
							$montantInitial = $montant;
						}
					}
				}
			}
					
			foreach ($TableFrais as $idFrais) {
				if(!empty($idFrais)){
					$this->obtenirFactureTrimestrielleParFactureEtParFraisRequete->execute(array(
						$idEleve, 'cantine', 'trimestre3', $idFrais
					));

					$cantine3 = $this->obtenirFactureTrimestrielleParFactureEtParFraisRequete->fetch(PDO::FETCH_ASSOC);

					if ($cantine3)
					{
						$debit = $cantine3['Reliquat'];

						while($debit > 0 && $montant > 0){
							$debit--;
							$montant--;
						}

						$this->modifierFactureRequete->execute(array(
							$debit,
							0,
							$cantine3['Id']
						));

						$montantEncaisse = $montantInitial - $montant;

						if($montantEncaisse > 0)
						{
							$numeroAnnee = $this->obtenirNouveauNumero($cantine3['Id']);
							$this->encaisserFraisRequete->execute(array($cantine3['Id'], $montantEncaisse, $typePaiement, $referenceExterne, $dateReference, $numeroAnnee));
							$encaissement = $this->encaisserFraisRequete->fetch(PDO::FETCH_ASSOC);
							$montantInitial = $montant;
						}
					}
				}
			}
					
			foreach ($TableFrais as $idFrais) {
				if(!empty($idFrais)){
					$this->obtenirFactureAnnuelleParFactureEtParFraisRequete->execute(array(
						$idEleve, 'autre', $idFrais
					));

					while ($autre = $this->obtenirFactureAnnuelleParFactureEtParFraisRequete->fetch(PDO::FETCH_ASSOC))
					{
						$debit = $autre['Reliquat'];

						while($debit > 0 && $montant > 0){
							$debit--;
							$montant--;
						}

						$this->modifierFactureRequete->execute(array(
							$debit,
							0,
							$autre['Id']
						));

						$montantEncaisse = $montantInitial - $montant;

						if($montantEncaisse > 0)
						{
							$numeroAnnee = $this->obtenirNouveauNumero($autre['Id']);
							$this->encaisserFraisRequete->execute(array($autre['Id'], $montantEncaisse, $typePaiement, $referenceExterne, $dateReference, $numeroAnnee));
							$encaissement = $this->encaisserFraisRequete->fetch(PDO::FETCH_ASSOC);
							$montantInitial = $montant;
						}
					}
				}
			}

			if($inscription && $montant > 0){
				$this->modifierFactureRequete->execute(array(
					0,
					$montant,
					$inscription['Id']
				));

				$numeroAnnee = $this->obtenirNouveauNumero($inscription['Id']);
				$this->encaisserFraisRequete->execute(array($inscription['Id'], $montant, $typePaiement, $referenceExterne, $dateReference, $numeroAnnee));
				$encaissement = $this->encaisserFraisRequete->fetch(PDO::FETCH_ASSOC);
			}
			else if($reinscription && $montant > 0){
				$this->modifierFactureRequete->execute(array(
					0,
					$montant,
					$reinscription['Id']
				));

				$numeroAnnee = $this->obtenirNouveauNumero($reinscription['Id']);
				$this->encaisserFraisRequete->execute(array($reinscription['Id'], $montant, $typePaiement, $referenceExterne, $dateReference, $numeroAnnee));
				$encaissement = $this->encaisserFraisRequete->fetch(PDO::FETCH_ASSOC);
			}
			else if($assurance && $montant > 0){
				$this->modifierFactureRequete->execute(array(
					0,
					$montant,
					$assurance['Id']
				));

				$numeroAnnee = $this->obtenirNouveauNumero($assurance['Id']);
				$this->encaisserFraisRequete->execute(array($assurance['Id'], $montant, $typePaiement, $referenceExterne, $dateReference, $numeroAnnee));
				$encaissement = $this->encaisserFraisRequete->fetch(PDO::FETCH_ASSOC);
			}
			else if($cotisation && $montant > 0){
				$this->modifierFactureRequete->execute(array(
					0,
					$montant,
					$cotisation['Id']
				));

				$numeroAnnee = $this->obtenirNouveauNumero($cotisation['Id']);
				$this->encaisserFraisRequete->execute(array($cotisation['Id'], $montant, $typePaiement, $referenceExterne, $dateReference, $numeroAnnee));
				$encaissement = $this->encaisserFraisRequete->fetch(PDO::FETCH_ASSOC);
			}
			else if($fourniture && $montant > 0){
				$this->modifierFactureRequete->execute(array(
					0,
					$montant,
					$fourniture['Id']
				));

				$numeroAnnee = $this->obtenirNouveauNumero($fourniture['Id']);
				$this->encaisserFraisRequete->execute(array($fourniture['Id'], $montant, $typePaiement, $referenceExterne, $dateReference, $numeroAnnee));
				$encaissement = $this->encaisserFraisRequete->fetch(PDO::FETCH_ASSOC);
			}
			else if($manuel && $montant > 0){
				$this->modifierFactureRequete->execute(array(
					0,
					$montant,
					$manuel['Id']
				));

				$numeroAnnee = $this->obtenirNouveauNumero($manuel['Id']);
				$this->encaisserFraisRequete->execute(array($manuel['Id'], $montant, $typePaiement, $referenceExterne, $dateReference, $numeroAnnee));
				$encaissement = $this->encaisserFraisRequete->fetch(PDO::FETCH_ASSOC);
			}
			else if($scolarite1 && $montant > 0){
				$this->modifierFactureRequete->execute(array(
					0,
					$montant,
					$scolarite1['Id']
				));

				$numeroAnnee = $this->obtenirNouveauNumero($scolarite1['Id']);
				$this->encaisserFraisRequete->execute(array($scolarite1['Id'], $montant, $typePaiement, $referenceExterne, $dateReference, $numeroAnnee));
				$encaissement = $this->encaisserFraisRequete->fetch(PDO::FETCH_ASSOC);
			}
			else if($cantine1 && $montant > 0){
				$this->modifierFactureRequete->execute(array(
					0,
					$montant,
					$cantine1['Id']
				));

				$numeroAnnee = $this->obtenirNouveauNumero($cantine1['Id']);
				$this->encaisserFraisRequete->execute(array($cantine1['Id'], $montant, $typePaiement, $referenceExterne, $dateReference, $numeroAnnee));
				$encaissement = $this->encaisserFraisRequete->fetch(PDO::FETCH_ASSOC);
			}
			else if($scolarite2 && $montant > 0){
				$this->modifierFactureRequete->execute(array(
					0,
					$montant,
					$scolarite2['Id']
				));

				$numeroAnnee = $this->obtenirNouveauNumero($scolarite2['Id']);
				$this->encaisserFraisRequete->execute(array($scolarite2['Id'], $montant, $typePaiement, $referenceExterne, $dateReference, $numeroAnnee));
				$encaissement = $this->encaisserFraisRequete->fetch(PDO::FETCH_ASSOC);
			}
			else if($cantine2 && $montant > 0){
				$this->modifierFactureRequete->execute(array(
					0,
					$montant,
					$cantine2['Id']
				));

				$numeroAnnee = $this->obtenirNouveauNumero($cantine2['Id']);
				$this->encaisserFraisRequete->execute(array($cantine2['Id'], $montant, $typePaiement, $referenceExterne, $dateReference, $numeroAnnee));
				$encaissement = $this->encaisserFraisRequete->fetch(PDO::FETCH_ASSOC);
			}
			else if($scolarite3 && $montant > 0){
				$this->modifierFactureRequete->execute(array(
					0,
					$montant,
					$scolarite3['Id']
				));

				$numeroAnnee = $this->obtenirNouveauNumero($scolarite3['Id']);
				$this->encaisserFraisRequete->execute(array($scolarite3['Id'], $montant, $typePaiement, $referenceExterne, $dateReference, $numeroAnnee));
				$encaissement = $this->encaisserFraisRequete->fetch(PDO::FETCH_ASSOC);
			}
			else if($cantine3 && $montant > 0){
				$this->modifierFactureRequete->execute(array(
					0,
					$montant,
					$cantine3['Id']
				));

				$numeroAnnee = $this->obtenirNouveauNumero($cantine3['Id']);
				$this->encaisserFraisRequete->execute(array($cantine3['Id'], $montant, $typePaiement, $referenceExterne, $dateReference, $numeroAnnee));
				$encaissement = $this->encaisserFraisRequete->fetch(PDO::FETCH_ASSOC);
			}
			
			return true;
		}
		
		public function repartirCreditSurReliquat($idEleve) { 
			$creditTotal = 0;
			$this->obtenirFactureTotalParEleveRequete->execute(array(
				$idEleve
			));
			while ($result = $this->obtenirFactureTotalParEleveRequete->fetch(PDO::FETCH_ASSOC))
            {
				$creditTotal += $result['Surplus'];
			}

			$creditInitial = $creditTotal;

			$this->obtenirFactureAnnuelleParEleveEtParFraisRequete->execute(array(
				$idEleve, 'inscription'
			));

			$inscription = $this->obtenirFactureAnnuelleParEleveEtParFraisRequete->fetch(PDO::FETCH_ASSOC);

			if ($inscription)
            {
				$debit = $inscription['Reliquat'];

				while($debit > 0 && $creditTotal > 0){
					$debit--;
					$creditTotal--;
				}

				$this->modifierFactureRequete->execute(array(
					$debit,
					0,
					$inscription['Id']
				));
			}
			
			$this->obtenirFactureAnnuelleParEleveEtParFraisRequete->execute(array(
				$idEleve, 'reinscription'
			));

			$reinscription = $this->obtenirFactureAnnuelleParEleveEtParFraisRequete->fetch(PDO::FETCH_ASSOC);

			if ($reinscription)
            {
				$debit = $reinscription['Reliquat'];

				while($debit > 0 && $creditTotal > 0){
					$debit--;
					$creditTotal--;
				}

				$this->modifierFactureRequete->execute(array(
					$debit,
					0,
					$reinscription['Id']
				));
			}
			
			$this->obtenirFactureAnnuelleParEleveEtParFraisRequete->execute(array(
				$idEleve, 'assurance'
			));

			$assurance = $this->obtenirFactureAnnuelleParEleveEtParFraisRequete->fetch(PDO::FETCH_ASSOC);

			if ($assurance)
            {
				$debit = $assurance['Reliquat'];

				while($debit > 0 && $creditTotal > 0){
					$debit--;
					$creditTotal--;
				}

				$this->modifierFactureRequete->execute(array(
					$debit,
					0,
					$assurance['Id']
				));
			}

			$this->obtenirFactureAnnuelleParEleveEtParFraisRequete->execute(array(
				$idEleve, 'cotisation'
			));

			$cotisation = $this->obtenirFactureAnnuelleParEleveEtParFraisRequete->fetch(PDO::FETCH_ASSOC);

			if ($cotisation)
            {
				$debit = $cotisation['Reliquat'];

				while($debit > 0 && $creditTotal > 0){
					$debit--;
					$creditTotal--;
				}

				$this->modifierFactureRequete->execute(array(
					$debit,
					0,
					$cotisation['Id']
				));
			}

			$this->obtenirFactureAnnuelleParEleveEtParFraisRequete->execute(array(
				$idEleve, 'fourniture'
			));

			$fourniture = $this->obtenirFactureAnnuelleParEleveEtParFraisRequete->fetch(PDO::FETCH_ASSOC);

			if ($fourniture)
            {
				$debit = $fourniture['Reliquat'];

				while($debit > 0 && $creditTotal > 0){
					$debit--;
					$creditTotal--;
				}

				$this->modifierFactureRequete->execute(array(
					$debit,
					0,
					$fourniture['Id']
				));
			}
			
			$this->obtenirFactureAnnuelleParEleveEtParFraisRequete->execute(array(
				$idEleve, 'manuel'
			));

			$manuel = $this->obtenirFactureAnnuelleParEleveEtParFraisRequete->fetch(PDO::FETCH_ASSOC);

			if ($manuel)
            {
				$debit = $manuel['Reliquat'];

				while($debit > 0 && $creditTotal > 0){
					$debit--;
					$creditTotal--;
				}

				$this->modifierFactureRequete->execute(array(
					$debit,
					0,
					$manuel['Id']
				));
			}

			$this->obtenirFactureTrimestrielleParEleveEtParFraisRequete->execute(array(
				$idEleve, 'scolarite', 'trimestre1'
			));

			$scolarite1 = $this->obtenirFactureTrimestrielleParEleveEtParFraisRequete->fetch(PDO::FETCH_ASSOC);

			if ($scolarite1)
            {
				$debit = $scolarite1['Reliquat'];

				while($debit > 0 && $creditTotal > 0){
					$debit--;
					$creditTotal--;
				}

				$this->modifierFactureRequete->execute(array(
					$debit,
					0,
					$scolarite1['Id']
				));
			}

			$this->obtenirFactureTrimestrielleParEleveEtParFraisRequete->execute(array(
				$idEleve, 'cantine', 'trimestre1'
			));

			$cantine1 = $this->obtenirFactureTrimestrielleParEleveEtParFraisRequete->fetch(PDO::FETCH_ASSOC);

			if ($cantine1)
            {
				$debit = $cantine1['Reliquat'];

				while($debit > 0 && $creditTotal > 0){
					$debit--;
					$creditTotal--;
				}

				$this->modifierFactureRequete->execute(array(
					$debit,
					0,
					$cantine1['Id']
				));
			}

			$this->obtenirFactureTrimestrielleParEleveEtParFraisRequete->execute(array(
				$idEleve, 'scolarite', 'trimestre2'
			));

			$scolarite2 = $this->obtenirFactureTrimestrielleParEleveEtParFraisRequete->fetch(PDO::FETCH_ASSOC);

			if ($scolarite2)
            {
				$debit = $scolarite2['Reliquat'];

				while($debit > 0 && $creditTotal > 0){
					$debit--;
					$creditTotal--;
				}

				$this->modifierFactureRequete->execute(array(
					$debit,
					0,
					$scolarite2['Id']
				));
			}
			
			$this->obtenirFactureTrimestrielleParEleveEtParFraisRequete->execute(array(
				$idEleve, 'cantine', 'trimestre2'
			));

			$cantine2 = $this->obtenirFactureTrimestrielleParEleveEtParFraisRequete->fetch(PDO::FETCH_ASSOC);

			if ($cantine2)
            {
				$debit = $cantine2['Reliquat'];

				while($debit > 0 && $creditTotal > 0){
					$debit--;
					$creditTotal--;
				}

				$this->modifierFactureRequete->execute(array(
					$debit,
					0,
					$cantine2['Id']
				));
			}

			$this->obtenirFactureTrimestrielleParEleveEtParFraisRequete->execute(array(
				$idEleve, 'scolarite', 'trimestre3'
			));

			$scolarite3 = $this->obtenirFactureTrimestrielleParEleveEtParFraisRequete->fetch(PDO::FETCH_ASSOC);

			if ($scolarite3)
            {
				$debit = $scolarite3['Reliquat'];

				while($debit > 0 && $creditTotal > 0){
					$debit--;
					$creditTotal--;
				}

				$this->modifierFactureRequete->execute(array(
					$debit,
					0,
					$scolarite3['Id']
				));
			}

			$this->obtenirFactureTrimestrielleParEleveEtParFraisRequete->execute(array(
				$idEleve, 'cantine', 'trimestre3'
			));

			$cantine3 = $this->obtenirFactureTrimestrielleParEleveEtParFraisRequete->fetch(PDO::FETCH_ASSOC);

			if ($cantine3)
            {
				$debit = $cantine3['Reliquat'];

				while($debit > 0 && $creditTotal > 0){
					$debit--;
					$creditTotal--;
				}

				$this->modifierFactureRequete->execute(array(
					$debit,
					0,
					$cantine3['Id']
				));
			}

			$this->obtenirFactureAnnuelleParEleveEtParFraisRequete->execute(array(
				$idEleve, 'autre'
			));

			while ($autre = $this->obtenirFactureAnnuelleParEleveEtParFraisRequete->fetch(PDO::FETCH_ASSOC))
            {
				$debit = $autre['Reliquat'];

				while($debit > 0 && $creditTotal > 0){
					$debit--;
					$creditTotal--;
				}

				$this->modifierFactureRequete->execute(array(
					$debit,
					0,
					$autre['Id']
				));
			}

			if($inscription && $creditTotal > 0){
				$this->modifierFactureRequete->execute(array(
					0,
					$creditTotal,
					$inscription['Id']
				));
			}
			else if($reinscription && $creditTotal > 0){
				$this->modifierFactureRequete->execute(array(
					0,
					$creditTotal,
					$reinscription['Id']
				));
			}
			
			return true;
		}
        
		public function obtenirFactureTotalParEleve($idEleve) { 
			$debit = 0;
			$credit = 0;
            $factureTotal = array();
			$this->obtenirFactureTotalParEleveRequete->execute(array(
				$idEleve
			));
			while ($result = $this->obtenirFactureTotalParEleveRequete->fetch(PDO::FETCH_ASSOC))
            {
				$debit += $result['Reliquat'];
				$credit += $result['Surplus'];
            }
			$factureTotal['debit'] = $debit;
			$factureTotal['credit'] = $credit;
            return $factureTotal;
		}
        
        public function encaisserFrais($idFacture, $montant, $typePaiement, $referenceExterne, $dateReference) {
			$reponse = array();
			$numeroAnnee = "000012023";
			$this->obtenirFactureParIdRequete->execute(array($idFacture));
            $result = $this->obtenirFactureParIdRequete->fetch(PDO::FETCH_ASSOC);
            if ($result)
            {
				$reliquat = $result['Reliquat'];
				$surplus = $result['Surplus'];
				$partAmbassade = $result['PartAmbassade'];
				
				if($reliquat < $montant){
					$surplus = $montant - $reliquat;
					$reliquat = 0;
				}
				else{
					$reliquat = $reliquat - $montant;
				}
				
				$this->modifierFactureRequete->execute(array(
					$reliquat,
					$surplus,
					$idFacture
				));

				if($partAmbassade)
				{
					$this->existeEncaissementAmbassadeRequete->execute(array($idFacture));
					$nRows = $this->existeEncaissementAmbassadeRequete->fetchColumn();

					if (!$nRows)
					{
						$numeroAnnee = $this->obtenirNouveauNumero($idFacture);
						$this->encaisserFraisAmbassadeRequete->execute(array($idFacture, $partAmbassade, 'ambassade', $numeroAnnee));
						$encaissement = $this->encaisserFraisAmbassadeRequete->fetch(PDO::FETCH_ASSOC);
					}
				}

				$numeroAnnee = $this->obtenirNouveauNumero($idFacture);
				$this->encaisserFraisRequete->execute(array($idFacture, $montant, $typePaiement, $referenceExterne, $dateReference, $numeroAnnee));
				$encaissement = $this->encaisserFraisRequete->fetch(PDO::FETCH_ASSOC);
				$reponse['id'] = $encaissement['Id'];
            }
			else
			{
				$reponse['message'] = "Une erreur inattendue est survenue, veuillez contacter l'administrateur avec le code : EF_FNE";
			}
			return $reponse;
        }
        
        public function rembourserFrais($idFacture, $montant) {
			$reponse = array();
            $this->obtenirFactureParIdRequete->execute(array($idFacture));
            $result = $this->obtenirFactureParIdRequete->fetch(PDO::FETCH_ASSOC);
            if ($result)
            {
				$succes = true;
				$reliquat = $result['Reliquat'];
				$surplus = $result['Surplus'];
				$partParent = $result['PartParent'];
				
				$montantInter = $montant;

				if($surplus == $montantInter){
					$surplus = 0;
				}
				else if($surplus + ($partParent - $reliquat) < $montantInter){
					$succes = false;
					$reponse['message'] = "Il est impossible d'effectuer un remboursement supérieur à la somme du crédit et du montant déjà payée soit " . (($partParent - $reliquat) + $surplus) . " pour ce cas";
				}
				else{
					$montantInter = $montantInter - $surplus;
					$surplus = 0;
					$reliquat = $reliquat + $montantInter;
					if($montantInter == $partParent){
						$reponse['aFaire'] = "Désabonnement à effectuer";
					}
					else if($montantInter > $partParent){
						$succes = false;
						$reponse['message'] = "Une erreur inattendue est survenue, veuillez contacter l'administrateur avec le code : RF_MSF";
					}
				}
				
				if($succes)
				{
					$this->modifierFactureRequete->execute(array(
						$reliquat,
						$surplus,
						$idFacture
					));
					$this->rembourserFraisRequete->execute(array($idFacture, $montant));
					$remboursement = $this->rembourserFraisRequete->fetch(PDO::FETCH_ASSOC);
					$reponse['id'] = $remboursement['Id'];
				}
            }
			else
			{
				$reponse['message'] = "Une erreur inattendue est survenue, veuillez contacter l'administrateur avec le code : RF_FNE";
			}
			return $reponse;
        }
		
        public function modifierEncaissementFrais($montant, $typePaiement, $referenceExterne, $dateReference, $id) {
			$reponse = array();
            $this->obtenirEncaissementParIdRequete->execute(array($id));
            $result = $this->obtenirEncaissementParIdRequete->fetch(PDO::FETCH_ASSOC);
            if ($result)
            {
				$idFacture = $result['IdFacture'];
				$ancienMontant = $result['Montant'];
				
				$this->obtenirFactureParIdRequete->execute(array($idFacture));
				$facture = $this->obtenirFactureParIdRequete->fetch(PDO::FETCH_ASSOC);
				if ($facture)
				{
					$succes = true;
					$reliquat = $facture['Reliquat'];
					$surplus = $facture['Surplus'];
					$partParent = $facture['PartParent'];
					
					if($ancienMontant == $surplus)
					{
						$surplus = 0;
					}
					else if($ancienMontant <= ($partParent - $reliquat) + $surplus)
					{
						$ancienMontant = $surplus - $ancienMontant;
						if($ancienMontant < 0)
						{
							$reliquat = $reliquat + (-1 * $ancienMontant);
							$surplus = 0;
						}
						else
						{
							$surplus = $ancienMontant;
						}
					}
					else
					{
						$reliquat = $reliquat + $ancienMontant;
					}
					
					$montantInter = $montant;

					if($montantInter <= $reliquat)
					{
						$reliquat = $reliquat - $montantInter;
					}
					else
					{
						$montantInter = $montantInter - $reliquat;
						$reliquat = 0;
						$surplus = $montantInter;
					}
					
					if($reliquat != 0 && $surplus != 0)
					{
						while($surplus > 0)
						{
							$reliquat--;
							$surplus--;
						}
					}
					
					if ($succes)
					{
						$this->modifierFactureRequete->execute(array(
							$reliquat,
							$surplus,
							$idFacture
						));
						$this->modifierEncaissementFraisRequete->execute(array(
							$montant,
							$typePaiement,
							$referenceExterne,
							$dateReference,
							$id
						));
					}
				}
				else
				{
					$reponse['message'] = "Une erreur inattendue est survenue, veuillez contacter l'administrateur avec le code : MEF_FNE";
				}
            }
			else
			{
				$reponse['message'] = "Une erreur inattendue est survenue, veuillez contacter l'administrateur avec le code : MEF_ENE";
			}
			return $reponse;
        }
		
        public function modifierRemboursementFrais($montant, $id) {
			$reponse = array();
			$this->obtenirRemboursementParIdRequete->execute(array($id));
            $result = $this->obtenirRemboursementParIdRequete->fetch(PDO::FETCH_ASSOC);
            if ($result)
            {
				$idFacture = $result['IdFacture'];
				$ancienMontant = $result['Montant'];
				
				$this->obtenirFactureParIdRequete->execute(array($idFacture));
				$facture = $this->obtenirFactureParIdRequete->fetch(PDO::FETCH_ASSOC);
				if ($facture)
				{
					$succes = true;
					$reliquat = $facture['Reliquat'];
					$surplus = $facture['Surplus'];
					$partParent = $facture['PartParent'];
					
					if($reliquat == 0)
					{
						$surplus = $surplus + $ancienMontant;
					}
					else
					{
						$ancienMontant = $reliquat - $ancienMontant;
						if($ancienMontant < 0)
						{
							$surplus = $ancienMontant * -1;
							$reliquat = 0;
						}
						else
						{
							$reliquat = $ancienMontant;
						}
					}
						
					$montantInter = $montant;

					if($montantInter == $surplus)
					{
						$surplus = 0;
					}
					else if($montantInter > $surplus + ($partParent - $reliquat))
					{
						$succes = false;
						$reponse['message'] = "Il est impossible d'effectuer un remboursement supérieur à la somme du crédit et du montant déjà payée soit " . (($partParent - $reliquat) + $surplus) . " pour ce cas";
					}
					else
					{
						$montantInter = $montantInter - $surplus;
						$surplus = 0;
						$reliquat = $reliquat + $montantInter;
						if($montantInter == $partParent)
						{
							$reponse['aFaire'] = "Désabonnement à effectuer";
						}
						else if($montantInter > $partParent)
						{
							$succes = false;
							$reponse['message'] = "Une erreur inattendue est survenue, veuillezcontacter l'administrateur avec le code : MRF_MSF";
						}
					}
					
					if ($succes)
					{						
						$this->modifierFactureRequete->execute(array(
							$reliquat,
							$surplus,
							$idFacture
						));
						$this->modifierRemboursementFraisRequete->execute(array(
							$montant,
							$id
						));
					}
				}
				else
				{
					$reponse['message'] = "Une erreur inattendue est survenue, veuillez contacter l'administrateur avec le code : MRF_FNE";
				}
			}
			else
			{
				$reponse['message'] = "Une erreur inattendue est survenue, veuillezcontacter l'administrateur avec le code : MRF_RNE";
			}
			return $reponse;
        }
        
		public function obtenirListeTransactionsParEleve($idEleve, $idAnneeScolaire) { 
            $transactionsListe = array();

			if($idAnneeScolaire)
			{
				$this->obtenirListeTransactionsParEleveParAnneeRequete->execute(array(
					$idEleve,
					$idAnneeScolaire,
					$idEleve,
					$idAnneeScolaire
				));
				while ($result = $this->obtenirListeTransactionsParEleveParAnneeRequete->fetch(PDO::FETCH_ASSOC))
				{
					$transactionInfo = array();
					
					$transactionInfo['id'] = $result['Id'];
					$transactionInfo['date'] = $result['DateTrx'];
					$transactionInfo['amount'] = $result['Montant'];
					$transactionInfo['type'] = $result['Type'];
					$transactionInfo['matched'] = $result['Apparie'];
					$transactionInfo['cost'] = $result['Frais'] . " (" . $result['Annee'] . ")";
					$transactionInfo['paymentType'] = $result['TypePaiement'];
					$transactionInfo['externalReference'] = $result['ReferenceExterne'];
					$transactionInfo['referenceDate'] = $result['DateReference'];
					$transactionInfo['yearNumber'] = $result['NumeroAnnee'];
					
					$transactionsListe[$result['Id']] = $transactionInfo;
				}
			}
			else
			{
				$this->obtenirListeTransactionsParEleveRequete->execute(array(
					$idEleve,
					$idEleve
				));
				while ($result = $this->obtenirListeTransactionsParEleveRequete->fetch(PDO::FETCH_ASSOC))
				{
					$transactionInfo = array();
					
					$transactionInfo['id'] = $result['Id'];
					$transactionInfo['date'] = $result['DateTrx'];
					$transactionInfo['amount'] = $result['Montant'];
					$transactionInfo['type'] = $result['Type'];
					$transactionInfo['matched'] = $result['Apparie'];
					$transactionInfo['cost'] = $result['Frais'] . " (" . $result['Annee'] . ")";
					$transactionInfo['paymentType'] = $result['TypePaiement'];
					$transactionInfo['externalReference'] = $result['ReferenceExterne'];
					$transactionInfo['referenceDate'] = $result['DateReference'];
					$transactionInfo['yearNumber'] = $result['NumeroAnnee'];
					
					$transactionsListe[$result['Id']] = $transactionInfo;
				}
			}

            return $transactionsListe;
        }
        
        public function obtenirListeImpayesParSection($idAnneeScolaire, $idSection) { 
            $liste = array();
            $this->obtenirListeImpayesParSectionRequete->execute(array($idAnneeScolaire, $idSection));
			$index = 0;
            while ($result = $this->obtenirListeImpayesParSectionRequete->fetch(PDO::FETCH_ASSOC))
            {
                $donneeFrais = array();
				
                $donneeFrais['sectionName'] = $result['Section'];
                $donneeFrais['levelName'] = $result['Niveau'];
                $donneeFrais['className'] = $result['Classe'];
                $donneeFrais['matricule'] = $result['Matricule'];
                $donneeFrais['name'] = $result['Nom'];
				$donneeFrais['firstNames'] = $result['Prenoms'];
                $donneeFrais['amount'] = $result['Montant'];
                $donneeFrais['discount'] = $result['Reduction'];
                $donneeFrais['parentAmount'] = $result['PartParent'];
                $donneeFrais['ambassyAmount'] = $result['PartAmbassade'];
                $donneeFrais['debit'] = $result['Reliquat'];
				$donneeFrais['credit'] = $result['Surplus'];
				$donneeFrais['costName'] = $result['Frais'];
				
                $liste[$index] = $donneeFrais;
				$index++;
            }
            return $liste;
        }
        
        public function obtenirListeImpayesParNiveau($idAnneeScolaire, $idNiveau, $idSection) { 
            $liste = array();
            $this->obtenirListeImpayesParNiveauRequete->execute(array($idAnneeScolaire, $idNiveau, $idSection, $idNiveau));
			$index = 0;
            while ($result = $this->obtenirListeImpayesParNiveauRequete->fetch(PDO::FETCH_ASSOC))
            {
                $donneeFrais = array();
				
                $donneeFrais['sectionName'] = $result['Section'];
                $donneeFrais['levelName'] = $result['Niveau'];
                $donneeFrais['className'] = $result['Classe'];
                $donneeFrais['matricule'] = $result['Matricule'];
                $donneeFrais['name'] = $result['Nom'];
                $donneeFrais['firstNames'] = $result['Prenoms'];
                $donneeFrais['amount'] = $result['Montant'];
                $donneeFrais['discount'] = $result['Reduction'];
                $donneeFrais['parentAmount'] = $result['PartParent'];
                $donneeFrais['ambassyAmount'] = $result['PartAmbassade'];
                $donneeFrais['debit'] = $result['Reliquat'];
                $donneeFrais['credit'] = $result['Surplus'];
				$donneeFrais['costName'] = $result['Frais'];
				
                $liste[$index] = $donneeFrais;
				$index++;
            }
            return $liste;
        }
		
        public function obtenirListePayesParSection($idAnneeScolaire, $idSection) { 
            $liste = array();
            $this->obtenirListePayesParSectionRequete->execute(array($idAnneeScolaire, $idSection));
			$index = 0;
            while ($result = $this->obtenirListePayesParSectionRequete->fetch(PDO::FETCH_ASSOC))
            {
                $donneeFrais = array();
				
                $donneeFrais['sectionName'] = $result['Section'];
                $donneeFrais['levelName'] = $result['Niveau'];
                $donneeFrais['className'] = $result['Classe'];
                $donneeFrais['matricule'] = $result['Matricule'];
                $donneeFrais['name'] = $result['Nom'];
                $donneeFrais['firstNames'] = $result['Prenoms'];
                $donneeFrais['amount'] = $result['Montant'];
                $donneeFrais['discount'] = $result['Reduction'];
                $donneeFrais['parentAmount'] = $result['PartParent'];
                $donneeFrais['ambassyAmount'] = $result['PartAmbassade'];
                $donneeFrais['debit'] = $result['Reliquat'];
                $donneeFrais['credit'] = $result['Surplus'];
				$donneeFrais['costName'] = $result['Frais'];
				
                $liste[$index] = $donneeFrais;
				$index++;
            }
            return $liste;
        }
        
        public function obtenirListePayesParNiveau($idAnneeScolaire, $idNiveau, $idSection) { 
            $liste = array();
            $this->obtenirListePayesParNiveauRequete->execute(array($idAnneeScolaire, $idNiveau, $idSection, $idNiveau));
			$index = 0;
            while ($result = $this->obtenirListePayesParNiveauRequete->fetch(PDO::FETCH_ASSOC))
            {
                $donneeFrais = array();
				
                $donneeFrais['sectionName'] = $result['Section'];
                $donneeFrais['levelName'] = $result['Niveau'];
                $donneeFrais['className'] = $result['Classe'];
                $donneeFrais['matricule'] = $result['Matricule'];
                $donneeFrais['name'] = $result['Nom'];
                $donneeFrais['firstNames'] = $result['Prenoms'];
                $donneeFrais['amount'] = $result['Montant'];
                $donneeFrais['discount'] = $result['Reduction'];
                $donneeFrais['parentAmount'] = $result['PartParent'];
                $donneeFrais['ambassyAmount'] = $result['PartAmbassade'];
                $donneeFrais['debit'] = $result['Reliquat'];
                $donneeFrais['credit'] = $result['Surplus'];
				$donneeFrais['costName'] = $result['Frais'];
				
                $liste[$index] = $donneeFrais;
				$index++;
            }
            return $liste;
        }
		
        public function obtenirListeSurplusParSection($idAnneeScolaire, $idSection) { 
            $liste = array();
            $this->obtenirListeSurplusParSectionRequete->execute(array($idAnneeScolaire, $idSection));
			$index = 0;
            while ($result = $this->obtenirListeSurplusParSectionRequete->fetch(PDO::FETCH_ASSOC))
            {
                $donneeFrais = array();
				
                $donneeFrais['sectionName'] = $result['Section'];
                $donneeFrais['levelName'] = $result['Niveau'];
                $donneeFrais['className'] = $result['Classe'];
                $donneeFrais['matricule'] = $result['Matricule'];
                $donneeFrais['name'] = $result['Nom'];
                $donneeFrais['firstNames'] = $result['Prenoms'];
                $donneeFrais['amount'] = $result['Montant'];
                $donneeFrais['discount'] = $result['Reduction'];
                $donneeFrais['parentAmount'] = $result['PartParent'];
                $donneeFrais['ambassyAmount'] = $result['PartAmbassade'];
                $donneeFrais['debit'] = $result['Reliquat'];
                $donneeFrais['credit'] = $result['Surplus'];
				$donneeFrais['costName'] = $result['Frais'];
				
                $liste[$index] = $donneeFrais;
				$index++;
            }
            return $liste;
        }
        
        public function obtenirListeSurplusParNiveau($idAnneeScolaire, $idNiveau, $idSection) { 
            $liste = array();
            $this->obtenirListeSurplusParNiveauRequete->execute(array($idAnneeScolaire, $idNiveau, $idSection, $idNiveau));
			$index = 0;
            while ($result = $this->obtenirListeSurplusParNiveauRequete->fetch(PDO::FETCH_ASSOC))
            {
                $donneeFrais = array();
				
                $donneeFrais['sectionName'] = $result['Section'];
                $donneeFrais['levelName'] = $result['Niveau'];
                $donneeFrais['className'] = $result['Classe'];
                $donneeFrais['matricule'] = $result['Matricule'];
                $donneeFrais['name'] = $result['Nom'];
                $donneeFrais['firstNames'] = $result['Prenoms'];
                $donneeFrais['amount'] = $result['Montant'];
                $donneeFrais['discount'] = $result['Reduction'];
                $donneeFrais['parentAmount'] = $result['PartParent'];
                $donneeFrais['ambassyAmount'] = $result['PartAmbassade'];
                $donneeFrais['debit'] = $result['Reliquat'];
                $donneeFrais['credit'] = $result['Surplus'];
				$donneeFrais['costName'] = $result['Frais'];
				
                $liste[$index] = $donneeFrais;
				$index++;
            }
            return $liste;
		}

        public function obtenirMontantTotalRecu($idFacture) {
            $liste = array();
            $this->obtenirMontantTotalRecuRequete->execute(array($idFacture));
			$total = 0;
            while ($result = $this->obtenirMontantTotalRecuRequete->fetch(PDO::FETCH_ASSOC))
            {
				$total+=$result['Montant'];
			}
			return $total;
        }

		public function obtenirDernierPaiementRecu($idFacture) {
            $this->obtenirDernierPaiementRecuRequete->execute(array($idFacture));
            $result = $this->obtenirDernierPaiementRecuRequete->fetch(PDO::FETCH_ASSOC);
            if ($result)
            {	
				return $result['Montant'];
			}
			return 0;
        }

        public function obtenirDateDePaiementRecu($idFacture) {
            $this->obtenirDateDePaiementRecuRequete->execute(array($idFacture));
            $result = $this->obtenirDateDePaiementRecuRequete->fetch(PDO::FETCH_ASSOC);
            if ($result)
            {	
				return $result['DateTrx'];
			}
			return null;
        }

		public function obtenirNombreImpayesParSection($idAnneeScolaire, $idSection) {
			$this->obtenirNombreImpayesParSectionRequete->execute(array($idAnneeScolaire, $idSection));
			$result = $this->obtenirNombreImpayesParSectionRequete->fetch(PDO::FETCH_ASSOC);
			return $result['Nombre'];
		}

		public function obtenirNombreImpayesParNiveau($idAnneeScolaire, $idNiveau, $idSection) {
			$this->obtenirNombreImpayesParNiveauRequete->execute(array($idAnneeScolaire, $idNiveau, $idSection, $idNiveau));
			$result = $this->obtenirNombreImpayesParNiveauRequete->fetch(PDO::FETCH_ASSOC);
			return $result['Nombre'];
		}
		
		public function obtenirNombrePayesParSection($idAnneeScolaire, $idSection) {
			$this->obtenirNombrePayesParSectionRequete->execute(array($idAnneeScolaire, $idSection));
			$result = $this->obtenirNombrePayesParSectionRequete->fetch(PDO::FETCH_ASSOC);
			return $result['Nombre'];
		}

		public function obtenirNombrePayesParNiveau($idAnneeScolaire, $idNiveau, $idSection) {
			$this->obtenirNombrePayesParNiveauRequete->execute(array($idAnneeScolaire, $idNiveau, $idSection, $idNiveau));
			$result = $this->obtenirNombrePayesParNiveauRequete->fetch(PDO::FETCH_ASSOC);
			return $result['Nombre'];
		}
		
		public function obtenirNombreSurplusParSection($idAnneeScolaire, $idSection) {
			$this->obtenirNombreSurplusParSectionRequete->execute(array($idAnneeScolaire, $idSection));
			$result = $this->obtenirNombreSurplusParSectionRequete->fetch(PDO::FETCH_ASSOC);
			return $result['Nombre'];
		}

		public function obtenirNombreSurplusParNiveau($idAnneeScolaire, $idNiveau, $idSection) {
			$this->obtenirNombreSurplusParNiveauRequete->execute(array($idAnneeScolaire, $idNiveau, $idSection, $idNiveau));
			$result = $this->obtenirNombreSurplusParNiveauRequete->fetch(PDO::FETCH_ASSOC);
			return $result['Nombre'];
		}
		
		public function construireEtatFinancierRequete($critere) {
			
			if (isset($critere->liste)) {
				$requeteSQL = "SELECT * ";
			} else {
				$requeteSQL = "SELECT COUNT(*) AS Nombre ";
			}
			
			if($critere->impayes){
				$requeteSQL = $requeteSQL .	" FROM (SELECT S.Id AS IdSection, N.Id AS IdNiveau, F.Id As IdFrais, F.Frequence As Frequence, S.Nom AS Section, N.Nom AS Niveau, E.Matricule, E.Nom, E.Prenoms, E.ClasseActuelle, C.Nom AS Classe, F.Nom AS Frais, Fa.Montant, Fa.Reduction, Fa.PartParent, Fa.PartAmbassade, Fa.Reliquat, Fa.Surplus " . 
				" FROM Eleve E LEFT JOIN Facture Fa ON Fa.IdEleve = E.Id LEFT JOIN Frais F ON Fa.IdFrais = F.Id LEFT JOIN Niveau N ON E.IdNiveau = N.Id LEFT JOIN Section S ON N.IdSection = S.Id LEFT JOIN Classe C ON E.ClasseActuelle = C.Id LEFT JOIN AnneeScolaire ANS ON F.IdAnneeScolaire = ANS.Id " . 
				" WHERE Fa.Reliquat > 0 AND ANS.Id = '" . $critere->idAnneeScolaire . "' AND (Fa.Statut = 'actif' OR Fa.Statut = 'modifiee') " . 
				" ) T WHERE 1=1 ";
			}
			else if($critere->payes){
				$requeteSQL = $requeteSQL .	" FROM (SELECT S.Id AS IdSection, N.Id AS IdNiveau, F.Id As IdFrais, F.Frequence As Frequence, S.Nom AS Section, N.Nom AS Niveau, E.Matricule, E.Nom, E.Prenoms, E.ClasseActuelle, C.Nom AS Classe, F.Nom AS Frais, Fa.Montant, Fa.Reduction, Fa.PartParent, Fa.PartAmbassade, Fa.Reliquat, Fa.Surplus " . 
				" FROM Eleve E LEFT JOIN Facture Fa ON Fa.IdEleve = E.Id LEFT JOIN Frais F ON Fa.IdFrais = F.Id LEFT JOIN Niveau N ON E.IdNiveau = N.Id LEFT JOIN Section S ON N.IdSection = S.Id LEFT JOIN Classe C ON E.ClasseActuelle = C.Id LEFT JOIN AnneeScolaire ANS ON F.IdAnneeScolaire = ANS.Id " . 
				" WHERE Fa.Reliquat = 0 AND Fa.Surplus = 0 AND ANS.Id = '" . $critere->idAnneeScolaire . "' AND (Fa.Statut = 'actif' OR Fa.Statut = 'modifiee') " . 
				" UNION SELECT S.Id AS IdSection, N.Id AS IdNiveau, F.Id As IdFrais, F.Frequence As Frequence, S.Nom AS Section, N.Nom AS Niveau, E.Matricule, E.Nom, E.Prenoms, E.ClasseActuelle, C.Nom AS Classe, F.Nom AS Frais, Fa.Montant, Fa.Reduction, Fa.PartParent, Fa.PartAmbassade, Fa.Reliquat, Fa.Surplus " . 
				" FROM Eleve E LEFT JOIN Facture Fa ON Fa.IdEleve = E.Id LEFT JOIN Frais F ON Fa.IdFrais = F.Id LEFT JOIN Niveau N ON E.IdNiveau = N.Id LEFT JOIN Section S ON N.IdSection = S.Id LEFT JOIN Classe C ON E.ClasseActuelle = C.Id LEFT JOIN AnneeScolaire ANS ON F.IdAnneeScolaire = ANS.Id " . 
				" WHERE Fa.Surplus > 0 AND ANS.Id = '" . $critere->idAnneeScolaire . "' AND (Fa.Statut = 'actif' OR Fa.Statut = 'modifiee') " . 
				" ) T WHERE 1=1 ";
			}
			else{
				$requeteSQL = $requeteSQL .	" FROM (SELECT S.Id AS IdSection, N.Id AS IdNiveau, F.Id As IdFrais, F.Frequence As Frequence, S.Nom AS Section, N.Nom AS Niveau, E.Matricule, E.Nom, E.Prenoms, E.ClasseActuelle, C.Nom AS Classe, F.Nom AS Frais, Fa.Montant, Fa.Reduction, Fa.PartParent, Fa.PartAmbassade, Fa.Reliquat, Fa.Surplus " . 
				" FROM Eleve E LEFT JOIN Facture Fa ON Fa.IdEleve = E.Id LEFT JOIN Frais F ON Fa.IdFrais = F.Id LEFT JOIN Niveau N ON E.IdNiveau = N.Id LEFT JOIN Section S ON N.IdSection = S.Id LEFT JOIN Classe C ON E.ClasseActuelle = C.Id LEFT JOIN AnneeScolaire ANS ON F.IdAnneeScolaire = ANS.Id " . 
				" WHERE Fa.Reliquat > 0 AND ANS.Id = '" . $critere->idAnneeScolaire . "' AND (Fa.Statut = 'actif' OR Fa.Statut = 'modifiee') " . 
				" UNION SELECT S.Id AS IdSection, N.Id AS IdNiveau, F.Id As IdFrais, F.Frequence As Frequence, S.Nom AS Section, N.Nom AS Niveau, E.Matricule, E.Nom, E.Prenoms, E.ClasseActuelle, C.Nom AS Classe, F.Nom AS Frais, Fa.Montant, Fa.Reduction, Fa.PartParent, Fa.PartAmbassade, Fa.Reliquat, Fa.Surplus " . 
				" FROM Eleve E LEFT JOIN Facture Fa ON Fa.IdEleve = E.Id LEFT JOIN Frais F ON Fa.IdFrais = F.Id LEFT JOIN Niveau N ON E.IdNiveau = N.Id LEFT JOIN Section S ON N.IdSection = S.Id LEFT JOIN Classe C ON E.ClasseActuelle = C.Id LEFT JOIN AnneeScolaire ANS ON F.IdAnneeScolaire = ANS.Id " . 
				" WHERE Fa.Reliquat = 0 AND Fa.Surplus = 0 AND ANS.Id = '" . $critere->idAnneeScolaire . "' AND (Fa.Statut = 'actif' OR Fa.Statut = 'modifiee') " . 
				" UNION SELECT S.Id AS IdSection, N.Id AS IdNiveau, F.Id As IdFrais, F.Frequence As Frequence, S.Nom AS Section, N.Nom AS Niveau, E.Matricule, E.Nom, E.Prenoms, E.ClasseActuelle, C.Nom AS Classe, F.Nom AS Frais, Fa.Montant, Fa.Reduction, Fa.PartParent, Fa.PartAmbassade, Fa.Reliquat, Fa.Surplus " . 
				" FROM Eleve E LEFT JOIN Facture Fa ON Fa.IdEleve = E.Id LEFT JOIN Frais F ON Fa.IdFrais = F.Id LEFT JOIN Niveau N ON E.IdNiveau = N.Id LEFT JOIN Section S ON N.IdSection = S.Id LEFT JOIN Classe C ON E.ClasseActuelle = C.Id LEFT JOIN AnneeScolaire ANS ON F.IdAnneeScolaire = ANS.Id " . 
				" WHERE Fa.Surplus > 0 AND ANS.Id = '" . $critere->idAnneeScolaire . "' AND (Fa.Statut = 'actif' OR Fa.Statut = 'modifiee') " . 
				" ) T WHERE 1=1 ";
			}

			if (isset($critere->matricule)) {
				$critere->matricule = '%' . $critere->matricule . '%';
				$requeteSQL = $requeteSQL . " AND T.Matricule LIKE :matricule ";
			}
			if (isset($critere->nom)) {
				$critere->nom = '%' . $critere->nom . '%';
				$requeteSQL = $requeteSQL . " AND T.Nom LIKE :nom ";
			}
			if (isset($critere->prenoms)) {
				$critere->prenoms = '%' . $critere->prenoms . '%';
				$requeteSQL = $requeteSQL . " AND T.Prenoms LIKE :prenoms ";
			}
			if (isset($critere->idSection)) {
				$requeteSQL = $requeteSQL . " AND T.IdSection = :idSection ";
			}
			if (isset($critere->idNiveau)) {
				$requeteSQL = $requeteSQL . " AND T.IdNiveau = :idNiveau ";
			}
			if (isset($critere->idFrais)) {
				$requeteSQL = $requeteSQL . " AND T.IdFrais = :idFrais ";
			}
			if (isset($critere->idClasse)) {
				$requeteSQL = $requeteSQL . " AND T.ClasseActuelle = :idClasse ";
			}
			if (isset($critere->frequence)) {
				$requeteSQL = $requeteSQL . " AND T.Frequence = :frequence ";
			}
			if (isset($critere->liste)) {
				$requeteSQL = $requeteSQL . " ORDER BY T.Section, T.Niveau, T.Nom, T.Prenoms, T.Frais ";
			}
			if (isset($critere->ligneParPage)) {
				$requeteSQL = $requeteSQL . " OFFSET :poffset ROWS FETCH NEXT :perpage ROWS ONLY";
			}

			$requete = $this->objetConnexion->prepare($requeteSQL);

			if (isset($critere->matricule)) {
				$requete->bindValue(':matricule', $critere->matricule, PDO::PARAM_STR);
			}
			if (isset($critere->nom)) {
				$requete->bindValue(':nom', $critere->nom, PDO::PARAM_STR);
			}
			if (isset($critere->prenoms)) {
				$requete->bindValue(':prenoms', $critere->prenoms, PDO::PARAM_STR);
			}
			if (isset($critere->idSection)) {
				$requete->bindValue(':idSection', $critere->idSection, PDO::PARAM_STR);
			}
			if (isset($critere->idNiveau)) {
				$requete->bindValue(':idNiveau', $critere->idNiveau, PDO::PARAM_STR);
			}
			if (isset($critere->idFrais)) {
				$requete->bindValue(':idFrais', $critere->idFrais, PDO::PARAM_STR);
			}
			if (isset($critere->idClasse)) {
				$requete->bindValue(':idClasse', $critere->idClasse, PDO::PARAM_STR);
			}
			if (isset($critere->frequence)) {
				$requete->bindValue(':frequence', $critere->frequence, PDO::PARAM_STR);
			}
			if (isset($critere->ligneParPage)) {
				$requete->bindValue(':poffset', ($critere->numPage - 1) * $critere->ligneParPage, PDO::PARAM_INT);
				$requete->bindValue(':perpage', $critere->ligneParPage, PDO::PARAM_INT);
			}
			return $requete;
		}

		public function obtenirNombreEtatFinancier($critere) {
			$requete = $this->construireEtatFinancierRequete($critere);
			$requete->execute();
			$result = $requete->fetch(PDO::FETCH_ASSOC);
			$requete = null;
			return $result['Nombre'];
		}
		
		public function obtenirEtatFinancier($critere) { 
			$etatFinancier = array();
			$critere->liste = true;
			$requete = $this->construireEtatFinancierRequete($critere);
			$requete->execute();
			$index = 0;
			while ($result = $requete->fetch(PDO::FETCH_ASSOC))
			{
                $donneeFrais = array();
				
                $donneeFrais['sectionName'] = $result['Section'];
                $donneeFrais['levelName'] = $result['Niveau'];
                $donneeFrais['className'] = $result['Classe'];
                $donneeFrais['matricule'] = $result['Matricule'];
                $donneeFrais['name'] = $result['Nom'];
                $donneeFrais['firstNames'] = $result['Prenoms'];
                $donneeFrais['amount'] = $result['Montant'];
                $donneeFrais['discount'] = $result['Reduction'];
                $donneeFrais['parentAmount'] = $result['PartParent'];
                $donneeFrais['ambassyAmount'] = $result['PartAmbassade'];
                $donneeFrais['debit'] = $result['Reliquat'];
                $donneeFrais['credit'] = $result['Surplus'];
				$donneeFrais['costName'] = $result['Frais'];
				
                $etatFinancier[$index] = $donneeFrais;
				$index++;
			}
			$requete = null;
			return $etatFinancier;
		}
		
		public function construireListeFraisRequete($critere) {
			
			if (isset($critere->liste)) {
				$requeteSQL = "SELECT Id, Type, Nom, Montant, Frequence, IdSection, IdNiveau, IdAnneeScolaire, Statut, DateCreation";
			} else {
				$requeteSQL = "SELECT COUNT(*) AS Nombre";
			}
			
			$requeteSQL = $requeteSQL .	" FROM Frais WHERE 1=1";

			if (isset($critere->id)) {
				$requeteSQL = $requeteSQL . " AND Id = :id ";
			}
			if (isset($critere->type)) {
				$requeteSQL = $requeteSQL . " AND Type = :type ";
			}
			if (isset($critere->frequence)) {
				$requeteSQL = $requeteSQL . " AND Frequence = :frequence ";
			}
			if (isset($critere->idNiveau) && isset($critere->idSection)) {
				$requeteSQL = $requeteSQL . " AND (IdNiveau = :idNiveau OR (IdNiveau IS NULL AND IdSection = :idSection)) ";
			}
			else if (isset($critere->idSection)) {
				$requeteSQL = $requeteSQL . " AND IdSection = :idSection ";
			}
			if (isset($critere->idAnneeScolaire)) {
				$requeteSQL = $requeteSQL . " AND IdAnneeScolaire = :idAnneeScolaire ";
			}
			if (isset($critere->statut)) {
				$requeteSQL = $requeteSQL . " AND Statut = :statut ";
			}
			if (isset($critere->liste)) {
				$requeteSQL = $requeteSQL . " ORDER BY Nom ";
			}
			if (isset($critere->ligneParPage)) {
				$requeteSQL = $requeteSQL . " OFFSET :poffset ROWS FETCH NEXT :perpage ROWS ONLY";
			}
			
			$requete = $this->objetConnexion->prepare($requeteSQL);

			if (isset($critere->id)) {
				$requete->bindValue(':id', $critere->id, PDO::PARAM_STR);
			}
			if (isset($critere->type)) {
				$requete->bindValue(':type', $critere->type, PDO::PARAM_STR);
			}
			if (isset($critere->frequence)) {
				$requete->bindValue(':frequence', $critere->frequence, PDO::PARAM_STR);
			}
			if (isset($critere->idNiveau) && isset($critere->idSection)) {
				$requete->bindValue(':idNiveau', $critere->idNiveau, PDO::PARAM_STR);
				$requete->bindValue(':idSection', $critere->idSection, PDO::PARAM_STR);
			}
			else if (isset($critere->idSection)) {
				$requete->bindValue(':idSection', $critere->idSection, PDO::PARAM_STR);
			}
			if (isset($critere->idAnneeScolaire)) {
				$requete->bindValue(':idAnneeScolaire', $critere->idAnneeScolaire, PDO::PARAM_STR);
			}
			if (isset($critere->statut)) {
				$requete->bindValue(':statut', $critere->statut, PDO::PARAM_STR);
			}
			if (isset($critere->ligneParPage)) {
				$requete->bindValue(':poffset', ($critere->numPage - 1) * $critere->ligneParPage, PDO::PARAM_INT);
				$requete->bindValue(':perpage', $critere->ligneParPage, PDO::PARAM_INT);
			}
			return $requete;
		}

		public function obtenirNombreFraisFiltre($critere) {
			$requete = $this->construireListeFraisRequete($critere);
			$requete->execute();
			$result = $requete->fetch(PDO::FETCH_ASSOC);
			$requete = null;
			return $result['Nombre'];
		}
		
		public function obtenirListeFraisFiltre($critere) { 
			$fraisListe = array();
			$critere->liste = true;
			$requete = $this->construireListeFraisRequete($critere);
			$requete->execute();
			while ($result = $requete->fetch(PDO::FETCH_ASSOC))
			{
				$fraisListe[$result['Id']] = $this->convertirEnFrais($result);
			}
			$requete = null;
			return $fraisListe;
		}
		
		private function convertirEnFrais($result) {
			return $result == null ? null : Frais::create()
                                    ->modifierId($result['Id'])
                                    ->modifierType($result['Type'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierMontant($result['Montant'])
                                    ->modifierFrequence($result['Frequence'])
                                    ->modifierIdSection($result['IdSection'])
                                    ->modifierIdNiveau($result['IdNiveau'])
                                    ->modifierIdAnneeScolaire($result['IdAnneeScolaire'])
                                    ->modifierStatut($result['Statut']);
		}
        
        public function initialiserAnneeScolaire($idAnneeScolaire) {
			$succes = true;
			
			$requeteSQL = "INSERT Frais (Type, Nom, Montant, Frequence, IdSection, IdAnneeScolaire, Statut, DateCreation) SELECT Type, Nom, Montant, Frequence, IdSection, '" . $idAnneeScolaire . "' AS IdAnneeScolaire, Statut, getdate() AS DateCreation FROM Frais WHERE IdAnneeScolaire IN (SELECT Id FROM AnneeScolaire WHERE Statut = 'enCours') AND IdNiveau IS NULL;INSERT Frais (Type, Nom, Montant, Frequence, IdSection, IdNiveau, IdAnneeScolaire, Statut, DateCreation) SELECT Type, Nom, Montant, Frequence, IdSection, IdNiveau, '" . $idAnneeScolaire . "' AS IdAnneeScolaire, Statut, getdate() AS DateCreation FROM Frais WHERE IdAnneeScolaire IN (SELECT Id FROM AnneeScolaire WHERE Statut = 'enCours') AND IdNiveau IS NOT NULL";
			$requete = $this->objetConnexion->prepare($requeteSQL);
			$requete->execute();

            return $succes;
        }
        
        public function abonnerEleveNouvelleAnnee($idEleve, $reductionBoursiere, $idNiveau, $idSection, $idAnneeScolaire, $statutEleve, $nomSection, $nomNiveau) {
			$succes = true;
			$fraisListe = array();
            $this->obtenirListeFraisNouvelleAnneeRequete->execute(array(
				$idAnneeScolaire,
				$idNiveau,
				$idSection
			));
            while ($result = $this->obtenirListeFraisNouvelleAnneeRequete->fetch(PDO::FETCH_ASSOC))
            {
				if($result['Type'] == 'scolarite')
				{
					$partAmbassade = floor($montantTotal * $reductionBoursiere / 100);
				}
				else
				{
					$partAmbassade = 0;
					$reductionBoursiere = 0;
				}

				$idFrais = $result['Id'];
				$montantTotal = $result['Montant'];
				$partParent = $montantTotal - $partAmbassade;

				$InclureFrais = false;
				
				if($result['Type'] == 'assurance' || $result['Type'] == 'cotisation' || $result['Type'] == 'scolarite' || $result['Type'] == 'cantine')
				{
					$InclureFrais = true;
				}
				else if($result['Type'] == 'inscription' && ($statutEleve == 'enregistre' || $statutEleve == 'aInscrire'))
				{
					$InclureFrais = true;
				}
				else if($result['Type'] == 'reinscription' && $statutEleve == 'aReinscrire')
				{
					$InclureFrais = true;
				}
				else if($result['Type'] == 'manuel')
				{
					if($nomSection == "Élémentaire" || $nomSection == "Collège" || $nomSection == "Lycée")
					{
						$InclureFrais = true;
					}
				}
				else if($result['Type'] == 'fourniture')
				{
					if($nomSection == "Élémentaire" || ($nomSection == "Maternelle" && $nomNiveau != "TPS"))
					{
						$InclureFrais = true;
					}
				}

				if($InclureFrais)
				{
					$this->ajouterAbonnementRequete->execute(array(
						$idFrais, 
						$idEleve, 
						$reductionBoursiere,
						$partParent,
						$partAmbassade,
						$montantTotal,
						$partParent,
						'actif'
					));
				}
			}
            return $succes;
		}
			
        public function obtenirFacturesNonComptabilisees($idAnneeScolaire) { 
			$liste = array();
			$index = 0;
            $this->obtenirFacturesNonComptabiliseesRequete->execute(array($idAnneeScolaire));
            while ($result = $this->obtenirFacturesNonComptabiliseesRequete->fetch(PDO::FETCH_ASSOC))
            {
                $eleve = array();
                $eleve['Id'] = $result['Id'];
                $eleve['IdNiveau'] = $result['IdNiveau'];
                $eleve['ReductionBoursiere'] = $result['ReductionBoursiere'];
                $liste[$index] = $eleve;
				$index++;
			}
            return $liste;
		}

        public function corrigerListeEncaissementsNonComptbilises() {
			$succes = true;
			
            $this->obtenirEncaissementsNonComptbilisesRequete->execute();
            while ($result = $this->obtenirEncaissementsNonComptbilisesRequete->fetch(PDO::FETCH_ASSOC))
            {
				$idFacture = $result['IdFacture'];
				$montant = $result['Montant'];
				
				$this->obtenirFactureParIdRequete->execute(array($idFacture));
				$facture = $this->obtenirFactureParIdRequete->fetch(PDO::FETCH_ASSOC);
				if ($facture)
				{
					if($facture['Reliquat'] == $facture['PartParent'] && 0 == $facture['Surplus'])
					{
						$reliquat = $facture['PartParent'] - $montant;
						$surplus = 0;

						if($reliquat < 0)
						{
							$surplus = -1 * $reliquat;
							$reliquat = 0;
						}
						$this->modifierFactureRequete->execute(array(
							$reliquat,
							$surplus,
							$idFacture
						));
					}
				}
			}

            return $succes;
        }

        public function corrigerListeEncaissementsNonRepartis() {
			$succes = true;
			
            $this->obtenirEncaissementsNonRepartisRequete->execute();
            while ($result = $this->obtenirEncaissementsNonRepartisRequete->fetch(PDO::FETCH_ASSOC))
            {
				$idFacture = $result['IdFacture'];
				$montant = $result['Montant'];
				
				$this->obtenirFactureParIdRequete->execute(array($idFacture));
				$facture = $this->obtenirFactureParIdRequete->fetch(PDO::FETCH_ASSOC);
				if ($facture)
				{
					if($facture['Reliquat'] == $facture['PartParent'] && 0 != $facture['Surplus'])
					{
						$reliquat = $facture['Reliquat'];
						$surplus = $facture['Surplus'];

						while($reliquat > 0 && $surplus > 0)
						{
							$reliquat--;
							$surplus--;
						}

						$this->modifierFactureRequete->execute(array(
							$reliquat,
							$surplus,
							$idFacture
						));
					}
				}
			}

            return $succes;
        }

        public function verifierListeEntiereEncaissementsNonComptbilises() {
			$succes = true;
			$nbrChecked = 0;
			$nbrTofix = 0;
			
            $this->obtenirTousEncaissementsNonComptbilisesRequete->execute();
            while ($result = $this->obtenirTousEncaissementsNonComptbilisesRequete->fetch(PDO::FETCH_ASSOC))
            {
				$idFacture = $result['IdFacture'];
				$montant = $result['Montant'];
				
				$this->obtenirFactureParIdRequete->execute(array($idFacture));
				$facture = $this->obtenirFactureParIdRequete->fetch(PDO::FETCH_ASSOC);
				if ($facture)
				{
					$nbrChecked++;
					if($facture['PartParent'] != $montant + $facture['Reliquat'])
					{
						if($montant == $facture['Reliquat'])
						{
							$this->modifierFactureRequete->execute(array(
								0,
								$facture['Surplus'],
								$idFacture
							));
						}
						else
						{
							Logger::logError('En:'.$result['Id'].';Fa:'.$facture['Id'].';PartParent:'.$facture['PartParent'].';Montant:'.$montant.';Reliquat:'.$facture['Reliquat']);
							$nbrTofix++;
						}
					}
				}
			}
			
			Logger::logInfo('verifierListeEntiereEncaissementsNonComptbilises:'.$nbrChecked.' checked;'.$nbrTofix.' to fix');

            return $succes;
        }
    }
?>
