export enum UserAccess {
    All = 'all',
	Manager = 'gerance',
    Administrator = 'administrateur',
    Financial = 'finance',
	Proviseur = 'proviseure',
    Primary = 'primaire',
    Secondary = 'secondaire',
    System = 'informatique',
    Nursing = 'infirmerie',
    Teaching = 'enseignement'
}

export function GetDisplayNameOfUserAccess(userAccess: any) {
    switch (userAccess) {
        case UserAccess.Manager:
            return 'Gérance';
        case UserAccess.Administrator:
            return 'Administrateur';
        case UserAccess.Financial:
            return 'Finance';
        case UserAccess.Proviseur:
            return 'Proviseure';
        case UserAccess.Primary:
            return 'Primaire';
        case UserAccess.Secondary:
            return 'Secondaire';
        case UserAccess.System:
            return 'Informatique';
        case UserAccess.Nursing:
            return 'Infirmerie';
        case UserAccess.Teaching:
            return 'Enseignement';
    }
}

export enum TransactionMode {
    Undefined = 'nonDefini',
    Embassy = 'ambassade',
	Parent = 'parent'
}

export function GetDisplayNameOfTransactionMode(transactionMode: any) {
    switch (transactionMode) {
        case TransactionMode.Embassy:
            return 'Automatique';
        case TransactionMode.Undefined:
        case TransactionMode.Parent:
            return 'Manuel';
    }
}

export enum SectionStatus {
    All = 'all',
    Active = 'actif',
    Inactive = 'inactif'
}

export function GetDisplayNameOfSectionStatus(sectionStatus: any) {
    switch (sectionStatus) {
        case SectionStatus.Active:
            return 'Actif';
        case SectionStatus.Inactive:
            return 'Inactif';
    }
}

export enum LevelStatus {
    All = 'all',
    Active = 'actif',
    Inactive = 'inactif'
}

export function GetDisplayNameOfLevelStatus(levelStatus: any) {
    switch (levelStatus) {
        case LevelStatus.Active:
            return 'Actif';
        case LevelStatus.Inactive:
            return 'Inactif';
    }
}

export enum AcademicYearStatus {
    All = 'all',
    New = 'nouvelle',
    Next = 'suivante',
    InProgress = 'enCours',
    ToClose = 'aFermer',
    Closed = 'fermee'
}

export function GetDisplayNameOfAcademicYearStatus(academicYearStatus: any) {
    switch (academicYearStatus) {
        case AcademicYearStatus.New:
            return 'Nouvelle';
        case AcademicYearStatus.InProgress:
            return 'En cours';
        case AcademicYearStatus.Next:
            return 'À venir';
        case AcademicYearStatus.ToClose:
            return 'À fermer';
        case AcademicYearStatus.Closed:
            return 'Fermée';
    }
}

export enum ClassStatus {
    All = 'all',
    Active = 'actif',
    Inactive = 'inactif'
}

export function GetDisplayNameOfClassStatus(classStatus: any) {
    switch (classStatus) {
        case ClassStatus.Active:
            return 'Actif';
        case ClassStatus.Inactive:
            return 'Inactif';
    }
}

export enum CostStatus {
    All = 'all',
    Active = 'actif',
    Inactive = 'inactif'
}

export function GetDisplayNameOfCostStatus(costStatus: any) {
    switch (costStatus) {
        case CostStatus.Active:
            return 'Actif';
        case CostStatus.Inactive:
            return 'Inactif';
    }
}

export enum StudentStatus {
    All = 'all',
    ToInscribe = 'aInscrire',
    Inscribed = 'inscrit',
    ToReInscribe = 'aReinscrire',
    InInscription = 'enInscription',
    Finished = 'aTerminer',
    Uninscribe = 'desinscrit'
}

export function GetDisplayNameOfStudentStatus(studentStatus: any) {
    switch (studentStatus) {
        case StudentStatus.ToInscribe:
            return 'À inscrire';
        case StudentStatus.Inscribed:
            return 'Inscrit';
        case StudentStatus.ToReInscribe:
            return 'À réinscrire';
        case StudentStatus.InInscription:
            return 'En inscription';
        case StudentStatus.Finished:
            return 'Terminé';
        case StudentStatus.Uninscribe:
            return 'Désinscrit';
    }
}

