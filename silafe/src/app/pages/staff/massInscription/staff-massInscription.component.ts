import { 
    ChangeDetectionStrategy,
    Component, 
    Input,
    ViewEncapsulation 
} from '@angular/core';
import { UserIdleService } from 'angular-user-idle'; 
import { AuthService } from '../../../services/';
import { DialogService, SeverityEnum } from '../../dialog/dialog.service';
import { Student, MassInscription } from '../../../models/sila.model';
import { StaffService } from '../../../services/staff.service';
import * as TSXLSX from 'ts-xlsx';
import * as XLSX from 'xlsx';
import * as FileSaver from 'file-saver';
import * as Q from 'q';
import { type } from 'os';

const EXCEL_TYPE = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;charset=UTF-8';
const EXCEL_EXTENSION = '.xlsx';

@Component({
    selector: 'app-massInscription',
    templateUrl: './staff-massInscription.component.html',
    styleUrls: ['./staff-massInscription.component.scss'],
    encapsulation: ViewEncapsulation.None,
    changeDetection: ChangeDetectionStrategy.OnPush
})
export class StaffMassInscriptionComponent {

    public imported: number;
    public totalToimport: number;
    public importingIndicator: boolean;
    public showWarningMessage: boolean;
    public title: string;

    constructor(
        private _userIdleService: UserIdleService,
        private _dialogService: DialogService,
        private _staffService: StaffService,
        private _authService: AuthService) {
            this.title = "Inscription en masse";
        }

    ngAfterViewInit() {
	
    }

    onClickMassInscriptionButton() {
        this._dialogService.openMassInscriptionDialog({
            title: "Choisir le fichier pour inscription massive"
            }).afterClosed().subscribe(data => {
                if (!data) {         
                    return;
                }
                else { 
                    if (data.file) {
                        this.processFile(data.file);
                    }
                }
        });
    }

    processFile(file) {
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

            this._massInscriptionStudent(rows);
        }
        fileReader.readAsArrayBuffer(file);
    }

    private _massInscriptionStudent(rows: any): void {
        let massInscriptionResults =  new Array<MassInscription>();
        rows.forEach(row => {
            massInscriptionResults.push({
                "matricule"             : row['Matricule'],
                "actualClassName"       : row['Classe'],
                "academicYear"          : row['Année']
            });
        });

        this.massInscription(massInscriptionResults, true);
    }

    async massInscription(studentsTomassInscription: Array<any>, allowRetry: boolean) {
        this.showWarningMessage = true;
        this.imported = 0;
        this.totalToimport = studentsTomassInscription.length;
        let toRetryList = new Array<Student>();

        for (let massiveInscript of studentsTomassInscription) {        
            try {
                this.imported++;
                await this._staffService.addfromMassiveInscription(massiveInscript).toPromise();
            } catch(error) {
                massiveInscript.reason = error.error;
                toRetryList.push(massiveInscript);
            }
        }
        if (toRetryList.length == 0) {
            this._dialogService.openInfoDialog({
                severity: SeverityEnum.INFO, 
                message: (this.imported - toRetryList.length) + " inscriptions effectuées avec succès, " 
                    + toRetryList.length + " en échec"
            });

        } else {
            this._dialogService.openConfirmDialog({
                title: "Attention", 
                message: (this.totalToimport - toRetryList.length) + " inscriptions effectuées avec succès, " 
                    + toRetryList.length + " en échec, reprendre les éléments en échec?"
            })
            .afterClosed().subscribe(confirmed => {
                if (confirmed) {
                    this.massInscription(toRetryList, false);
                } else {
                    this.exportFailed(toRetryList);
                }
            });
        }

        this.showWarningMessage = false;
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
                    NomClasse        : failed.actualClassName,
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

}
