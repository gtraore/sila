import { 
    ChangeDetectionStrategy,
    Component, 
    OnInit,
    ViewEncapsulation
} from '@angular/core';
import { ActivatedRoute, Router } from '@angular/router';
import { FormGroup, FormBuilder, Validators} from '@angular/forms';
import { AppSettings } from '../../../app.settings';
import { Settings } from '../../../app.settings.model';
import { StaffService } from '../../../services/staff.service';
import { Class, Level, AcademicYear, Teacher } from '../../../models/sila.model';
import { DialogService, SeverityEnum } from '../../dialog/dialog.service';
import { UiPath } from '../../ui-path';

@Component({
    templateUrl: './staff-class.component.html',
    encapsulation: ViewEncapsulation.None,
    changeDetection: ChangeDetectionStrategy.OnPush
})
export class StaffClassComponent implements OnInit {

    public form: FormGroup;
    public settings: Settings;
    public title: string;
    public isCreation: boolean;
    private _model: Class;
    public levelList: Array<Level>;
    public academicYearList: Array<AcademicYear>;
    public teacherList: Array<Teacher>;

    constructor(public appSettings: AppSettings, 
        public fb: FormBuilder, 
        private _staffService: StaffService,
        private _router: Router,
        private _route: ActivatedRoute, 
        private _dialogService: DialogService) {

        this.settings = this.appSettings.settings; 
        this.form = this.fb.group({
            'name': [null, Validators.compose([Validators.required, Validators.minLength(2), Validators.maxLength(255)])],
            'level': [null, Validators.required],
            'academicYear': [null, Validators.required],
            'teacher': null,
            'capacity': [null, Validators.compose([Validators.required, Validators.pattern("^[0-9]*$")])],
            'description': [null],
            'status': [null]
        });
    }

    ngOnInit() {
        this._route.params.subscribe(params => {
            let id = params['id'];
            this.isCreation = !id;

            if(!this.isCreation) {
                this._staffService.getClass(id)
                    .subscribe((data : any) => {
                        this._model = data;
                        this.title = this._model.name;
                        this.form.controls['name'].setValue(this._model.name);
                        this.form.controls['capacity'].setValue(this._model.capacity);
                        this.form.controls['description'].setValue(this._model.description);
                        if (this._model.status == 'actif') {
                            this.form.controls['status'].setValue(true);
                        } else if (this._model.status == 'inactif') {
                            this.form.controls['status'].setValue(false);
                        }

                        this._staffService.getLevels()
                        .subscribe((data : any) => {
                            this.levelList = data;
                            this.form.controls['level'].setValue(this._model.levelId);                            
                        });

                        this._staffService.getAcademicYears()
                        .subscribe((data : any) => {
                            this.academicYearList = data;
                            this.form.controls['academicYear'].setValue(this._model.academicYearId);                            
                        });

                        this._staffService.getTeachers()
                        .subscribe((data : any) => {
                            this.teacherList = data;
                            this.form.controls['teacher'].setValue(this._model.teacherId);                            
                        });
                    });
            }
            else{
                this.title = "Nouvelle classe";

                this._staffService.getLevels()
                .subscribe((data : any) => {
                    this.levelList = data;                           
                });

                this._staffService.getAcademicYears()
                .subscribe((data : any) => {
                    this.academicYearList = data;                           
                });

                this._staffService.getTeachers()
                .subscribe((data : any) => {
                    this.teacherList = data;                           
                });
            }
        });
    }

    public onSubmit():void {
        if (this.form.valid) {
            let name : string = this.form.controls['name'].value,
            levelId : string = this.form.controls['level'].value,
            academicYearId : string = this.form.controls['academicYear'].value,
            teacherId : string = this.form.controls['teacher'].value,
            capacity : number = this.form.controls['capacity'].value,
            description : string = this.form.controls['description'].value;
            let status : string = !this.isCreation ? (this.form.controls['status'].value ? 'actif' : 'inactif') : null;

            if (this.isCreation) {
                this._staffService.addClass(name, description, academicYearId, levelId, capacity, teacherId)
                    .subscribe((data : any) => this._onAfterUpdate(data));
            } else {
                this._staffService.updateClass(this._model.id, name, description, academicYearId, levelId, capacity, teacherId, status)
                    .subscribe((data : any) => this._onAfterUpdate(data));
            }
        }
    }

    private _onAfterUpdate(data: any) {
        if (data && data['message']) {
            this._dialogService.openInfoDialog({severity: SeverityEnum.ERROR, message: data['message']});
        } else {
            this._model = data;
            this._dialogService.openInfoDialog({severity: SeverityEnum.INFO, message: 'Modifications enregistrées avec succès'});
            this._router.navigate([UiPath.staff.classes.list]);
        }
    }

}