export enum StudentSex {
    All = 'all',
    Male = 'masculin',
    Female = 'feminin'
}

export function GetDisplayNameOfStudentSex(studentSex: any) {
    switch (studentSex) {
        case StudentSex.Male:
            return 'Masculin';
        case StudentSex.Female:
            return 'Féminin';
    }
}

export enum ParentStatus {
    All = 'all',
    Active = 'actif',
    Inactive = 'inactif'
}

export function GetDisplayNameOfParentStatus(parentStatus: any) {
    switch (parentStatus) {
        case ParentStatus.Active:
            return 'Actif';
        case ParentStatus.Inactive:
            return 'Inactif';
    }
}

export enum ParentRelationType {
    All = 'all',
    Father = 'pere',
    Mother = 'mere',
    Tutor = 'tuteur'
}

export function GetDisplayNameOfParentRelationType(parentRelationType: any) {
    switch (parentRelationType) {
        case ParentRelationType.Father:
            return 'Père';
        case ParentRelationType.Mother:
            return 'Mère';
        case ParentRelationType.Tutor:
            return 'Tuteur';
    }
}

export enum ImportType {
    All = 'all',
    Student = 'eleve',
    Class = 'classe',
    Teacher = 'professeur'
}

export function GetDisplayNameOfImportType(importType: any) {
    switch (importType) {
        case ImportType.Student:
            return 'Élève';
        case ImportType.Class:
            return 'Classe';
        case ImportType.Teacher:
            return 'Professeur';
    }
}

export enum TeacherStatus {
    All = 'all',
    Active = 'actif',
    Inactive = 'inactif'
}

export enum CashingStatus {
    All = 'all',
    Active = 'actif',
    Inactive = 'inactif'
}

export function GetDisplayNameOfTeacherStatus(teacherStatus: any) {
    switch (teacherStatus) {
        case TeacherStatus.Active:
            return 'Actif';
        case TeacherStatus.Inactive:
            return 'Inactif';
    }
}

export function GetDisplayNameOfCashingStatus(cashingStatus: any) {
    switch (cashingStatus) {
        case CashingStatus.Active:
            return 'Actif';
        case CashingStatus.Inactive:
            return 'Inactif';
    }
}

export enum TeacherDiscipline {
    All = 'all',
    Histoiry = 'histoire',
    Maths = 'mathematique',
    French = 'francais',
    English = 'anglais',
    Arts = 'arts',
    Physic = 'physique',
    General = 'general'
}

export function GetDisplayNameOfTeacherDiscipline(teacherDiscipline: any) {
    switch (teacherDiscipline) {
        case TeacherDiscipline.Histoiry:
            return 'Histoire';
        case TeacherDiscipline.Maths:
            return 'Mathématique';
        case TeacherDiscipline.French:
            return 'Français';
        case TeacherDiscipline.English:
            return 'Anglais';
        case TeacherDiscipline.Arts:
            return 'Arts';
        case TeacherDiscipline.Physic:
            return 'Physique';
        case TeacherDiscipline.General:
            return 'Général';
    }
}

export enum TeacherMobility {
    All = 'all',
    NotMobile = 'pasMobile',
    Mobile = 'mobile'
}

export function GetDisplayNameOfTeacherMobility(teacherMobility: any) {
    switch (teacherMobility) {
        case TeacherMobility.NotMobile:
            return 'Pas mobile';
        case TeacherMobility.Mobile:
            return 'Mobile';
    }
}

export enum CostType {
    All = 'all',
    Inscription = 'inscription',
    ReInscription = 'reinscription',
    Scolarity = 'scolarite',
    Cafeteria = 'cantine',
    Supply = 'fourniture',
    Book = 'manuel',
    Insurance = 'assurance',
    Cotisation = 'cotisation',
    Other = 'autre'
}

export function GetDisplayNameOfCostType(costType: any) {
    switch (costType) {
        case CostType.Inscription:
            return 'Inscription';
        case CostType.ReInscription:
            return 'Réinscription';
        case CostType.Scolarity:
            return 'Scolarité';
        case CostType.Cafeteria:
            return 'Cantine';
        case CostType.Supply:
            return 'Fourniture';
        case CostType.Book:
            return 'Manuel';
        case CostType.Insurance:
            return 'Assurance';
        case CostType.Cotisation:
            return 'Cotisation';
        case CostType.Other:
            return 'Autre';
    }
}

