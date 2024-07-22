
IF OBJECT_ID('dbo.FicheSante', 'U') IS NOT NULL 
  DROP TABLE dbo.FicheSante;
  
CREATE TABLE FicheSante (
    Id uniqueidentifier NOT NULL DEFAULT newid(),
    IdEleve uniqueidentifier NOT NULL,
	Poids varchar(255),
	Taille varchar(255),
	ProblemesMedicauxFamille varchar(1024),
	DifficultesEnfance varchar(1024),
	CrisesPaludisme varchar(1024),
	DifficultesParticulieresActuelles varchar(1024),
	TraitementMedicalActuel varchar(1024),
	MedecineTraditionnelle varchar(1024),
	InterventionsChirurgicales varchar(1024),
	MaladiesAnterieures varchar(1024),
	AllergiesMedicaments varchar(1024),
	AllergiesAliments varchar(1024),
	AutresAllergies varchar(1024),
	VaccinationsEffectuees varchar(1024),
	NomCompletMedecin varchar(255),
	AdresseMedecin varchar(255),
	TelephoneMedecin bigint,
	EtablissementSoinsSouhaite varchar(255),
    DateCreation datetime NOT NULL,
    PRIMARY KEY (Id),
	FOREIGN KEY (IdEleve) REFERENCES Eleve(Id)
);




  SELECT C.Nom Classe, E.Matricule AS Matricule, E.Nom AS Nom, E.Prenoms AS Prenoms, E.Sexe AS Sexe, E.DateNaissance AS DateNaissance, F.Reduction AS Reduction, F.PartParent AS PartParent, F.PartAmbassade AS PartAmbassade, F.Montant AS Montant, F.Reliquat AS Reliquat
 -- SELECT *
  from Facture F
  LEFT JOIN Frais Fr ON Fr.Id = F.IdFrais
  LEFT JOIN Eleve E ON E.Id = F.IdEleve
 LEFT JOIN Classe C ON E.ClasseActuelle = C.Id 
 LEFT JOIN AnneeScolaire ANS ON Fr.IdAnneeScolaire = ANS.Id 
 LEFT JOIN Inscription I ON I.IdEleve = E.Id AND I.IdClasse = C.Id 
 WHERE Fr.Id = '34B0AFB2-9BF2-48CF-AA2B-441D738D60CA'
   AND ANS.Id = 'D63C4B0C-CA2B-4ED4-998A-E9CB02BADC74' AND (F.Statut = 'actif' OR F.Statut = 'modifiee') 
  AND F.[Reliquat] > 0
  AND I.Statut = 'actuelle'
  and E.ClasseActuelle is not null



