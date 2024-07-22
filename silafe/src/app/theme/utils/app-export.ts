import * as XLSX from 'xlsx';
import * as FileSaver from 'file-saver';
import { GetDisplayNameOfClassStatus, GetDisplayNameOfStudentStatus, GetDisplayNameOfStudentSex, GetDisplayNameOfParentStatus, GetDisplayNameOfTeacherStatus, GetDisplayNameOfTeacherMobility, GetDisplayNameOfTeacherDiscipline, GetDisplayNameOfCashingStatus } from '../../models/sila.model';

const EXCEL_TYPE = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;charset=UTF-8';
const EXCEL_EXTENSION = '.xlsx';
	
const StudentOptionsName = {
    'matricule' : 'Matricule',
    'sectionName' : 'Section',
    'levelName' : 'Niveau',
    'actualClassName' : 'Classe',
    'name' : 'Nom',
    'firstNames' : 'Prénoms',
    'sex' : 'Sexe',
    'birthDate' : 'Date de naissance',
    'birthCountry' : 'Pays de naissance',
    'birthPlace' : 'Lieu de naissance',
    'nationality' : 'Nationalité',
    'contactName' : 'Nom du contact d\'urgence',
    'contactTel' : 'Tel du contact d\'urgence',
    'status' : 'Statut',
    'parentsTel' : 'Tel des parents'
};

const ParentOptionsName = {
    'name' : 'Nom',
    'firstNames' : 'Prénoms',
    'nationality' : 'Nationalité',
    'occupation' : 'Profession',
    'address' : 'Adresse',
    'mobilePhone' : 'Tél portable',
    'homePhone' : 'Tél fixe',
    'email' : 'Email',
    'status' : 'Statut'
};
	
const ClasseOptionsName = {
    'name' : 'Nom',
    'description' : 'Description',
    'capacity' : 'Capacité',
    'status' : 'Statut'
};

const TeacherOptionsName = {
    'name' : 'Nom',
    'firstNames' : 'Prénoms',
    'mobility' : 'Mobilité',
    'discipline' : 'Discipline',
    'status' : 'Statut'
};

const CashingOptionsName = {
    'matricule' : 'Matricule',
    'name' : 'Nom',
    'firstNames' : 'Prénoms',
    'matched' : 'Rapprochement',
    'yearNumber' : 'Numéro interne',
    'externalReference' : 'Référence externe',
    'referenceDate' : 'Date de référence',
    'amount' : 'Montant',
    'paymentType' : 'Type de paiement',
    'status' : 'Statut'
};
    
const FinanceOptionsName = {
    'sectionName' : 'Section',
    'levelName' : 'Niveau',
    'className' : 'Classe',
    'matricule' : 'Matricule',
    'name' : 'Nom',
    'firstNames' : 'Prénoms',
    'costName' : 'Frais',
    'amount' : 'Montant (FCFA)',
    'discount' : 'Réduction (%)',
    'parentAmount' : 'Part parent (FCFA)',
    'ambassyAmount' : 'Part ambassade (FCFA)',
    'debit' : 'Reliquat (FCFA)',
    'credit' : 'Crédit (FCFA)'
};

//Eleve
export function ExportStudent(studentList: Array<any>, studentOptionsList: Array<any>): void {
    let json : any[] = new Array();
    for (let student of studentList) {
        let temp = {};
        for (let i = 0; i < studentOptionsList.length; i++) {  
            if(studentOptionsList[i]) {
                if(studentOptionsList[i] == 'sex'){
                    temp[StudentOptionsName[studentOptionsList[i]]] = GetDisplayNameOfStudentSex(student[studentOptionsList[i]]);
                }
                else if(studentOptionsList[i] == 'status'){
                    temp[StudentOptionsName[studentOptionsList[i]]] = GetDisplayNameOfStudentStatus(student[studentOptionsList[i]]);
                }
                else{
                    temp[StudentOptionsName[studentOptionsList[i]]] = student[studentOptionsList[i]];
                }
            }  
        }
        json.push(temp);
    }

    const worksheet: XLSX.WorkSheet = XLSX.utils.json_to_sheet(json);
    const workbook: XLSX.WorkBook = { Sheets: { 'Élèves': worksheet }, SheetNames: ['Élèves'] };
    const excelBuffer: any = XLSX.write(workbook, { bookType: 'xlsx', type: 'array' });
    const data: Blob = new Blob([excelBuffer], {type: EXCEL_TYPE});
    FileSaver.saveAs(data, 'eleves_resultats' + '_export_' + new    Date().getTime() + EXCEL_EXTENSION);
}

//Parent
export function ExportParent(parentList: Array<any>, parentOptionsList: Array<any>): void {
    let json : any[] = new Array();
    for (let parent of parentList) {
        let temp = {};
        for (let i = 0; i < parentOptionsList.length; i++) {  
            if(parentOptionsList[i]) {
                if(parentOptionsList[i] == 'status'){
                    temp[ParentOptionsName[parentOptionsList[i]]] = GetDisplayNameOfParentStatus(parent[parentOptionsList[i]]);
                }
                else{
                    temp[ParentOptionsName[parentOptionsList[i]]] = parent[parentOptionsList[i]];
                }
            }  
        }
        json.push(temp);
    }

    const worksheet: XLSX.WorkSheet = XLSX.utils.json_to_sheet(json);
    const workbook: XLSX.WorkBook = { Sheets: { 'Parents': worksheet }, SheetNames: ['Parents'] };
    const excelBuffer: any = XLSX.write(workbook, { bookType: 'xlsx', type: 'array' });
    const data: Blob = new Blob([excelBuffer], {type: EXCEL_TYPE});
    FileSaver.saveAs(data, 'parents_resultats' + '_export_' + new    Date().getTime() + EXCEL_EXTENSION);
}

