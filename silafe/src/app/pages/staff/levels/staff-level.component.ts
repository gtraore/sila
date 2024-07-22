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
import { Level, Section } from '../../../models/sila.model';
import { DialogService, SeverityEnum } from '../../dialog/dialog.service';
import { UiPath } from '../../ui-path';

@Component({
    templateUrl: './staff-level.component.html',
    encapsulation: ViewEncapsulation.None,
    changeDetection: ChangeDetectionStrategy.OnPush
})
export class StaffLevelComponent implements OnInit {

    public form: FormGroup;
    public settings: Settings;
    public title: string;
    public isCreation: boolean;
    private _model: Level;
    public sectionList: Array<Section>;

    constructor(public appSettings: AppSettings, 
        public fb: FormBuilder, 
        private _staffService: StaffService,
        private _router: Router,
        private _route: ActivatedRoute, 
        private _dialogService: DialogService) {

        this.settings = this.appSettings.settings; 
        this.form = this.fb.group({
            'name': [null, Validators.compose([Validators.required, Validators.minLength(2), Validators.maxLength(255)])],
            'status': [null],
            'section': [null, Validators.required],
            'description': [null]
        });
    }

    ngOnInit() {
        this._route.params.subscribe(params => {
            let id = params['id'];
            this.isCreation = !id;

            if(!this.isCreation) {
                this._staffService.getLevel(id)
                    .subscribe((data : any) => {
                        this._model = data;
                        this.title = this._model.name;
                        this.form.controls['name'].setValue(this._model.name);
                        this.form.controls['description'].setValue(this._model.description);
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
                    });
            }
            else{
                this.title = "Nouveau niveau";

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
                sectionId : string = this.form.controls['section'].value,
                description : string = this.form.controls['description'].value;
            let status : string = !this.isCreation ? (this.form.controls['status'].value ? 'actif' : 'inactif') : null;

            if (this.isCreation) {
                this._staffService.addLevel(name, sectionId, description)
                    .subscribe((data : any) => this._onAfterUpdate(data));
            } else {
                this._staffService.updateLevel(this._model.id, name, sectionId, description, status)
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
            this._router.navigate([UiPath.staff.levels.list]);
        }
    }

}