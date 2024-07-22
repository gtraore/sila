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
import { Teacher, Section, Level, TeacherDiscipline, TeacherMobility } from '../../../models/sila.model';
import { DialogService, SeverityEnum } from '../../dialog/dialog.service';
import { UiPath } from '../../ui-path';

@Component({
    templateUrl: './staff-teacher.component.html',
    encapsulation: ViewEncapsulation.None,
    changeDetection: ChangeDetectionStrategy.OnPush
})
export class StaffTeacherComponent implements OnInit {

    public form: FormGroup;
    public settings: Settings;
    public title: string;
    public isCreation: boolean;
    private _model: Teacher;
    public sectionList: Array<Section>;
    public levelList: Array<Level>;
    
    public disciplineList = [
        {code: TeacherDiscipline.English, name: 'Anglais'},
        {code: TeacherDiscipline.Arts, name: 'Arts'},
        {code: TeacherDiscipline.French, name: 'Français'},
        {code: TeacherDiscipline.General, name: 'Général'},
        {code: TeacherDiscipline.Histoiry, name: 'Histoire'},
        {code: TeacherDiscipline.Maths, name: 'Mathématique'},
        {code: TeacherDiscipline.Physic, name: 'Physique'}
    ];
    
    public mobilityList = [
        {code: TeacherMobility.Mobile, name: 'Mobile'},
        {code: TeacherMobility.NotMobile, name: 'Pas mobile'}
    ];

    constructor(public appSettings: AppSettings, 
        public fb: FormBuilder, 
        private _staffService: StaffService,
        private _router: Router,
        private _route: ActivatedRoute, 
        private _dialogService: DialogService) {

        this.settings = this.appSettings.settings; 
        this.form = this.fb.group({
            'name': [null, Validators.compose([Validators.required, Validators.minLength(2), Validators.maxLength(255)])],
            'firstNames': [null, Validators.compose([Validators.required, Validators.minLength(2), Validators.maxLength(255)])],
            'mobility': [null, Validators.required],
            'discipline': [null, Validators.required],
            'section': [null, Validators.required],
            'level': [null],
            'status': [null]
        });
    }

    ngOnInit() {
        this._route.params.subscribe(params => {
            let id = params['id'];
            this.isCreation = !id;

            if(!this.isCreation) {
                this._staffService.getTeacher(id)
                    .subscribe((data : any) => {
                        this._model = data;
                        this.title = this._model.name;
                        this.form.controls['name'].setValue(this._model.name);
                        this.form.controls['firstNames'].setValue(this._model.firstNames);
                        this.form.controls['mobility'].setValue(this._model.mobility);
                        this.form.controls['discipline'].setValue(this._model.discipline);
                        if (this._model.status == 'actif') {
                            this.form.controls['status'].setValue(true);
                        } else if (this._model.status == 'inactif') {
                            this.form.controls['status'].setValue(false);
                        }

                        this._staffService.getSections()
                        .subscribe((data : any) => {
                            this.sectionList = data;
                            this.form.controls['section'].setValue(this._model.sectionId);                         
                        });
                        
                        if(this._model.sectionId){
                            this._staffService.getLevelsBySection(this._model.sectionId)
                            .subscribe((data : any) => {
                                this.levelList = data;    
                                this.form.controls['level'].setValue(this._model.levelId);                       
                            });
                        }
                    });
            }
            else{
                this.title = "Nouveau professeur";

                this._staffService.getSections()
                .subscribe((data : any) => {
                    this.sectionList = data;                      
                });
            }
        });
    }

    public onSubmit():void {
        if (this.form.valid) {
            let name : string = this.form.controls['name'].value,
                firstNames : string = this.form.controls['firstNames'].value,
                mobility : string = this.form.controls['mobility'].value,
                discipline : string = this.form.controls['discipline'].value,
                section : string = this.form.controls['section'].value,
                level : string = this.form.controls['level'].value;
            
            let status : string = !this.isCreation ? (this.form.controls['status'].value ? 'actif' : 'inactif') : null;

            if (this.isCreation) {
                this._staffService.addTeacher(name, firstNames, mobility, discipline, section, level)
                    .subscribe((data : any) => this._onAfterUpdate(data));
            } else {
                this._staffService.updateTeacher(this._model.id, name, firstNames, mobility, discipline, section, level, status)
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
            this._router.navigate([UiPath.staff.teachers.list]);
        }
    }

    public onSectionSelected() : void {
        if( this.form.controls['section'].value){
            this._staffService.getLevelsBySection(this.form.controls['section'].value)
            .subscribe((data : any) => {
                this.levelList = data;   
                this.form.controls['level'].setValue(null);                      
            });
        }
    }
}