with T1 AS ( SELECT En.Id AS IdEncaissement, C.Nom Classe, E.Matricule AS Matricule, E.Nom AS Nom, E.Prenoms AS Prenoms, E.Sexe AS Sexe, E.DateNaissance AS DateNaissance, F.Reduction AS Reduction, F.PartParent AS PartParent, F.PartAmbassade AS PartAmbassade, F.Montant AS Montant, F.Reliquat AS Reliquat
 -- SELECT *
  from Encaissement En
  LEFT JOIN Facture F ON F.Id = En.IdFacture
  LEFT JOIN Frais Fr ON Fr.Id = F.IdFrais
  LEFT JOIN Eleve E ON E.Id = F.IdEleve
 LEFT JOIN Classe C ON E.ClasseActuelle = C.Id 
 LEFT JOIN AnneeScolaire ANS ON Fr.IdAnneeScolaire = ANS.Id 
 LEFT JOIN Inscription I ON I.IdEleve = E.Id AND I.IdClasse = C.Id 
 WHERE 
 F.Reliquat = F.PartParent AND F.Reliquat > 0 AND F.Surplus = 0
 Fr.Id = '34B0AFB2-9BF2-48CF-AA2B-441D738D60CA'
  AND ANS.Id = 'D63C4B0C-CA2B-4ED4-998A-E9CB02BADC74' 
  AND (F.Statut = 'actif' OR F.Statut = 'modifiee') 
  AND I.Statut = 'actuelle'
  and E.ClasseActuelle is not null)

  , T2 AS (
  SELECT I.Statut, E.ClasseActuelle, En.Id AS IdEncaissement, C.Nom Classe, E.Matricule AS Matricule, E.Nom AS Nom, E.Prenoms AS Prenoms, E.Sexe AS Sexe, E.DateNaissance AS DateNaissance, F.Reduction AS Reduction, F.PartParent AS PartParent, F.PartAmbassade AS PartAmbassade, F.Montant AS Montant, F.Reliquat AS Reliquat
 -- SELECT *
  from Encaissement En
  LEFT JOIN Facture F ON F.Id = En.IdFacture
  LEFT JOIN Frais Fr ON Fr.Id = F.IdFrais
  LEFT JOIN Eleve E ON E.Id = F.IdEleve
 LEFT JOIN Classe C ON E.ClasseActuelle = C.Id 
 LEFT JOIN AnneeScolaire ANS ON Fr.IdAnneeScolaire = ANS.Id 
 LEFT JOIN Inscription I ON I.IdEleve = E.Id AND I.IdClasse = C.Id 
 WHERE 
 F.Reliquat = F.PartParent AND F.Reliquat > 0 AND F.Surplus = 0
  )

SELECT * FROM T2 Where IdEncaissement not in (select IdEncaissement From T1)
  
  

/*
DELETE FROM Encaissement WHERE [IdFacture] IN (SELECT [Id] FROM Facture WHERE [IdEleve] IN (SELECT [Id] FROM [Eleve] WHERE [Statut] = 'aReinscrire'));
DELETE FROM Remboursement WHERE [IdFacture] IN (SELECT [Id] FROM Facture WHERE [IdEleve] IN (SELECT [Id] FROM [Eleve] WHERE [Statut] = 'aReinscrire'));
DELETE FROM Facture WHERE [IdEleve] IN (SELECT [Id] FROM [Eleve] WHERE [Statut] = 'aReinscrire');
DELETE FROM RelationParentEleve WHERE [IdEleve] IN (SELECT [Id] FROM [Eleve] WHERE [Statut] = 'aReinscrire');
DELETE FROM FicheSante WHERE [IdEleve] IN (SELECT [Id] FROM [Eleve] WHERE [Statut] = 'aReinscrire');
DELETE FROM HistoriqueScolarite WHERE [IdEleve] IN (SELECT [Id] FROM [Eleve] WHERE [Statut] = 'aReinscrire');
DELETE FROM Inscription WHERE [IdEleve] IN (SELECT [Id] FROM [Eleve] WHERE [Statut] = 'aReinscrire');
DELETE FROM EleveExtension WHERE [IdEleve] IN (SELECT [Id] FROM [Eleve] WHERE [Statut] = 'aReinscrire');
DELETE FROM [Eleve] WHERE [Statut] = 'aReinscrire';


ALTER TABLE Encaissement 
ADD DateReference datetime;

ALTER TABLE Encaissement 
ADD NumeroAnnee varchar(60);

ALTER TABLE Encaissement 
ADD Apparie int NOT NULL DEFAULT 0;

  UPDATE [Sila].[dbo].[Personnel] SET [Acces] = 'proviseure' WHERE [Acces] = 'principale';
  UPDATE [Sila].[dbo].[AccesDossier] SET [Acces] = 'proviseure' WHERE [Acces] = 'principale';
  UPDATE [Sila].[dbo].[Systeme] SET [Attribut] = 'nomCompletProviseur' WHERE [Attribut] = 'nomCompletPrincipal';
  UPDATE [Sila].[dbo].[Systeme] SET [Attribut] = 'sexeProviseur' WHERE [Attribut] = 'sexePrincipal';
*/


