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
import { AcademicYear, AcademicYearStatus, GetDisplayNameOfAcademicYearStatus } from '../../../models/sila.model';
import { DialogService, SeverityEnum } from '../../dialog/dialog.service';
import { UiPath } from '../../ui-path';
import { dateLessThan } from '../../../theme/utils/app-validators';
import { WaitingSpinComponent } from '../../../shared/waitingspinner/waitingspin.component';
import * as moment from 'moment';

@Component({
    templateUrl: './staff-academic-year.component.html',
    encapsulation: ViewEncapsulation.None,
    changeDetection: ChangeDetectionStrategy.OnPush
})
export class StaffAcademicYearComponent implements OnInit {

    public form: FormGroup;
    public settings: Settings;
    public title: string;
    public isCreation: boolean;
    public academiYearStatus: string;
    public canStart: boolean;
    public canEnd: boolean;
    private spinner: WaitingSpinComponent;
    private _model: AcademicYear;

    constructor(public appSettings: AppSettings, 
        public fb: FormBuilder, 
        private _staffService: StaffService,
        private _router: Router,
        private _route: ActivatedRoute, 
        private _dialogService: DialogService,
        protected _cd: ChangeDetectorRef) {
        this.spinner = new WaitingSpinComponent();
        this.settings = this.appSettings.settings; 
        this.form = this.fb.group({
            'name': [null, Validators.compose([Validators.required, Validators.minLength(2), Validators.maxLength(255)])],
            'status': [null],
            'startDate': [null, Validators.required],
            'endDate': [null, Validators.required]
        }, { 
            validator: Validators.compose([
                dateLessThan('startDate', 'endDate')
            ])
        });
    }

    ngOnInit() {
        this._route.params.subscribe(params => {
            let id = params['id'];
            this.isCreation = !id;

            if(!this.isCreation) {
                this._staffService.getAcademicYear(id)
                    .subscribe((data : any) => {
                        this._model = data;
                        this.title = this._model.name;
                        this.form.controls['name'].setValue(this._model.name);
                        this.form.controls['startDate'].setValue(new Date(+this._model.startDate.substring(6, 10),+this._model.startDate.substring(3, 5)-1,+this._model.startDate.substring(0, 2)));
                        this.form.controls['endDate'].setValue(new Date(+this._model.endDate.substring(6, 10),+this._model.endDate.substring(3, 5)-1,+this._model.endDate.substring(0, 2)));
                        this.academiYearStatus = GetDisplayNameOfAcademicYearStatus(this._model.status);

                        this.canStart = false;
                        this.canEnd = false;

                        if (this._model.status == AcademicYearStatus.New) {
                            this.canStart = true;
                        } else {
                            if(this._model.canEnd){
                                this.canEnd = true;
                            }
                        }
                    });
            }
            else{
                this.title = "Nouvelle année";
                this.canStart = false;
                this.canEnd = false;
            }
        });
    }

    public onSubmit():void {
        if (this.form.valid) {
            let name : string = this.form.controls['name'].value,
                startDate : string = moment(this.form.controls['startDate'].value).format('DD/MM/YYYY'),
                endDate : string = moment(this.form.controls['endDate'].value).format('DD/MM/YYYY');
            
            if (this.isCreation) {
                this._staffService.addAcademicYear(name, startDate, endDate)
                    .subscribe((data : any) => this._onAfterUpdate(data));
            } else {
                this._staffService.updateAcademicYear(this._model.id, name, startDate, endDate, this._model.status)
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
            this._router.navigate([UiPath.staff.academicYears.list]);
        }
    }

    private _onAfterStart(data: any) {
        if (data && data['message']) {
            this._dialogService.openInfoDialog({severity: SeverityEnum.ERROR, message: data['message']});
        } else {
            this._model = data;
            this._dialogService.openInfoDialog({severity: SeverityEnum.INFO, message: 'Année démarrée avec succès'});
            this.canStart = false;
            this._cd.markForCheck();
        }
    }

    private _onAfterEnd(data: any) {
        if (data && data['message']) {
            this._dialogService.openInfoDialog({severity: SeverityEnum.ERROR, message: data['message']});
        } else {
            this._model = data;
            this._dialogService.openInfoDialog({severity: SeverityEnum.INFO, message: 'Année fermée avec succès'});
            this.canStart = false;
            this._cd.markForCheck();
        }
    }

    public start():void {
        this._dialogService.openConfirmDialog({
            title: "Confirmation", 
            message: "Veuillez confirmer le démarrage de l'année"
        })
        .afterClosed().subscribe(confirmed => {
            if (confirmed) {
                this.spinner.startWaitingSpinner();
                this._staffService.startAcademicYear(this._model.id)
                            .subscribe((data : any) => this._onAfterStart(data)).add(() => this.spinner.stopWaitingSpinner());
            }
        });
    }

    public end():void {
        this._dialogService.openConfirmDialog({
            title: "Confirmation", 
            message: "Veuillez confirmer la fermeture de l'année"
        })
        .afterClosed().subscribe(confirmed => {
            if (confirmed) {
                this.spinner.startWaitingSpinner();
                this._staffService.endAcademicYear(this._model.id)
                            .subscribe((data : any) => this._onAfterEnd(data)).add(() => this.spinner.stopWaitingSpinner());
            }
        });
    }
}