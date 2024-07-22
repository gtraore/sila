<?php
	class UtilisateurConnexion {
		
		private $objetConnexion;
		private $insererUtilisateurRequete;
		private $obtenirUtilisateurParIdRequete;
		private $obtenirUtilisateurParCodePaiementRequete;
		private $obtenirUtilisateurParEmailRequete;
		private $obtenirUtilisateurListeRequete;
		private $obtenirListeEtudiantParStatutRequete;
		private $obtenirListeEtudiantsNonCompleteRequete;
		private $obtenirNombreEtudiantParStatutRequete;
		private $obtenirNombreEtudiantAvecChoixFiltreRequete;
		private $obtenirListeEtudiantAvecChoixFiltreRequete;
		private $obtenirNombreEtudiantSansChoixFiltreRequete;
		private $obtenirListeEtudiantSansChoixFiltreRequete;
		private $existeEmailRequete;
		private $existeAutreEmailRequete;
		private $modifierUtilisateurRequete;
		private $modifierUtilisateurAvecMDPRequete;
		private $supprimerUtilisateurRequete;
		private $terminerSessionEnCoursRequete;
		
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
		private $insererChoixProgrammeRequete;
		private $obtenirListeChoixProgrammesRequete;
		private $obtenirListeTousChoixProgrammesRequete;
		private $enregistrerChoixProgrammesRequete;
		
		private $ajouterActiviteRequete;
		private $obtenirActiviteRequete;
		private $obtenirNombreActivitesRequete;
		private $obtenirFiltreActivitesRequete;
		private $obtenirFiltreIdentifiantsRequete;
		
		private $obtenirUtilisateurChoixACorrigerRequete;
		private $obtenirUtilisateurChoixARefaireRequete;
		
		public function __construct() {
			$this->objetConnexion = Connexion::RetounerConnexion();
			$this->insererUtilisateurRequete = $this->objetConnexion->prepare("INSERT Utilisateur (Nom, Prenom, Type, Email, MotDePasse, Statut, DateCreation) OUTPUT inserted.Id VALUES (?, ?, ?, ?, ?, ?, getdate())");
			$this->obtenirUtilisateurParIdRequete = $this->objetConnexion->prepare("SELECT * FROM Utilisateur WHERE Id = ?");
            $this->obtenirUtilisateurParCodePaiementRequete = $this->objetConnexion->prepare("SELECT * FROM Utilisateur WHERE Id = (SELECT TOP 1 IdUtilisateur FROM UtilisateurExtension WHERE Attribut = 'codePaiement' AND ValeurTextuelle = ?)");
			$this->obtenirUtilisateurParEmailRequete = $this->objetConnexion->prepare("SELECT * FROM Utilisateur WHERE Email = ?");
            $this->obtenirUtilisateurListeRequete = $this->objetConnexion->prepare("SELECT * FROM Utilisateur");
			$this->obtenirListeEtudiantParStatutRequete = $this->objetConnexion->prepare("SELECT * FROM Utilisateur WHERE Type = 'etudiant' AND Statut = ?");
			$this->obtenirNombreEtudiantParStatutRequete = $this->objetConnexion->prepare("SELECT COUNT(*) AS Nombre FROM Utilisateur WHERE Type = 'etudiant' AND Statut = ?");
			
			$this->obtenirNombreEtudiantAvecChoixFiltreRequete = $this->objetConnexion->prepare("SELECT COUNT(*) AS Nombre FROM Utilisateur U JOIN Etudiant E ON U.Id = E.IdUtilisateur JOIN Lycee L ON E.IdLycee = L.Id JOIN OptionBAC O ON O.Id = E.IdOptionBAC WHERE U.Id IN (SELECT DISTINCT IdUtilisateur FROM UtilisateurExtension WHERE Attribut = 'choixProgramme') U.Type = 'etudiant' AND E.NumeroPV LIKE ? AND U.Nom LIKE ? AND U.Prenom LIKE ? AND U.Statut = 'inscriptionValidee' AND E.SessionBAC LIKE ? AND O.Code LIKE ? AND L.Nom LIKE ? AND L.Prefecture LIKE ? AND E.Sexe LIKE ? AND E.CentreExamen LIKE ?");
			$this->obtenirListeEtudiantAvecChoixFiltreRequete = $this->objetConnexion->prepare("SELECT U.Id, U.Nom, U.Prenom, U.Type, U.Email, U.MotDePasse, U.Statut FROM Utilisateur U JOIN Etudiant E ON U.Id = E.IdUtilisateur JOIN Lycee L ON E.IdLycee = L.Id JOIN OptionBAC O ON O.Id = E.IdOptionBAC WHERE U.Id IN (SELECT DISTINCT IdUtilisateur FROM UtilisateurExtension WHERE Attribut = 'choixProgramme') AND U.Type = 'etudiant' AND E.NumeroPV LIKE :numeroPV AND U.Nom LIKE :nom AND U.Prenom LIKE :prenom AND U.Statut = 'inscriptionValidee' AND E.SessionBAC LIKE :session AND E.Sexe LIKE :sexe AND O.Code LIKE :codeOption AND L.Nom LIKE :nomLycee AND L.Prefecture LIKE :prefecture AND E.CentreExamen LIKE :centreExamen ORDER BY U.Id OFFSET :poffset ROWS FETCH NEXT :perpage ROWS ONLY");
			$this->obtenirNombreEtudiantSansChoixFiltreRequete = $this->objetConnexion->prepare("SELECT COUNT(*) AS Nombre FROM Utilisateur U JOIN Etudiant E ON U.Id = E.IdUtilisateur JOIN Lycee L ON E.IdLycee = L.Id JOIN OptionBAC O ON O.Id = E.IdOptionBAC WHERE U.Id NOT IN (SELECT DISTINCT IdUtilisateur FROM UtilisateurExtension WHERE Attribut = 'choixProgramme') U.Type = 'etudiant' AND E.NumeroPV LIKE ? AND U.Nom LIKE ? AND U.Prenom LIKE ? AND U.Statut = 'inscriptionValidee' AND E.SessionBAC LIKE ? AND O.Code LIKE ? AND L.Nom LIKE ? AND L.Prefecture LIKE ? AND E.Sexe LIKE ? AND E.CentreExamen LIKE ?");
			$this->obtenirListeEtudiantSansChoixFiltreRequete = $this->objetConnexion->prepare("SELECT U.Id, U.Nom, U.Prenom, U.Type, U.Email, U.MotDePasse, U.Statut FROM Utilisateur U JOIN Etudiant E ON U.Id = E.IdUtilisateur JOIN Lycee L ON E.IdLycee = L.Id JOIN OptionBAC O ON O.Id = E.IdOptionBAC WHERE U.Id NOT IN (SELECT DISTINCT IdUtilisateur FROM UtilisateurExtension WHERE Attribut = 'choixProgramme') AND U.Type = 'etudiant' AND E.NumeroPV LIKE :numeroPV AND U.Nom LIKE :nom AND U.Prenom LIKE :prenom AND U.Statut = 'inscriptionValidee' AND E.SessionBAC LIKE :session AND E.Sexe LIKE :sexe AND O.Code LIKE :codeOption AND L.Nom LIKE :nomLycee AND L.Prefecture LIKE :prefecture AND E.CentreExamen LIKE :centreExamen ORDER BY U.Id OFFSET :poffset ROWS FETCH NEXT :perpage ROWS ONLY");
			$this->existeEmailRequete = $this->objetConnexion->prepare("SELECT * FROM Utilisateur WHERE Email = ?");
			$this->existeAutreEmailRequete = $this->objetConnexion->prepare("SELECT * FROM Utilisateur WHERE Email = ? AND Id <> ?");
			$this->modifierUtilisateurRequete = $this->objetConnexion->prepare("UPDATE Utilisateur SET Nom = ?, Prenom = ?, Type = ?, Email = ?, Statut = ? WHERE Id = ?");
			$this->modifierUtilisateurAvecMDPRequete = $this->objetConnexion->prepare("UPDATE Utilisateur SET Nom = ?, Prenom = ?, Type = ?, Email = ?, MotDePasse = ?, Statut = ? WHERE Id = ?");
			$this->supprimerUtilisateurRequete = $this->objetConnexion->prepare("DELETE Utilisateur WHERE Id = ?");
			$this->terminerSessionEnCoursRequete = $this->objetConnexion->prepare("UPDATE Utilisateur SET Statut = 'sansReponse' WHERE Statut = 'oriente'");
			
			$this->ajouterValeurNumeriqueRequete = $this->objetConnexion->prepare("INSERT UtilisateurExtension (IdUtilisateur, Attribut, TypeDonnee, ValeurNumerique, DateCreation) VALUES (?, ?, 'numerique', ?, getdate())");
			$this->ajouterValeurTextuelleRequete = $this->objetConnexion->prepare("INSERT UtilisateurExtension (IdUtilisateur, Attribut, TypeDonnee, ValeurTextuelle, DateCreation) VALUES (?, ?, 'textuelle', ?, getdate())");
			$this->ajouterValeurCalendriereRequete = $this->objetConnexion->prepare("INSERT UtilisateurExtension (IdUtilisateur, Attribut, TypeDonnee, ValeurCalendriere, DateCreation) VALUES (?, ?, 'calendriere', CONVERT(datetime, ?, 111), getdate())");
			$this->ajouterReferenceRequete = $this->objetConnexion->prepare("INSERT UtilisateurExtension (IdUtilisateur, Attribut, TypeDonnee, IdReference, DateCreation) VALUES (?, ?, 'reference', ?, getdate())");
			$this->obtenirValeurNumeriqueRequete = $this->objetConnexion->prepare("SELECT IdUtilisateur, Attribut, TypeDonnee, ValeurNumerique FROM UtilisateurExtension WHERE IdUtilisateur = ? AND Attribut = ?");
			$this->obtenirValeurTextuelleRequete = $this->objetConnexion->prepare("SELECT IdUtilisateur, Attribut, TypeDonnee, ValeurTextuelle FROM UtilisateurExtension WHERE IdUtilisateur = ? AND Attribut = ?");
			$this->obtenirValeurCalendriereRequete = $this->objetConnexion->prepare("SELECT IdUtilisateur, Attribut, TypeDonnee, CONVERT(calendriere, ValeurCalendriere, 103) AS DateFormatee FROM UtilisateurExtension WHERE IdUtilisateur = ? AND Attribut = ?");
			$this->obtenirReferenceRequete = $this->objetConnexion->prepare("SELECT IdUtilisateur, Attribut, TypeDonnee, IdReference FROM UtilisateurExtension WHERE IdUtilisateur = ? AND Attribut = ?");
			$this->modifierValeurNumeriqueRequete = $this->objetConnexion->prepare("UPDATE UtilisateurExtension SET ValeurNumerique = ? WHERE IdUtilisateur = ? AND Attribut = ?");
			$this->modifierValeurTextuelleRequete = $this->objetConnexion->prepare("UPDATE UtilisateurExtension SET ValeurTextuelle = ? WHERE IdUtilisateur = ? AND Attribut = ?");
			$this->modifierValeurCalendriereRequete = $this->objetConnexion->prepare("UPDATE UtilisateurExtension SET ValeurCalendriere = CONVERT(datetime, ?, 111) WHERE IdUtilisateur = ? AND Attribut = ?");
			$this->modifierReferenceRequete = $this->objetConnexion->prepare("UPDATE UtilisateurExtension SET IdReference = ? WHERE IdUtilisateur = ? AND Attribut = ?");
			$this->obtenirListeValeursRequete = $this->objetConnexion->prepare("SELECT * FROM UtilisateurExtension WHERE IdUtilisateur = ?");
			$this->supprimerValeurRequete = $this->objetConnexion->prepare("DELETE UtilisateurExtension WHERE IdUtilisateur = ? AND Attribut = ?");
			$this->insererChoixProgrammeRequete = $this->objetConnexion->prepare("INSERT UtilisateurExtension (IdUtilisateur, Attribut, TypeDonnee, ValeurNumerique, IdReference, DateCreation) VALUES (?, 'choixProgramme', 'reference', ?, ?, getdate())");
			$this->obtenirListeChoixProgrammesRequete = $this->objetConnexion->prepare("SELECT * FROM UtilisateurExtension WHERE IdUtilisateur = ? AND Attribut = 'choixProgramme' ORDER BY ValeurNumerique");
			$this->obtenirListeTousChoixProgrammesRequete = $this->objetConnexion->prepare("SELECT * FROM UtilisateurExtension WHERE IdUtilisateur = ? AND (Attribut = 'choixProgramme' OR Attribut = 'choixProgrammeEnregistre') ORDER BY ValeurNumerique");
			$this->enregistrerChoixProgrammesRequete = $this->objetConnexion->prepare("UPDATE UtilisateurExtension SET Attribut = 'choixProgrammeEnregistre' WHERE Attribut = 'choixProgramme' AND IdUtilisateur = ?");
			
			$this->ajouterActiviteRequete = $this->objetConnexion->prepare("INSERT UtilisateurActivite (IdUtilisateur, Activite, AdresseIP, DateActivite, Details) VALUES (?, ?, ?, getdate(), ?)");
			$this->obtenirActiviteRequete = $this->objetConnexion->prepare("SELECT UA.IdUtilisateur, U.Nom, U.Prenom, AM.Identifiant, UA.Activite, UA.AdresseIP, UA.DateActivite, UA.Details FROM UtilisateurActivite UA JOIN Utilisateur U ON UA.IdUtilisateur = U.Id JOIN Personnel AM ON UA.IdUtilisateur = AM.IdUtilisateur WHERE UA.Activite LIKE :activite AND AM.Identifiant LIKE :identifiant ORDER BY DateActivite DESC OFFSET :poffset ROWS FETCH NEXT :perpage ROWS ONLY");
			$this->obtenirNombreActivitesRequete = $this->objetConnexion->prepare("SELECT COUNT(*) AS Nombre FROM UtilisateurActivite UA JOIN Utilisateur U ON UA.IdUtilisateur = U.Id JOIN Personnel AM ON UA.IdUtilisateur = AM.IdUtilisateur WHERE UA.Activite LIKE ? AND AM.Identifiant LIKE ?");
			$this->obtenirFiltreActivitesRequete = $this->objetConnexion->prepare("SELECT DISTINCT Activite FROM UtilisateurActivite");
			$this->obtenirFiltreIdentifiantsRequete = $this->objetConnexion->prepare("SELECT Identifiant FROM Personnel WHERE IdUtilisateur IN (SELECT DISTINCT IdUtilisateur FROM UtilisateurActivite)");
			
			$this->obtenirUtilisateurChoixACorrigerRequete = $this->objetConnexion->prepare("SELECT DISTINCT IdUtilisateur FROM UtilisateurExtension where Attribut = 'choixProgramme' group by IdUtilisateur, IdReference having count(*) > 1");
			$this->obtenirListeEtudiantsNonCompleteRequete = $this->objetConnexion->prepare("SELECT * FROM Utilisateur WHERE Type = 'etudiant' AND (Statut = 'inscriptionAConfirmer' OR Statut = 'inscriptionConfirmee' OR Statut = 'inscriptionValidee')");
			$this->obtenirUtilisateurChoixARefaireRequete = $this->objetConnexion->prepare("SELECT * FROM Utilisateur WHERE Id IN (SELECT IdUtilisateur FROM [UtilisateurExtension] where Attribut = 'choixProgramme' group by  IdUtilisateur having count(Attribut) < 10)");
		}
		
		public function __destruct() {
			$this->objetConnexion = null;
		}
		
		public function ajouterUtilisateur($utilisateur) {
			
			$hashOptions = ['cost' => 12];
			
			$this->insererUtilisateurRequete->execute(array($utilisateur->obtenirNom(),$utilisateur->obtenirPrenom(),$utilisateur->obtenirType(),$utilisateur->obtenirEmail(),password_hash($utilisateur->obtenirMotDePasse(), PASSWORD_BCRYPT, $hashOptions),$utilisateur->obtenirStatut()));
			
			$result = $this->insererUtilisateurRequete->fetch(PDO::FETCH_ASSOC);
			
			$utilisateur->modifierId($result['Id']);
			
			return $utilisateur;
		}
		
		public function obtenirUtilisateurParId($idUtilisateur) { 
			
			$utilisateur = null;
			
			$this->obtenirUtilisateurParIdRequete->execute(array($idUtilisateur));
			
			$result = $this->obtenirUtilisateurParIdRequete->fetch(PDO::FETCH_ASSOC);
			
			if($result)
			{
				$utilisateur = new Utilisateur($result['Id'], $result['Nom'], $result['Prenom'], $result['Type'], $result['Email'], $result['MotDePasse'], $result['Statut']);
			}
			
			return $utilisateur;
		}
		
		public function obtenirUtilisateurParCodePaiement($codePaiement){ 
			
			$utilisateur = null;
			
			$this->obtenirUtilisateurParCodePaiementRequete->execute(array($codePaiement));
			
			$result = $this->obtenirUtilisateurParCodePaiementRequete->fetch(PDO::FETCH_ASSOC);
			
			if($result)
			{
				$utilisateur = new Utilisateur($result['Id'], $result['Nom'], $result['Prenom'], $result['Type'], $result['Email'], $result['MotDePasse'], $result['Statut']);
			}
			
			return $utilisateur;
		}
		
		public function obtenirUtilisateurParEmail($emailUtilisateur) { 
		
			$utilisateur = null;
			
			$this->obtenirUtilisateurParEmailRequete->execute(array($emailUtilisateur));
			
			$result = $this->obtenirUtilisateurParEmailRequete->fetch(PDO::FETCH_ASSOC);
			
			if($result)
			{
				$utilisateur = new Utilisateur($result['Id'], $result['Nom'], $result['Prenom'], $result['Type'], $result['Email'], $result['MotDePasse'], $result['Statut']);
			}
			
			return $utilisateur;
		}
		
		public function obtenirUtilisateurListe() { 
		
			$utilisateurListe = array();
			
			$this->obtenirUtilisateurListeRequete->execute();
			
			while($result = $this->obtenirUtilisateurListeRequete->fetch(PDO::FETCH_ASSOC))
			{
				$utilisateur = new Utilisateur($result['Id'], $result['Nom'], $result['Prenom'], $result['Type'], $result['Email'], $result['MotDePasse'], $result['Statut']);
				$utilisateurListe[$result['Id']] = $utilisateur;
			}
			
			return $utilisateurListe;
		}
		
		public function obtenirListeEtudiantParStatut($statut) { 
		
			$utilisateurListe = array();
			
			$this->obtenirListeEtudiantParStatutRequete->execute(array($statut));
			
			while($result = $this->obtenirListeEtudiantParStatutRequete->fetch(PDO::FETCH_ASSOC))
			{
				$utilisateur = new Utilisateur($result['Id'], $result['Nom'], $result['Prenom'], $result['Type'], $result['Email'], $result['MotDePasse'], $result['Statut']);
				$utilisateurListe[$result['Id']] = $utilisateur;
			}
			
			return $utilisateurListe;
		}
		
		public function obtenirListeEtudiantsNonComplete() { 
		
			$utilisateurListe = array();
			
			$this->obtenirListeEtudiantsNonCompleteRequete->execute();
			
			while($result = $this->obtenirListeEtudiantsNonCompleteRequete->fetch(PDO::FETCH_ASSOC))
			{
				$utilisateur = new Utilisateur($result['Id'], $result['Nom'], $result['Prenom'], $result['Type'], $result['Email'], $result['MotDePasse'], $result['Statut']);
				$utilisateurListe[$result['Id']] = $utilisateur;
			}
			
			return $utilisateurListe;
		}
		
		public function obtenirNombreEtudiantParStatut($statut) { 
		
			$nombreEtudiants = 0;
			
			$this->obtenirNombreEtudiantParStatutRequete->execute(array($statut));
			
			$result = $this->obtenirNombreEtudiantParStatutRequete->fetch(PDO::FETCH_ASSOC);
			
			if($result)
			{
				$nombreEtudiants = $result['Nombre'];
			}
			
			return $nombreEtudiants;
		}
		
		public function obtenirNombreEtudiantAvecChoixFiltre($numeroPV, $nom, $prenom, $session, $codeOption, $nomLycee, $prefecture, $sexe, $centreExamen) { 
		
			$nombreEtudiants = 0;
			
			if($numeroPV != '%')
				$numeroPV = '%' . $numeroPV . '%';
			
			if($nom != '%')
				$nom = '%' . $nom . '%';
			
			if($prenom != '%')
				$prenom = '%' . $prenom . '%';
			
			$this->obtenirNombreEtudiantAvecChoixFiltreRequete->execute(array($numeroPV, $nom, $prenom, $session, $codeOption, $nomLycee, $prefecture, $sexe, $centreExamen));
			
			$result = $this->obtenirNombreEtudiantAvecChoixFiltreRequete->fetch(PDO::FETCH_ASSOC);
			
			if($result)
			{
				$nombreEtudiants = $result['Nombre'];
			}
			
			return $nombreEtudiants;
		}
		
		public function obtenirListeEtudiantAvecChoixFiltre($numPage, $ligneParPage, $numeroPV, $nom, $prenom, $session, $codeOption, $nomLycee, $prefecture, $sexe, $centreExamen) { 
		  
			$utilisateurListe = array();
			
			$ligneParPage = 1 * $ligneParPage;
			
			$offset = ($numPage - 1) * $ligneParPage;
			
			if($numeroPV != '%')
				$numeroPV = '%' . $numeroPV . '%';
			
			if($nom != '%')
				$nom = '%' . $nom . '%';
			
			if($prenom != '%')
				$prenom = '%' . $prenom . '%';
			
			$this->obtenirListeEtudiantAvecChoixFiltreRequete->bindValue(':numeroPV', $numeroPV, PDO::PARAM_STR);
			$this->obtenirListeEtudiantAvecChoixFiltreRequete->bindValue(':nom', $nom, PDO::PARAM_STR);
			$this->obtenirListeEtudiantAvecChoixFiltreRequete->bindValue(':prenom', $prenom, PDO::PARAM_STR);
			$this->obtenirListeEtudiantAvecChoixFiltreRequete->bindValue(':session', $session, PDO::PARAM_STR);
			$this->obtenirListeEtudiantAvecChoixFiltreRequete->bindValue(':codeOption', $codeOption, PDO::PARAM_STR);
			$this->obtenirListeEtudiantAvecChoixFiltreRequete->bindValue(':nomLycee', $nomLycee, PDO::PARAM_STR);
			$this->obtenirListeEtudiantAvecChoixFiltreRequete->bindValue(':prefecture', $prefecture, PDO::PARAM_STR);
			$this->obtenirListeEtudiantAvecChoixFiltreRequete->bindValue(':centreExamen', $centreExamen, PDO::PARAM_STR);
			$this->obtenirListeEtudiantAvecChoixFiltreRequete->bindValue(':sexe', $sexe, PDO::PARAM_STR);
			$this->obtenirListeEtudiantAvecChoixFiltreRequete->bindValue(':poffset', $offset, PDO::PARAM_INT);
			$this->obtenirListeEtudiantAvecChoixFiltreRequete->bindValue(':perpage', $ligneParPage, PDO::PARAM_INT);

			$this->obtenirListeEtudiantAvecChoixFiltreRequete->execute();
			
			while($result = $this->obtenirListeEtudiantAvecChoixFiltreRequete->fetch(PDO::FETCH_ASSOC))
			{
				$utilisateur = new Utilisateur($result['Id'], $result['Nom'], $result['Prenom'], $result['Type'], $result['Email'], $result['MotDePasse'], $result['Statut']);
				$utilisateurListe[$result['Id']] = $utilisateur;
			}
			
			return $utilisateurListe;
		}
		
		public function obtenirNombreEtudiantSansChoixFiltre($numeroPV, $nom, $prenom, $session, $codeOption, $nomLycee, $prefecture, $sexe, $centreExamen) { 
		
			$nombreEtudiants = 0;
			
			if($numeroPV != '%')
				$numeroPV = '%' . $numeroPV . '%';
			
			if($nom != '%')
				$nom = '%' . $nom . '%';
			
			if($prenom != '%')
				$prenom = '%' . $prenom . '%';
			
			$this->obtenirNombreEtudiantSansChoixFiltreRequete->execute(array($numeroPV, $nom, $prenom, $session, $codeOption, $nomLycee, $prefecture, $sexe, $centreExamen));
			
			$result = $this->obtenirNombreEtudiantSansChoixFiltreRequete->fetch(PDO::FETCH_ASSOC);
			
			if($result)
			{
				$nombreEtudiants = $result['Nombre'];
			}
			
			return $nombreEtudiants;
		}
		
		public function obtenirListeEtudiantSansChoixFiltre($numPage, $ligneParPage, $numeroPV, $nom, $prenom, $session, $codeOption, $nomLycee, $prefecture, $sexe, $centreExamen) { 
		  
			$utilisateurListe = array();
			
			$ligneParPage = 1 * $ligneParPage;
			
			$offset = ($numPage - 1) * $ligneParPage;
			
			if($numeroPV != '%')
				$numeroPV = '%' . $numeroPV . '%';
			
			if($nom != '%')
				$nom = '%' . $nom . '%';
			
			if($prenom != '%')
				$prenom = '%' . $prenom . '%';
			
			$this->obtenirListeEtudiantSansChoixFiltreRequete->bindValue(':numeroPV', $numeroPV, PDO::PARAM_STR);
			$this->obtenirListeEtudiantSansChoixFiltreRequete->bindValue(':nom', $nom, PDO::PARAM_STR);
			$this->obtenirListeEtudiantSansChoixFiltreRequete->bindValue(':prenom', $prenom, PDO::PARAM_STR);
			$this->obtenirListeEtudiantSansChoixFiltreRequete->bindValue(':session', $session, PDO::PARAM_STR);
			$this->obtenirListeEtudiantSansChoixFiltreRequete->bindValue(':codeOption', $codeOption, PDO::PARAM_STR);
			$this->obtenirListeEtudiantSansChoixFiltreRequete->bindValue(':nomLycee', $nomLycee, PDO::PARAM_STR);
			$this->obtenirListeEtudiantSansChoixFiltreRequete->bindValue(':prefecture', $prefecture, PDO::PARAM_STR);
			$this->obtenirListeEtudiantSansChoixFiltreRequete->bindValue(':centreExamen', $centreExamen, PDO::PARAM_STR);
			$this->obtenirListeEtudiantSansChoixFiltreRequete->bindValue(':sexe', $sexe, PDO::PARAM_STR);
			$this->obtenirListeEtudiantSansChoixFiltreRequete->bindValue(':poffset', $offset, PDO::PARAM_INT);
			$this->obtenirListeEtudiantSansChoixFiltreRequete->bindValue(':perpage', $ligneParPage, PDO::PARAM_INT);

			$this->obtenirListeEtudiantSansChoixFiltreRequete->execute();
			
			while($result = $this->obtenirListeEtudiantSansChoixFiltreRequete->fetch(PDO::FETCH_ASSOC))
			{
				$utilisateur = new Utilisateur($result['Id'], $result['Nom'], $result['Prenom'], $result['Type'], $result['Email'], $result['MotDePasse'], $result['Statut']);
				$utilisateurListe[$result['Id']] = $utilisateur;
			}
			
			return $utilisateurListe;
		}
		
		public function existeEmail($emailUtilisateur) {
			
			$utilisateurExist = false;
			
			$this->existeEmailRequete->execute(array($emailUtilisateur));
			
			$nRows = $this->existeEmailRequete->fetchColumn();

			if($nRows)
			{
				$utilisateurExist = true;
			}
		
			return $utilisateurExist;
		}
		
		public function existeAutreEmail($emailUtilisateur, $idUtilisateur) {
			
			$utilisateurExist = false;
			
			$this->existeAutreEmailRequete->execute(array($emailUtilisateur, $idUtilisateur));
			
			$nRows = $this->existeAutreEmailRequete->fetchColumn();

			if($nRows)
			{
				$utilisateurExist = true;
			}
		
			return $utilisateurExist;
		}
		
		public function modifierUtilisateur($utilisateur) { 
			
			$this->modifierUtilisateurRequete->execute(array($utilisateur->obtenirNom(),$utilisateur->obtenirPrenom(),$utilisateur->obtenirType(),$utilisateur->obtenirEmail(), $utilisateur->obtenirStatut(), $utilisateur->obtenirId()));
			
			return $utilisateur;
		}
		
		public function modifierUtilisateurAvecMDP($utilisateur) { 
			
			$hashOptions = ['cost' => 12];
			
			$this->modifierUtilisateurAvecMDPRequete->execute(array($utilisateur->obtenirNom(),$utilisateur->obtenirPrenom(),$utilisateur->obtenirType(),$utilisateur->obtenirEmail(),password_hash($utilisateur->obtenirMotDePasse(), PASSWORD_BCRYPT, $hashOptions), $utilisateur->obtenirStatut(), $utilisateur->obtenirId()));
			
			return $utilisateur;
		}
		
		public function supprimerUtilisateur($utilisateur) {
			
			$succes = true;
			
			$this->supprimerUtilisateurRequete->execute(array($utilisateur->obtenirId()));
					
			return $succes;
		}
		
		public function terminerSessionEnCours() {
			
			$succes = true;
			
			$this->terminerSessionEnCoursRequete->execute();
					
			return $succes;
		}
		
		public function ajouterValeur($idUtilisateur, $attribut, $typeDonnee, $valeurDonnee) {
			$succes = true;
			
			if($typeDonnee == 'numerique'){
				$this->ajouterValeurNumeriqueRequete->execute(array($idUtilisateur,$attribut,$valeurDonnee));
			}
			else if($typeDonnee == 'textuelle'){
				$this->ajouterValeurTextuelleRequete->execute(array($idUtilisateur,$attribut,$valeurDonnee));
			}
			else if($typeDonnee == 'calendriere'){
				$this->ajouterValeurCalendriereRequete->execute(array($idUtilisateur,$attribut,$valeurDonnee));
			}
			else if($typeDonnee == 'binaire'){
				$this->ajouterValeurBinaireRequete->execute(array($idCours,$attribut,$valeurDonnee));
			}
			else if($typeDonnee == 'reference'){
				$this->ajouterReferenceRequete->execute(array($idUtilisateur,$attribut,$valeurDonnee));
			}
			
			return $succes;
		}

		public function obtenirValeur($idUtilisateur, $attribut, $typeDonnee) { 
			$valeurDonnee = null;
			
			if($typeDonnee == 'numerique'){
				$this->obtenirValeurNumeriqueRequete->execute(array($idUtilisateur,$attribut));
				$result = $this->obtenirValeurNumeriqueRequete->fetch(PDO::FETCH_ASSOC);
				if($result){
					$valeurDonnee = $result['ValeurNumerique'];
				}
			}
			else if($typeDonnee == 'textuelle'){
				$this->obtenirValeurTextuelleRequete->execute(array($idUtilisateur,$attribut));
				$result = $this->obtenirValeurTextuelleRequete->fetch(PDO::FETCH_ASSOC);
				if($result){
					$valeurDonnee = $result['ValeurTextuelle'];
				}
			}
			else if($typeDonnee == 'calendriere'){
				$this->obtenirValeurCalendriereRequete->execute(array($idUtilisateur,$attribut));
				$result = $this->obtenirValeurCalendriereRequete->fetch(PDO::FETCH_ASSOC);
				if($result){
					$valeurDonnee = $result['DateFormatee'];
				}
			}
			else if($typeDonnee == 'binaire'){
				$this->obtenirValeurBinaireRequete->execute(array($idUtilisateur,$attribut));
				$result = $this->obtenirValeurBinaireRequete->fetch(PDO::FETCH_ASSOC);
				if($result){
					$valeurDonnee = $result['DateFormatee'];
				}
			}
			else if($typeDonnee == 'reference'){
				$this->obtenirReferenceRequete->execute(array($idUtilisateur,$attribut));
				$result = $this->obtenirReferenceRequete->fetch(PDO::FETCH_ASSOC);
				if($result){
					$valeurDonnee = $result['IdReference'];
				}
			}
			return $valeurDonnee;
		}

		public function modifierValeur($idUtilisateur, $attribut, $typeDonnee, $valeurDonnee) {
			$succes = true;
			
			if($typeDonnee == 'numerique'){
				$this->modifierValeurNumeriqueRequete->execute(array($valeurDonnee,$idUtilisateur,$attribut));
			}
			else if($typeDonnee == 'textuelle'){
				$this->modifierValeurTextuelleRequete->execute(array($valeurDonnee,$idUtilisateur,$attribut));
			}
			else if($typeDonnee == 'calendriere'){
				$this->modifierValeurCalendriereRequete->execute(array($valeurDonnee,$idUtilisateur,$attribut));
			}
			else if($typeDonnee == 'binaire'){
				$this->modifierValeurBinaireRequete->execute(array($valeurDonnee,$idUtilisateur,$attribut));
			}
			else if($typeDonnee == 'reference'){
				$this->modifierReferenceRequete->execute(array($valeurDonnee,$idUtilisateur,$attribut));
			}
			
			return $succes;
		}

		public function obtenirListeValeurs($idUtilisateur) { 

			$listeValeurs = array();
			
			$this->obtenirListeValeursRequete->execute(array($idUtilisateur));
			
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

		public function supprimerValeur($idUtilisateur, $attribut) {
			
			$succes = true;
			
			$this->supprimerValeurRequete->execute(array($idUtilisateur, $attribut));
			
			return $succes;
		}

		public function enregistrerChoixProgrammes($idUtilisateur) {
			
			$succes = true;
			
			$this->enregistrerChoixProgrammesRequete->execute(array($idUtilisateur));
			
			return $succes;
		}
		
		public function insererChoixProgramme($idUtilisateur, $position, $idProgramme) {
			$succes = true;
			
			$this->insererChoixProgrammeRequete->execute(array($idUtilisateur, $position, $idProgramme));
			
			return $succes;
		}

		public function obtenirListeChoixProgrammes($idUtilisateur) { 

			$listeChoix = array();
			
			$this->obtenirListeChoixProgrammesRequete->execute(array($idUtilisateur));
			
			$index = 0;
			
			$ProgrammesValides = "";
			
			while($result = $this->obtenirListeChoixProgrammesRequete->fetch(PDO::FETCH_ASSOC)){
				
				$IdProgramme = $result['IdReference'];
				
				if(strpos($ProgrammesValides, $IdProgramme) == false){
					$ProgrammesValides = $ProgrammesValides . ";" . $IdProgramme;
					
					$choixProgramme = array();
					
					$choixProgramme['IdUtilisateur'] = $result['IdUtilisateur'];
					$choixProgramme['Position'] = $result['ValeurNumerique'];
					$choixProgramme['IdProgamme'] = $IdProgramme;
					
					$listeChoix[$index] = $choixProgramme;
					$index++;

				}
			}
			
			return $listeChoix;
		}
		
		public function obtenirListeTousChoixProgrammes($idUtilisateur) { 

			$listeChoix = array();
			
			$this->obtenirListeTousChoixProgrammesRequete->execute(array($idUtilisateur));
			
			$index = 0;
			
			$ProgrammesValides = "";
			
			while($result = $this->obtenirListeTousChoixProgrammesRequete->fetch(PDO::FETCH_ASSOC)){
				$IdProgramme = $result['IdReference'];
				
				if(strpos($ProgrammesValides, $IdProgramme) == false){
					$ProgrammesValides = $ProgrammesValides . ";" . $IdProgramme;
					
					$choixProgramme = array();
					
					$choixProgramme['IdUtilisateur'] = $result['IdUtilisateur'];
					$choixProgramme['Position'] = $result['ValeurNumerique'];
					$choixProgramme['IdProgamme'] = $result['IdReference'];
					
					$listeChoix[$index] = $choixProgramme;
					$index++;
				}
			}
			
			return $listeChoix;
		}
		
		public function ajouterActivite($idUtilisateur, $activite, $adresseIP, $details) {
			$succes = true;
			
			$this->ajouterActiviteRequete->execute(array($idUtilisateur,$activite,$adresseIP,$details));
			
			return $succes;
		}
		
		public function obtenirActivite($numPage, $ligneParPage, $activite, $identifiant) { 
		  
			$activitesListe = array();
			
			$ligneParPage = 1 * $ligneParPage;
			
			$offset = ($numPage - 1) * $ligneParPage;
			
			$this->obtenirActiviteRequete->bindValue(':identifiant', $identifiant, PDO::PARAM_STR);
			$this->obtenirActiviteRequete->bindValue(':activite', $activite, PDO::PARAM_STR);
			$this->obtenirActiviteRequete->bindValue(':poffset', $offset, PDO::PARAM_INT);
			$this->obtenirActiviteRequete->bindValue(':perpage', $ligneParPage, PDO::PARAM_INT);

			$this->obtenirActiviteRequete->execute();
			
			$index = 0;
			
			while($result = $this->obtenirActiviteRequete->fetch(PDO::FETCH_ASSOC))
			{
				$activitesListe[$index] = $result;
				$index ++;
			}
			
			return $activitesListe;
		}
		
		public function obtenirNombreActivites($activite, $identifiant){ 
		
			$nombreActivites = 0;
			
			$this->obtenirNombreActivitesRequete->execute(array($activite, $identifiant));
			
			$result = $this->obtenirNombreActivitesRequete->fetch(PDO::FETCH_ASSOC);
			
			if($result)
			{
				$nombreActivites = $result['Nombre'];
			}
			
			return $nombreActivites;
		}
		
		public function obtenirFiltreActivites() { 
		
			$sessionListe = array();
			
			$this->obtenirFiltreActivitesRequete->execute();
			
			$index = 0;
			
			while($result = $this->obtenirFiltreActivitesRequete->fetch(PDO::FETCH_ASSOC))
			{
				$sessionListe[$index] = $result['Activite'];
				$index++;
			}
			
			return $sessionListe;
		}
		
		public function obtenirFiltreIdentifiants() { 
		
			$sessionListe = array();
			
			$this->obtenirFiltreIdentifiantsRequete->execute();
			
			$index = 0;
			
			while($result = $this->obtenirFiltreIdentifiantsRequete->fetch(PDO::FETCH_ASSOC))
			{
				$sessionListe[$index] = $result['Identifiant'];
				$index++;
			}
			
			return $sessionListe;
		}

		public function obtenirUtilisateurChoixACorriger() { 
		
			$utilisateurListe = array();
			
			$this->obtenirUtilisateurChoixACorrigerRequete->execute();
			
			$index = 0;
			
			while($result = $this->obtenirUtilisateurChoixACorrigerRequete->fetch(PDO::FETCH_ASSOC))
			{
				$utilisateur = array();
				
				$utilisateur['IdUtilisateur'] = $result['IdUtilisateur'];
			
				$utilisateurListe[$index] = $utilisateur;
				$index++;
			}
			
			return $utilisateurListe;
		}
		
		public function obtenirUtilisateurChoixARefaire() { 
		
			$utilisateurListe = array();
			
			$this->obtenirUtilisateurChoixARefaireRequete->execute(array($statut));
			
			while($result = $this->obtenirUtilisateurChoixARefaireRequete->fetch(PDO::FETCH_ASSOC))
			{
				$utilisateur = new Utilisateur($result['Id'], $result['Nom'], $result['Prenom'], $result['Type'], $result['Email'], $result['MotDePasse'], $result['Statut']);
				$utilisateurListe[$result['Id']] = $utilisateur;
			}
			
			return $utilisateurListe;
		}
	}
?>
