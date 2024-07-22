import { 
    ChangeDetectionStrategy,
    Component, 
    OnInit,
    ChangeDetectorRef,
    ViewEncapsulation
} from '@angular/core';
import { ActivatedRoute, Router } from '@angular/router';
import { FormGroup, FormBuilder, Validators} from '@angular/forms';
import { AppSettings } from '../../../app.settings';
import { Settings } from '../../../app.settings.model';
import { StaffService } from '../../../services/staff.service';
import { ReferenceDataService } from '../../../services/reference-data.service';
import { Parent, GetDisplayNameOfParentRelationType } from '../../../models/sila.model';
import { DialogService, SeverityEnum } from '../../dialog/dialog.service';
import { UiPath } from '../../ui-path';
import { emailValidator } from '../../../theme/utils/app-validators';

@Component({
    templateUrl: './staff-parent.component.html',
    encapsulation: ViewEncapsulation.None,
    changeDetection: ChangeDetectionStrategy.OnPush
})
export class ParentComponent implements OnInit {

    public form: FormGroup;
    public settings: Settings;
    public title: string;
    public isCreation: boolean;
    private _model: Parent;
    public step = 0;
    public studentsList = [];
    public countriesList = [];

    constructor(public appSettings: AppSettings, 
        public fb: FormBuilder, 
        private _staffService: StaffService,
        private _router: Router,
        private _route: ActivatedRoute, 
        private _dialogService: DialogService,
        private _referenceDataService: ReferenceDataService,  
        protected _cd: ChangeDetectorRef) {

        this.settings = this.appSettings.settings; 
        this.form = this.fb.group({
            'name': [null, Validators.compose([Validators.required, Validators.minLength(2), Validators.maxLength(255)])],
            'firstNames': [null, Validators.compose([Validators.required, Validators.minLength(2), Validators.maxLength(255)])],
            'nationality': [null, Validators.compose([Validators.required, Validators.minLength(2), Validators.maxLength(255)])],
            'occupation': [null, Validators.compose([Validators.required, Validators.minLength(2), Validators.maxLength(255)])],
            'address': [null],
            'mobilePhone': [null, Validators.compose([Validators.pattern("^[0-9]{11}$")])],
            'homePhone': [null, Validators.compose([Validators.pattern("^[0-9]{11}$")])],
            'email': [null, Validators.compose([emailValidator])],
            'status': [null]
        });
    }

    ngOnInit() {
        this._route.params.subscribe(params => {
            let id = params['id'];
            this.isCreation = !id;

            if(!this.isCreation) {
                this._staffService.getParent(id)
                    .subscribe((data : any) => {
                        this._model = data;
                        this.title = this._model.name + " " + this._model.firstNames;
                        this.form.controls['name'].setValue(this._model.name);
                        this.form.controls['firstNames'].setValue(this._model.firstNames);
                        this.form.controls['nationality'].setValue(this._model.nationality);
                        this.form.controls['occupation'].setValue(this._model.occupation);
                        this.form.controls['address'].setValue(this._model.address);
                        this.form.controls['mobilePhone'].setValue(this._model.mobilePhone);
                        this.form.controls['homePhone'].setValue(this._model.homePhone);
                        this.form.controls['email'].setValue(this._model.email);
                        if (this._model.status == 'actif') {
                            this.form.controls['status'].setValue(true);
                        } else if (this._model.status == 'inactif') {
                            this.form.controls['status'].setValue(false);
                        }
                    });

                this._staffService.getRelationForParent(id)
                    .subscribe((data : any) => {
                        this.studentsList = data;
                    });
            }
            else{
                this.title = "Nouveau parent";
            }
        });
            
        this._referenceDataService.fetchCountriesList(data => this.countriesList = data);
    }

    public onSubmit():void {
        this.saveParent();
    }

    public save():void {
        this.saveParent();
    }

    public saveParent():void {
        if (this.form.valid) {
            let name : string = this.form.controls['name'].value,
                firstNames : string = this.form.controls['firstNames'].value,
                nationality : string = this.form.controls['nationality'].value,
                occupation : string = this.form.controls['occupation'].value,
                address : string = this.form.controls['address'].value,
                mobilePhone : number = this.form.controls['mobilePhone'].value,
                homePhone : number = this.form.controls['homePhone'].value,
                email : string = this.form.controls['email'].value;
            let status : string = !this.isCreation ? (this.form.controls['status'].value ? 'actif' : 'inactif') : null;

            if (this.isCreation) {
                this._staffService.addParent(name, firstNames, nationality, occupation, address, mobilePhone, homePhone, email)
                    .subscribe((data : any) => this._onAfterUpdate(data));
            } else {
                this._staffService.updateParent(this._model.id, name, firstNames, nationality, occupation, address, mobilePhone, homePhone, email, status)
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
            this._router.navigate([UiPath.staff.parents.list]);
        }
    }

    public ajouterEleve() : void{
        this._staffService.getStudentsForParent(this._model.id)
        .subscribe((list : any) => {
            this._dialogService.openParentRelationDialog({
                students : list,
                title: "Ajout d'élève", 
                studentId: null, 
                parentId: this._model.id
            }).afterClosed().subscribe(data => {
                if (!data) {
                    return;
                }

                this.studentsList.push({
                    "parentId"   : this._model.id,
                    "studentId"  : data.studentId,
                    "type"       : data.type,
                    "name"       : data.name,
                    "firstNames" : data.firstNames,
                    "matricule"  : data.matricule
                });

                let relationList = "";
                this.studentsList.forEach((student, index) => {
                    relationList += student.studentId + ":" + student.type + ";";
                });

                this._staffService.updateRelationForParent(this._model.id, relationList)
                    .subscribe((data : any) => {
                        if (data && data['message']) {
                            this._dialogService.openInfoDialog({severity: SeverityEnum.ERROR, message: data['message']});
                        } else {
                            this._staffService.getRelationForParent(this._model.id)
                                .subscribe((list : any) => {
                                    this.studentsList = list;
                                    this._cd.markForCheck();
                                });
                        }
                    });
            });
        });
    }

    openStudent(selectedRow) {
        this._router.navigate([`${UiPath.staff.students.view}/${selectedRow.id}`]);
    }

    setStep(index: number) {
        this.step = index;
    }

    nextStep() {
        this.step++;
    }

    prevStep() {
        this.step--;
    }

    public toRelationTypeName(relationType) {
        return GetDisplayNameOfParentRelationType(relationType);
    }
}