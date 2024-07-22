import { 
    ChangeDetectorRef,
    ChangeDetectionStrategy,
    Component, 
    Input,
    ViewEncapsulation 
} from '@angular/core';
import { UserIdleService } from 'angular-user-idle';
import { AuthService } from '../../../services/';
import { StaffService } from '../../../services/staff.service';
import { DialogService, SeverityEnum } from '../../dialog/dialog.service';
import { StudentImport, ImportType, Class, Teacher, GetDisplayNameOfImportType } from '../../../models/sila.model';
import * as TSXLSX from 'ts-xlsx';
import * as XLSX from 'xlsx';
import * as FileSaver from 'file-saver';
import * as Q from 'q';
import { type } from 'os';

const EXCEL_TYPE = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;charset=UTF-8';
const EXCEL_EXTENSION = '.xlsx';

export enum TypeImport {
    ImportStudent = 'Élève',
    ImportClass = 'Classe',
    ImportTeacher = 'Professeur'
}

export interface StudentImportResult {
    nbImported: number;
    failedStudents: Array<any>;
}

@Component({
    selector: 'app-imports',
    templateUrl: './staff-imports.component.html',
    styleUrls: ['./staff-imports.component.scss'],
    encapsulation: ViewEncapsulation.None,
    changeDetection: ChangeDetectionStrategy.OnPush
})

export class StaffImportsComponent {

    @Input() studentTypeImport: TypeImport = TypeImport.ImportStudent
    @Input() classTypeImport: TypeImport = TypeImport.ImportClass
    @Input() teacherTypeImport: TypeImport = TypeImport.ImportTeacher
    public imported: number;
    public totalToimport: number;
    public importingIndicator: boolean;
    public showWarningMessage: boolean;
    public students: Array<StudentImport>;
    public classes: Array<Class>;
    public teachers: Array<Teacher>;
    public title: string;
    public parentsList = [];
    selectedValue: string;

    public typeList = [
        {code: ImportType.Student, name: 'Élève'},
        {code: ImportType.Class, name: 'Classe'},
        {code: ImportType.Teacher, name: 'Professeur'}
    ];

    constructor(
        private _userIdleService: UserIdleService,
        private _staffService: StaffService,
        private _dialogService: DialogService,
        protected _cd: ChangeDetectorRef,
        private _authService: AuthService) {
            this.title = "Importation";
        }

    ngAfterViewInit() {
	
    }

    onClickImportButton() {
        this._dialogService.openImportTypeDialog({
            title: "Choisir les données à importer",
            typeList: null
            }).afterClosed().subscribe(data => {
                if (!data) {         
                    return;
                }
                else { 
                    if (data && data.file && this.toImportTypeName(data.type) == "Élève") {
                        this.processFile(data.student, data.session, data.file);
                    }
                    else if (data && data.file && this.toImportTypeName(data.type) == "Classe") {
                        this.processFileClass(data.classe, data.session, data.file);
                    }
                    else if (data && data.file && this.toImportTypeName(data.type) == "Professeur") {
                        this.processFileTeacher(data.teacher, data.session, data.file);
                    }
                }
        });
    }

    //Eleve
    processFile(studentId, session, file) {
        this.importingIndicator = true;
        this._userIdleService.stopWatching();

        let fileReader = new FileReader();
        fileReader.onload = (e) => {
            var arrayBuffer: any = fileReader.result;
            var data = new Uint8Array(arrayBuffer);
            var arr = new Array();
            for (var i = 0; i != data.length; ++i) arr[i] = String.fromCharCode(data[i]);
            var bstr = arr.join("");
            var workbook = TSXLSX.read(bstr, {type:"binary"});
            var first_sheet_name = workbook.SheetNames[0];
            var worksheet = workbook.Sheets[first_sheet_name];
            var rows = TSXLSX.utils.sheet_to_json(worksheet, {raw:true});

            if (TypeImport.ImportStudent == this.studentTypeImport) {
                this._importResultsStudent(rows);
            } else {
                this._importResultsStudent(rows);
            }
        }
        fileReader.readAsArrayBuffer(file);
    }

