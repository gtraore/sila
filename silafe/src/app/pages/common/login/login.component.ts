import { 
    ChangeDetectionStrategy,
    Component, 
    Input, 
    Output, 
    EventEmitter,
    ViewEncapsulation
} from '@angular/core';
import { FormGroup, FormBuilder, Validators, FormControl} from '@angular/forms';
import { Subscription } from 'rxjs';
//import { ReCaptchaV3Service } from 'ng-recaptcha';

export interface LoginEvent {
    identifier: string;
    password: string;
    token: string;
}

@Component({
    selector: 'app-login',
    templateUrl: './login.component.html',
    encapsulation: ViewEncapsulation.None,
    changeDetection: ChangeDetectionStrategy.OnPush
})
export class LoginComponent {

    @Input() loading: boolean;
    @Output() onSubmitLogin = new EventEmitter<LoginEvent>();
    public form: FormGroup;
    private _recaptchaSubscription: Subscription;

    constructor(private _fb: FormBuilder
        //, private _recaptchaV3Service: ReCaptchaV3Service
        ) {
        this.form = this._fb.group({
            'identifier': [null, Validators.compose([Validators.required, Validators.minLength(3), Validators.maxLength(255)])],
            'password': [null, Validators.compose([Validators.required, Validators.minLength(6), Validators.maxLength(60)])],
        });
    }
    
    ngOnDestroy() {
        if (this._recaptchaSubscription) {
            this._recaptchaSubscription.unsubscribe();
        }
    }

    public onSubmit(): void {
        if (this.form.valid) {
            if (this._recaptchaSubscription) {
                this._recaptchaSubscription.unsubscribe();
            }

            this.loading = true;
            /*this._recaptchaSubscription = this._recaptchaV3Service.execute("login")
                .subscribe((token) => {
                    this.onSubmitLogin.emit({
                        identifier: this.form.controls["identifier"].value,
                        password: this.form.controls["password"].value,
                        token: token
                    })
                });*/
                    this.onSubmitLogin.emit({
                        identifier: this.form.controls["identifier"].value,
                        password: this.form.controls["password"].value,
                        token: 'token'
                    });
        }
    }

}