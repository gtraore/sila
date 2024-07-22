import { 
    ChangeDetectionStrategy,
    Component, 
    Output, 
    EventEmitter,
    ViewEncapsulation 
} from '@angular/core';
import { FormGroup, FormBuilder, Validators, FormControl} from '@angular/forms';
import { emailValidator } from '../../../theme/utils/app-validators';

export interface RetrievePasswordEvent {
    identifier: string;
    email: string;
}

@Component({
    selector: 'app-retrieve-password',
    templateUrl: './retrieve-password.component.html',
    encapsulation: ViewEncapsulation.None,
    changeDetection: ChangeDetectionStrategy.OnPush
})
export class RetrievePasswordComponent {

    @Output() onSubmitRetrievePassword = new EventEmitter<RetrievePasswordEvent>();
    public form: FormGroup;
    
    constructor(public fb: FormBuilder) {
        this.form = this.fb.group({
            'identifier': [null, Validators.compose([Validators.required, Validators.minLength(3), Validators.maxLength(255)])],
            'email': [null, Validators.compose([Validators.required, emailValidator])]
        });
    }

    public onSubmit(): void {
        if (this.form.valid) {
            this.onSubmitRetrievePassword.emit({
                identifier: this.form.controls["identifier"].value,
                email: this.form.controls["email"].value
            });
        }
    }
}