    private _importResultsStudent(rows: any): void {
        let studentResults =  new Array<StudentImport>();
        rows.forEach(row => {
            studentResults.push({
                "matricule"             : row['Matricule'],
                "name"                  : row['Nom'],
                "firstNames"            : row['Prénoms'],
                "sex"                   : row['Sexe'],
                "birthDate"             : row['Date Naissance'],
                "birthPlace"            : row['Lieu Naissance'],
                "birthCountry"          : row['Pays Naissance'],
                "nationality"           : row['Nationalité'],
                "levelName"             : row['Niveau'],
				
                "father"                : row['Père'],
                "fatherNationality"     : row['Nationalité Père'],
                "fatherOccupation"      : row['Profession Père'],
                "fatherContact"         : row['Contact Père'],
                "mother"                : row['Mère'],
                "motherNationality"     : row['Nationalité Mère'],
                "motherOccupation"      : row['Profession Mère'],
                "motherContact"         : row['Contact Mère'],
                "grantDiscount"         : row['Réduction'],
                "status"                : row['Statut'],
                "contactName"           : row['Nom Contact'],
                "contactTel"            : row['Tél Contact'],
                "secondNationality"     : row['Seconde Nationalité'],
                "actualClassName"       : row['Classe'],
                "academicYear"          : row['Année']
            });
        });

        this.importStudent(studentResults, true);
    }

    async importStudent(studentsToImport: Array<any>, allowRetry: boolean) {
        this.showWarningMessage = true;
        this.imported = 0;
        this.totalToimport = studentsToImport.length;
        let toRetryList = new Array<StudentImport>();

        for (let student of studentsToImport) {        
            try {
                this.imported++;
                this._cd.markForCheck();
                await this._staffService.addStudentImport(student).toPromise();
            } catch(error) {
                student.reason = error.error;
                toRetryList.push(student);
            }
        }
        if (toRetryList.length == 0) {
            this._dialogService.openInfoDialog({
                severity: SeverityEnum.INFO, 
                message: (this.imported - toRetryList.length) + " élèves importés avec succès, " 
                    + toRetryList.length + " en échec"
            });

        } else {
            this._dialogService.openConfirmDialog({
                title: "Attention", 
                message: (this.totalToimport - toRetryList.length) + " élèves importés avec succès, " 
                    + toRetryList.length + " en échec, reprendre les éléments en échec?",
                confirmBtnText : "Réssayer",
                cancelBtnText : "Terminer"
            })
            .afterClosed().subscribe(confirmed => {
                if (confirmed) {
                    this.importStudent(toRetryList, false);
                } else {
                    this.exportFailed(toRetryList);
                }
            });
        }

        this.importingIndicator = false;
        this.showWarningMessage = false;
        this._cd.markForCheck();
        this._userIdleService.startWatching();
        return {
            nbImported: this.imported,
            failedStudents: toRetryList
        };
    }

    exportFailed(toRetryList: Array<any>): void {
        if (toRetryList.length > 0) {
            let json : any[] = new Array();
            for (let failed of toRetryList) {
                json.push({
                    Matricule        : failed.matricule, 
                    Nom              : failed.name, 
                    Prenom           : failed.firstNames,
                    Sexe             : failed.sex,
                    DateNaissance    : failed.birthDate, 
                    PaysNaissance    : failed.birthCountry,
                    LieuNaissance    : failed.birthPlace,
                    Nationalite      : failed.nationality, 
                    Niveau           : failed.levelName,
                    Statut           : failed.status, 
                    NomContact       : failed.contactName,
                    TelContact       : failed.contactTel,
                    Raison           : failed.reason});
            }
            this.exportAsExcelFile(json, 'failed_results');
        }
    }

