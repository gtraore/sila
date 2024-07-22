import { 
    ChangeDetectionStrategy,
    Component, 
    ViewEncapsulation
} from '@angular/core';
import { FormGroup, FormBuilder, Validators} from '@angular/forms';
import { AppSettings } from '../../../app.settings';
import { Settings } from '../../../app.settings.model';
import { StaffService } from '../../../services/staff.service';
import { SystemConfiguration } from '../../../models/sila.model';
import { DialogService, SeverityEnum } from '../../dialog/dialog.service';

@Component({
    selector: 'app-system',
    templateUrl: './staff-system.component.html',
    styleUrls: ['./staff-system.component.scss'],
    encapsulation: ViewEncapsulation.None,
    changeDetection: ChangeDetectionStrategy.OnPush
})
export class StaffSystemComponent {

    public form: FormGroup;
    public settings: Settings;
    public title: string;
    public isCreation: boolean;
    private _model: SystemConfiguration;

    constructor(public appSettings: AppSettings, 
        public fb: FormBuilder, 
        private _staffService: StaffService, 
        private _dialogService: DialogService) {
            this.title = "Système";
            this.form = this.fb.group({
                'paymentAuth': [null, Validators.compose([Validators.required, Validators.minLength(3), Validators.maxLength(255)])],
                'proviseurName': [null, Validators.compose([Validators.required, Validators.minLength(3), Validators.maxLength(255)])],
                'proviseurSex': ['feminin', Validators.required]            
            });
    }

    ngOnInit() {
        this._staffService.getSystemConfiguration()
            .subscribe((data : any) => {
                this._model = data;
                this.form.controls['paymentAuth'].setValue(this._model.paymentAuth);
                this.form.controls['proviseurName'].setValue(this._model.proviseurName);
                this.form.controls['proviseurSex'].setValue(this._model.proviseurSex);
            });
    }

    public onSubmit():void {
        if (this.form.valid) {
            this._model.paymentAuth = this.form.controls['paymentAuth'].value;
            this._model.proviseurName = this.form.controls['proviseurName'].value;
            this._model.proviseurSex = this.form.controls['proviseurSex'].value;
            this._staffService.updateSystemConfiguration(this._model).subscribe((data : any) => {
                this._dialogService.openInfoDialog({severity: SeverityEnum.INFO, message: 'Modifications enregistrées avec succès'});
            });
        }
    }
}
