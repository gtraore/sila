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
import { Cashing, GetPaymentTypeList } from '../../../models/sila.model';
import { DialogService, SeverityEnum } from '../../dialog/dialog.service';
import { UiPath } from '../../ui-path';
import * as moment from 'moment';

@Component({
    templateUrl: './staff-cashing.component.html',
    encapsulation: ViewEncapsulation.None,
    changeDetection: ChangeDetectionStrategy.OnPush
})
export class StaffCashingComponent implements OnInit {

    public form: FormGroup;
    public settings: Settings;
    public title: string;
    public paymentTypeList: Array<string>;
    private _model: Cashing;

    constructor(public appSettings: AppSettings, 
        public fb: FormBuilder, 
        private _staffService: StaffService,
        private _router: Router,
        private _route: ActivatedRoute, 
        private _dialogService: DialogService) {

        this.settings = this.appSettings.settings; 
        this.form = this.fb.group({
            'matched': [null],
            'amount': [null, Validators.required],
            'paymentType': [null, Validators.required],
            'externalReference': [null],
            'referenceDate': [null],
            'yearNumber': [null]
        });
        this.paymentTypeList = GetPaymentTypeList();
    }

    ngOnInit() {
        this._route.params.subscribe(params => {
            let id = params['id'];

			this._staffService.getCashing(id)
				.subscribe((data : any) => {
					this._model = data;
					this.title = this._model.yearNumber;
                    if (this._model.matched == 1) {
						this.form.controls['matched'].setValue(true);
					} else if (this._model.matched == 0) {
						this.form.controls['matched'].setValue(false);
					}
					this.form.controls['amount'].setValue(this._model.amount);
					this.form.controls['paymentType'].setValue(this._model.paymentType);
					this.form.controls['externalReference'].setValue(this._model.externalReference);
					this.form.controls['yearNumber'].setValue(this._model.yearNumber);
                    if(this._model.referenceDate){
                        this.form.controls['referenceDate'].setValue(new Date(+this._model.referenceDate.substring(6, 10),+this._model.referenceDate.substring(3, 5)-1,+this._model.referenceDate.substring(0, 2)));
					}
				});
        });
    }

    public onSubmit():void {
        if (this.form.valid) {
            let paymentType : string = this.form.controls['paymentType'].value,
            externalReference : string = this.form.controls['externalReference'].value;

            let matched : number = this.form.controls['matched'].value ? 1 : 0;

            if(this.form.controls['referenceDate'].value){
                let referenceDate : string = moment(this.form.controls['referenceDate'].value).format('DD/MM/YYYY');
                this._staffService.updateCashing(this._model.id, paymentType, matched, externalReference, referenceDate)
                        .subscribe((data : any) => this._onAfterUpdate(data));
            }
            else{
                this._staffService.updateCashing(this._model.id, paymentType, matched, externalReference, null)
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
            this._router.navigate([UiPath.staff.cashings.list]);
        }
    }
}