//Classe
export function ExportClass(classList: Array<any>, classeOptionsList: Array<any>): void {
    let json : any[] = new Array();
    for (let classe of classList) {
        let temp = {};
        for (let i = 0; i < classeOptionsList.length; i++) {   
            if(classeOptionsList[i]) {
                if(classeOptionsList[i] == 'status'){
                    temp[ClasseOptionsName[classeOptionsList[i]]] = GetDisplayNameOfClassStatus(classe[classeOptionsList[i]]);
                }
                else{
                    temp[ClasseOptionsName[classeOptionsList[i]]] = classe[classeOptionsList[i]];
                }
            }   
        }
        json.push(temp);
    }

    const worksheet: XLSX.WorkSheet = XLSX.utils.json_to_sheet(json);
    const workbook: XLSX.WorkBook = { Sheets: { 'Classes': worksheet }, SheetNames: ['Classes'] };
    const excelBuffer: any = XLSX.write(workbook, { bookType: 'xlsx', type: 'array' });
    const data: Blob = new Blob([excelBuffer], {type: EXCEL_TYPE});
    FileSaver.saveAs(data, 'classes_resultats' + '_export_' + new    Date().getTime() + EXCEL_EXTENSION);
}

//Professeur
export function ExportTeacher(teacherList: Array<any>, teacherOptionsList: Array<any>): void {
    let json : any[] = new Array();
    for (let teacher of teacherList) {
        let temp = {};
        for (let i = 0; i < teacherOptionsList.length; i++) {
            if(teacherOptionsList[i]) {
                if(teacherOptionsList[i] == 'mobility'){
                    temp[TeacherOptionsName[teacherOptionsList[i]]] = GetDisplayNameOfTeacherMobility(teacher[teacherOptionsList[i]]);
                }
                else if(teacherOptionsList[i] == 'discipline'){
                    temp[TeacherOptionsName[teacherOptionsList[i]]] = GetDisplayNameOfTeacherDiscipline(teacher[teacherOptionsList[i]]);
                }
                else if(teacherOptionsList[i] == 'status'){
                    temp[TeacherOptionsName[teacherOptionsList[i]]] = GetDisplayNameOfTeacherStatus(teacher[teacherOptionsList[i]]);
                }
                else{
                    temp[TeacherOptionsName[teacherOptionsList[i]]] = teacher[teacherOptionsList[i]];
                }
            }      
        }
        json.push(temp);
    }

    const worksheet: XLSX.WorkSheet = XLSX.utils.json_to_sheet(json);
    const workbook: XLSX.WorkBook = { Sheets: { 'Professeurs': worksheet }, SheetNames: ['Professeurs'] };
    const excelBuffer: any = XLSX.write(workbook, { bookType: 'xlsx', type: 'array' });
    const data: Blob = new Blob([excelBuffer], {type: EXCEL_TYPE});
    FileSaver.saveAs(data, 'professeurs_resultats' + '_export_' + new    Date().getTime() + EXCEL_EXTENSION);
}

//Encaissement
export function ExportCashing(cashingList: Array<any>, cashingOptionsList: Array<any>): void {
    let json : any[] = new Array();
    for (let cashing of cashingList) {
        let temp = {};
        for (let i = 0; i < cashingOptionsList.length; i++) {
            if(cashingOptionsList[i]) {
                if(cashingOptionsList[i] == 'status'){
                    temp[CashingOptionsName[cashingOptionsList[i]]] = GetDisplayNameOfCashingStatus(cashing[cashingOptionsList[i]]);
                }
                else{
                    temp[CashingOptionsName[cashingOptionsList[i]]] = cashing[cashingOptionsList[i]];
                }
            }      
        }
        json.push(temp);
    }

    const worksheet: XLSX.WorkSheet = XLSX.utils.json_to_sheet(json);
    const workbook: XLSX.WorkBook = { Sheets: { 'Encaissements': worksheet }, SheetNames: ['Encaissements'] };
    const excelBuffer: any = XLSX.write(workbook, { bookType: 'xlsx', type: 'array' });
    const data: Blob = new Blob([excelBuffer], {type: EXCEL_TYPE});
    FileSaver.saveAs(data, 'encaissements_resultats' + '_export_' + new    Date().getTime() + EXCEL_EXTENSION);
}

//Finance
export function ExportFinance(financeList: Array<any>, optionsList: Array<any>): void {
    let json : any[] = new Array();
    for (let finance of financeList) {
        let temp = {};
        for (let i = 0; i < optionsList.length; i++) {   
            if(optionsList[i]) {
                if(optionsList[i] == 'amount' 
                || optionsList[i] == 'parentAmount'
                || optionsList[i] == 'ambassyAmount'
                || optionsList[i] == 'debit'
                || optionsList[i] == 'credit'){
                    temp[FinanceOptionsName[optionsList[i]]] = finance[optionsList[i]].toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1 ');
                }
                else{
                    temp[FinanceOptionsName[optionsList[i]]] = finance[optionsList[i]];
                }
            }
        }
        json.push(temp);
    }

    const worksheet: XLSX.WorkSheet = XLSX.utils.json_to_sheet(json);
    const workbook: XLSX.WorkBook = { Sheets: { 'État financier': worksheet }, SheetNames: ['État financier'] };
    const excelBuffer: any = XLSX.write(workbook, { bookType: 'xlsx', type: 'array' });
    const data: Blob = new Blob([excelBuffer], {type: EXCEL_TYPE});
    FileSaver.saveAs(data, 'etat_financier' + '_export_' + new    Date().getTime() + EXCEL_EXTENSION);
}
