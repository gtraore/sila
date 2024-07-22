import { 
    ChangeDetectionStrategy,
    Component, 
    Input,
    ViewEncapsulation 
} from '@angular/core';
import { UserIdleService } from 'angular-user-idle';
import { FormGroup } from '@angular/forms';
import { DialogService } from '../../dialog/dialog.service';
import { AuthService } from '../../../services/';
import { StaffService } from '../../../services/staff.service';
import { Student, Class, Teacher } from '../../../models/sila.model';
import { ExportStudent, ExportClass, ExportTeacher } from '../../../theme/utils/app-export';

@Component({
    selector: 'app-exports',
    templateUrl: './staff-exports.component.html',
    styleUrls: ['./staff-exports.component.scss'],
    encapsulation: ViewEncapsulation.None,
    changeDetection: ChangeDetectionStrategy.OnPush
})
export class StaffExportsComponent {

    public students: Array<Student>;
    public classes: Array<Class>;
    public teachers: Array<Teacher>;
    public form: FormGroup;
    public title: string;
    public imported = 0;
    public totalToimport = 0;
    public showWarningMessage = false;
    rows = [];
    temp = [];

    constructor(
        private _userIdleService: UserIdleService,
        private _authService: AuthService,
        private _staffService: StaffService,
        private _dialogService: DialogService) {
            this.title = "Exportation";
        }

    ngAfterViewInit() {
        this._staffService.getStudents().subscribe((data : any) => {this.students = data});
        this._staffService.getClasses().subscribe((data : any) => {this.classes = data});
        this._staffService.getTeachers().subscribe((data : any) => {this.teachers = data});
    }

    onClickExportButtonStudent():void {
        this._dialogService.openExportStudentDialog({
            title: "Choisir les données à exporter"
            }).afterClosed().subscribe(data => {
                if (!data) {            
                    return;
                }
                else { 
                    ExportStudent(this.students, data.studentOptions);
                }
        });
     }

     onClickExportButtonClasse():void {
        this._dialogService.openExportClasseDialog({
            title: "Choisir les données à exporter"
            }).afterClosed().subscribe(data => {
                if (!data) {            
                    return;
                }
                else { 
                    ExportClass(this.classes, data.classeOptions);
                }
        });
     }

     onClickExportButtonTeacher():void {
        this._dialogService.openExportTeacherDialog({
            title: "Choisir les données à exporter"
            }).afterClosed().subscribe(data => {
                if (!data) {              
                    return;
                }
                else { 
                    ExportTeacher(this.teachers, data.teacherOptions);
                }
        });
     }
}