export enum CostFrequency {
    All = 'all',
    Year = 'annee',
    Trimester1 = 'trimestre1',
    Trimester2 = 'trimestre2',
    Trimester3 = 'trimestre3',
    Ponctual = 'ponctuelle'
}

export function GetDisplayNameOfCostFrequency(costFrequency: any) {
    switch (costFrequency) {
        case CostFrequency.Year:
            return 'Année';
        case CostFrequency.Trimester1:
            return 'Trimestre 1';
        case CostFrequency.Trimester2:
            return 'Trimestre 2';
        case CostFrequency.Trimester3:
            return 'Trimestre 3';
        case CostFrequency.Ponctual:
            return 'Ponctuelle';
    }
}

export enum CanteenSubscription {
    All = 'all',
    Subscribed = 'inscrits',
    Unsubscribed = 'nonInscrits'
}

export enum GrantDiscount {
    All = 'all',
    Granted = 'boursiers',
    Ungranted = 'nonboursiers'
}

export enum BinationalStatus {
    All = 'all',
    With = 'avec',
    Without = 'sans'
}

export enum NationalStatus {
    All = 'all',
    French = 'francais',
    National = 'national',
    Stranger = 'etranger'
}

export enum UEMembership {
    All = 'all',
    Member = 'ressortissants',
    MemberNoFrench = 'ressortissantsNonFrancais',
    None = 'nonressortissants'
}

export enum Duration {
    All = 'all',
    Existing = 'ancien',
    New = 'nouveau'
}

export interface StaffUser {
    id?: string;
    name?: string;
    firstname?: string;
    email?: string;
    password?: string;
    status?: string;
    identifier?: string;
    access?: string;
}

export interface AcademicYear {
    id?: string;
    name?: string;
    startDate?: string;
    endDate?: string;
    status?: string;
    canEnd?: boolean;
}

export interface Student {
    id?: string;
    matricule?: string;
    name?: string;
    firstNames?: string;
    sex?: string;
    birthDate?: string;
    birthCountry?: string;
    birthPlace?: string;
    nationality?: string;
    levelId?: string;
    actualClass?: string;
    status?: string;
    contactName?: string;
    contactTel?: number;
    fullName?: string;
    actualClassName?: string;
	totalAmount?: string;
	reduction?: string;
    actualAcdemicYearName?: string;
    sectionName?: string;
    levelName?: string;
    nextLevelName?: string;
    nextAcademicYear?: string;
    photoPath?: string;
    secondNationality?: string;
    grantDiscount?: number;
    nationalStatus?: string;
    UEmember?: number;
    levelRestart?: number;
    subscribed?: boolean;
    debit?: string;
    credit?: string;
    displayStatus?: string;
    email?: string;
    parentsTel?: string;
}

export interface StudentImport {
    id?: string;
    matricule?: string;
    name?: string;
    firstNames?: string;
    sex?: string;
    birthDate?: string;
    birthPlace?: string;
    birthCountry?: string;
    nationality?: string;
    levelId?: string;
    levelName?: string;
	
    father?: string;
    fatherNationality?: string;
    fatherOccupation?: string;
    fatherContact?: number;
    mother?: string;
    motherNationality?: string;
    motherOccupation?: string;
    motherContact?: number;    
    grantDiscount?: number;
    status?: string;
    contactName?: string;
    contactTel?: number;
    secondNationality?: string;
    actualClassName?: string;
    academicYear?: string;
}

export interface MassInscription {
    matricule?: string;
    actualClassName?: string;
    academicYear?: string;
}

export interface Parent {
    id?: string;
    name?: string;
    firstNames?: string;
    nationality?: string;
    occupation?: string;
    address?: string;
    mobilePhone?: number;
    homePhone?: number;
    email?: string;
    status?: string;
    fullName?: string;
}