    exportAsExcelFile(json: any[], excelFileName: string): void {
        const worksheet: XLSX.WorkSheet = XLSX.utils.json_to_sheet(json);
        const workbook: XLSX.WorkBook = { Sheets: { 'Échec': worksheet }, SheetNames: ['Échec'] };
        const excelBuffer: any = XLSX.write(workbook, { bookType: 'xlsx', type: 'array' });
        this.saveAsExcelFile(excelBuffer, excelFileName);
    }

    saveAsExcelFile(buffer: any, fileName: string): void {
        const data: Blob = new Blob([buffer], {type: EXCEL_TYPE});
        FileSaver.saveAs(data, fileName + '_import_' + new    Date().getTime() + EXCEL_EXTENSION);
    }

    public toImportTypeName(importType) {
        return GetDisplayNameOfImportType(importType);
    }








    //Classe
    processFileClass(classId, session, file) {
        this.importingIndicator = true;
        this._userIdleService.stopWatching();

        let fileReader = new FileReader();
        fileReader.onload = (e) => {
            var arrayBuffer: any = fileReader.result;
            var data = new Uint8Array(arrayBuffer);
            var arr = new Array();
            for (var i = 0; i != data.length; ++i) arr[i] = String.fromCharCode(data[i]);
            var bstr = arr.join("");
            var workbook = TSXLSX.read(bstr, {type:"binary"});
            var first_sheet_name = workbook.SheetNames[0];
            var worksheet = workbook.Sheets[first_sheet_name];
            var rows = TSXLSX.utils.sheet_to_json(worksheet, {raw:true});

            if (TypeImport.ImportClass == this.classTypeImport) {
                this._importResultsClass(rows);
            } else {
                //this._importResultsStudent(rows, classId, session);
                this._importResultsClass(rows);
            }
        }
        fileReader.readAsArrayBuffer(file);
    }

    private _importResultsClass(rows: any): void {
        let classResults =  new Array<Class>();
        rows.forEach(row => {
            classResults.push({
                "name"                  : row['Nom'],
                "description"           : row['Description'],
                "academicYearName"      : row['AnneeScolaire'],
                "levelName"             : row['Niveau'],
                "capacity"              : row['Capacite'],
                "teacherName"           : row['Professeur'],
                "status"                : row['Statut']
            });
        });

        this.importClass(classResults, true);
    }

    async importClass(classesToImport: Array<any>, allowRetry: boolean) {
        this.showWarningMessage = true;
        this.imported = 0;
        this.totalToimport = classesToImport.length;
        let toRetryList = new Array<Class>();

        for (let classe of classesToImport) {        
            try {
                this.imported++;
                this._cd.markForCheck();
                await this._staffService.addClassImport(classe).toPromise();
            } catch(error) {
                classe.reason = error.error;
                toRetryList.push(classe);
            }
        }
        if (toRetryList.length == 0) {
            this._dialogService.openInfoDialog({
                severity: SeverityEnum.INFO, 
                message: (this.imported - toRetryList.length) + " classes importées avec succès, " 
                    + toRetryList.length + " en échec"
            });

        } else {
            this._dialogService.openConfirmDialog({
                title: "Attention", 
                message: (this.totalToimport - toRetryList.length) + " classes importées avec succès, " 
                    + toRetryList.length + " en échec, reprendre les éléments en échec?",
                confirmBtnText : "Réssayer",
                cancelBtnText : "Terminer"
            })
            .afterClosed().subscribe(confirmed => {
                if (confirmed) {
                    this.importClass(toRetryList, false);
                } else {
                    this.exportClassFailed(toRetryList);
                }
            });
        }

        this.importingIndicator = false;
        this.showWarningMessage = false;
        this._cd.markForCheck();
        this._userIdleService.startWatching();
        return {
            nbImported: this.imported,
            failedClasses: toRetryList
        };
    }

