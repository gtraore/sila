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
import { Cost, Section, Level, AcademicYear, CostType, CostFrequency, GetDisplayNameOfCostType } from '../../../models/sila.model';
import { DialogService, SeverityEnum } from '../../dialog/dialog.service';
import { UiPath } from '../../ui-path';

@Component({
    templateUrl: './staff-cost.component.html',
    encapsulation: ViewEncapsulation.None,
    changeDetection: ChangeDetectionStrategy.OnPush
})
export class StaffCostComponent implements OnInit {

    public form: FormGroup;
    public settings: Settings;
    public title: string;
    public isCreation: boolean;
    private _model: Cost;
    public sectionList: Array<Section>;
    public levelList: Array<Level>;
    public academicYearList: Array<AcademicYear>;
    
    public typeList = [
        {code: CostType.Inscription, name: 'Inscription'},
        {code: CostType.ReInscription, name: 'Réinscription'},
        {code: CostType.Cafeteria, name: 'Cantine'},
        {code: CostType.Scolarity, name: 'Scolarité'},
        {code: CostType.Supply, name: 'Fourniture'},
        {code: CostType.Book, name: 'Manuel'},
        {code: CostType.Insurance, name: 'Assurance'},
        {code: CostType.Cotisation, name: 'Cotisation'},
        {code: CostType.Other, name: 'Autres'}
    ];
    
    public frequencyList = [
        {code: CostFrequency.All, name: 'Toutes les péroides'},
        {code: CostFrequency.Year, name: 'Année'},
        {code: CostFrequency.Trimester1, name: 'Trimestre 1'},
        {code: CostFrequency.Trimester2, name: 'Trimestre 2'},
        {code: CostFrequency.Trimester3, name: 'Trimestre 3'},
        {code: CostFrequency.Ponctual, name: 'Ponctuelle'}
    ];

    constructor(public appSettings: AppSettings, 
        public fb: FormBuilder, 
        private _staffService: StaffService,
        private _router: Router,
        private _route: ActivatedRoute, 
        private _dialogService: DialogService) {

        this.settings = this.appSettings.settings; 
        this.form = this.fb.group({
            'type': [null, Validators.required],
            'name': [null, Validators.compose([Validators.required, Validators.minLength(2)])],
            'amount': [null, Validators.compose([Validators.required, Validators.pattern("^[0-9]*$")])],
            'frequence': [null, Validators.required],
            'section': [null, Validators.required],
            'level': [null],
            'academicYear': [null, Validators.required],
            'status': [null]
        });
    }

    ngOnInit() {
        this._route.params.subscribe(params => {
            let id = params['id'];
            this.isCreation = !id;

            if(!this.isCreation) {
                this._staffService.getCost(id)
                    .subscribe((data : any) => {
                        this._model = data;
                        this.title = "Frais";
                        this.form.controls['type'].setValue(this._model.type);
                        this.form.controls['name'].setValue(this._model.name);
                        this.form.controls['amount'].setValue(this._model.amount);
                        this.form.controls['frequence'].setValue(this._model.frequence);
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

                        this._staffService.getAcademicYears()
                        .subscribe((data : any) => {
                            this.academicYearList = data;
                            this.form.controls['academicYear'].setValue(this._model.academicYearId);                            
                        });
                    });
            }
            else{
                this.title = "Nouveau frais";

                this._staffService.getSections()
                .subscribe((data : any) => {
                    this.sectionList = data;                       
                });

                this._staffService.getAcademicYears()
                .subscribe((data : any) => {
                    this.academicYearList = data;                          
                });
            }
        });
    }

    public onSubmit():void {
        if (this.form.valid) {
            let type : string = this.form.controls['type'].value,
                name : string = this.form.controls['name'].value,
                amount : number = this.form.controls['amount'].value,
                frequence : string = this.form.controls['frequence'].value,
                sectionId : string = this.form.controls['section'].value,
                levelId : string = this.form.controls['level'].value,
                academicYearId : string = this.form.controls['academicYear'].value;
            let status : string = !this.isCreation ? (this.form.controls['status'].value ? 'actif' : 'inactif') : null;

            if (this.isCreation) {
                this._staffService.addCost(type, name, amount, frequence, sectionId, levelId, academicYearId)
                    .subscribe((data : any) => this._onAfterUpdate(data));
            } else {
                this._staffService.updateCost(this._model.id, type, name, amount, frequence, sectionId, levelId, academicYearId, status)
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
            this._router.navigate([UiPath.staff.costs.list]);
        }
    }

    public onTypeSelected() : void {
        if( this.form.controls['type'].value != CostType.Other){
            this.form.controls['name'].setValue(GetDisplayNameOfCostType(this.form.controls['type'].value));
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