export interface Teacher {
    id?: string;
    name?: string;
    firstNames?: string;
    mobility?: string;
    discipline?: string;
    sectionId?: string;
    sectionName?: string;
    levelId?: string;
    levelName?: string;
    status?: string;
}

export interface TeacherImport {
    id?: string;
	firstNames?: string;
    name?: string;
    mobility?: string;
    discipline?: string;
    sectionId?: string;
    status?: string;
    sectionName?: string;
}

export interface Section {
    id?: string;
    name?: string;
    description?: string;
    status?: string;
}

export interface Level {
    id?: string;
    name?: string;
    description?: string;
    sectionId?: string;
    sectionName?: string;
    status?: string;
}

export interface Class {
    id?: string;
    name?: string;
    description?: string;
    academicYearId?: string;
    academicYearName?: string;
    levelId?: string;
    levelName?: string;
    capacity?: number;
    teacherId?: string;
    teacherName?: string;
    status?: string;
    fullName?: string;
}

export interface ClassImport {
    id?: string;
    name?: string;
    description?: string;
    academicYearId?: string;
    levelId?: string;
    capacity?: number;
    teacherId?: string;
    status?: string;
    academicYearName?: string;
    levelName?: string;
    teacherName?: string;
}

export interface Cost {
    id?: string;
    type?: string;
    name?: string;
    amount?: number;
    frequence?: string;
    sectionId?: string;
    sectionName?: string;
    levelId?: string;
    levelName?: string;
    academicYearId?: string;
    academicYearName?: string;
    status?: string;
    billId?: string;
    parentAmount?: string;
    ambassyAmount?: string;
    debit?: string;
    credit?: string;
    receiptNumber?: string;
    totalPaid?: string;
    paymentDate?: string;
    fullName?: string;
}

export interface Transaction {
    id?:string;
    date?: string;
    type?: string;
    matched?: number;
    cost?: string;
    amount?: string;
    externalReference?: string;
    referenceDate?: string;
    yearNumber?: string;
    paymentType?: string;
}

export interface Scolarity {
    id?:string;
    studentId?: string;
    schoolName?: string;
    startYear?: string;
    endYear?: string;
    section?: string;
    level?: string;
}

export interface HealthRecord {
    id?:string;
    studentId?: string;
	weight?: string;
	height?: string;
	familyMedicalIssues?: string;
	chilhoodDifficulties?: string;
	malariaCrisis?: string;
	actualParticuliarDifficulties?: string;
	actualMedicalTreatment?: string;
	traditionnalMedicalTreatment?: string;
	surgicalProcedures?: string;
	previousIllnesses?: string;
	drugAllergies?: string;
	foodAllergies?: string;
	otherAllergies?: string;
	givenVaccinations?: string;
	doctorName?: string;
	doctorAddress?: string;
	doctorPhone?: number;
	wantedHealthcareFacility?: string;
}

export interface FinancialState {
	sectionName?:string;
	levelName?:string;
	className?:string;
	matricule?:string;
	name?:string;
	firstNames?:string;
	amount?:string;
	discount?:string;
	parentAmount?:string;
	ambassyAmount?:string;
	debit?:string;
	credit?:string;
	costName?:string;
}

export interface SystemConfiguration {
    paymentAuth?:string;
    proviseurName?:string;
    proviseurSex?:string;
}
  
export class Folder {
  id: string;
  folderId: string;
  name: string;
  accessMode: string;
}

export class File {
    id: string;
    folderId: string;
    name: string;
    link: string;
    type: string;
    description: string;
}

export class FileRevision {
    id: string;
    fileId: string;
    version: number;
    link: string;
    creationDate: string;
}

export interface Cashing {
    id?: string;
    billId?: string;
    amount?: number;
    paymentType?: string;
    matched?: number;
    externalReference?: string;
    referenceDate?: string;
    yearNumber?: string;
    status?: string;
}

export function GetPaymentTypeList(){
    return [
        'AMBASSADE',
        'BANQUE ATLANTIQUE',
        'BCI',
        'BCS',
        'BDM',
        'BICI',
        'BIM',
        'BNDA',
        'BOA',
        'BMS',
        'BSIC',
        'CORIS',
        'ECOBANK',
        'ORABANK',
        'UBA',
        'INCONNUE'
    ];
}