    exportClassFailed(toRetryList: Array<any>): void {
        if (toRetryList.length > 0) {
            let json : any[] = new Array();
            for (let failed of toRetryList) {
                json.push({
                    Nom             : failed.name, 
                    Description     : failed.description,
                    AnneeScolaire : failed.academicYearId,
                    Niveau          : failed.levelId, 
                    Capacite        : failed.capacity,
                    Professeur      : failed.teacherId, 
                    Statut          : failed.status, 
                    Raison          : failed.reason});
            }
            this.exportAsExcelFile(json, 'failed_results');
        }
    }







    //Professeur
    processFileTeacher(teacherId, session, file) {
        this.importingIndicator = true;
        this._userIdleService.stopWatching();

        let fileReader = new FileReader();
        fileReader.onload = (e) => {
            var arrayBuffer: any = fileReader.result;
            var data = new Uint8Array(arrayBuffer);
            var arr = new Array();
            for (var i = 0; i != data.length; ++i) arr[i] = String.fromCharCode(data[i]);
            var bstr = arr.join("");
            var workbook = TSXLSX.read(bstr, {type:"binary"});
            var first_sheet_name = workbook.SheetNames[0];
            var worksheet = workbook.Sheets[first_sheet_name];
            var rows = TSXLSX.utils.sheet_to_json(worksheet, {raw:true});

            if (TypeImport.ImportTeacher == this.teacherTypeImport) {
                this._importResultsTeacher(rows);
            } else {
                //this._importResultsStudent(rows, classId, session);
                this._importResultsTeacher(rows);
            }
        }
        fileReader.readAsArrayBuffer(file);
    }

    private _importResultsTeacher(rows: any): void {
        let teacherResults =  new Array<Teacher>();
        rows.forEach(row => {
            teacherResults.push({
                "firstNames"     : row['Prenoms'],
                "name"           : row['Nom'],
                "mobility"       : row['Mobilite'],
                "discipline"     : row['Discipline'],
                "sectionName"    : row['Section'],
                "status"         : row['Statut']
            });
        });

        this.importTeacher(teacherResults, true);
    }

    async importTeacher(teachersToImport: Array<any>, allowRetry: boolean) {
        this.showWarningMessage = true;
        this.imported = 0;
        this.totalToimport = teachersToImport.length;
        let toRetryList = new Array<Teacher>();

        for (let teacher of teachersToImport) {        
            try {
                this.imported++;
                this._cd.markForCheck();
                await this._staffService.addTeacherImport(teacher).toPromise();
            } catch(error) {
                teacher.reason = error.error;
                toRetryList.push(teacher);
            }
        }
        if (toRetryList.length == 0) {
            this._dialogService.openInfoDialog({
                severity: SeverityEnum.INFO, 
                message: (this.imported - toRetryList.length) + " professeurs importés avec succès, " 
                    + toRetryList.length + " en échec"
            });

        } else {
            this._dialogService.openConfirmDialog({
                title: "Attention", 
                message: (this.totalToimport - toRetryList.length) + " professeurs importés avec succès, " 
                    + toRetryList.length + " en échec, reprendre les éléments en échec?",
                confirmBtnText : "Réssayer",
                cancelBtnText : "Terminer"
            })
            .afterClosed().subscribe(confirmed => {
                if (confirmed) {
                    this.importTeacher(toRetryList, false);
                } else {
                    this.exportTeacherFailed(toRetryList);
                }
            });
        }

        this.importingIndicator = false;
        this.showWarningMessage = false;
        this._cd.markForCheck();
        this._userIdleService.startWatching();
        return {
            nbImported: this.imported,
            failedTeachers: toRetryList
        };
    }

    exportTeacherFailed(toRetryList: Array<any>): void {
        if (toRetryList.length > 0) {
            let json : any[] = new Array();
            for (let failed of toRetryList) {
                json.push({
                    Prenoms        : failed.firstNames, 
                    Nom            : failed.name,
                    Mobilite       : failed.mobility,
                    Discipline     : failed.discipline, 
                    Section        : failed.sectionId,
                    Statut         : failed.status, 
                    Raison         : failed.reason});
            }
            this.exportAsExcelFile(json, 'failed_results');
        }
    }
}
