import { Component, OnInit, Input, Output, EventEmitter    } from '@angular/core';
import { FormBuilder, FormGroup, Validators } from '@angular/forms';
import { emailValidator } from '../../utils/app-validators';
import { AuthService } from '../../../services';

@Component({
    selector: 'app-top-info-content',
    templateUrl: './top-info-content.component.html',
    styleUrls: ['./top-info-content.component.scss']
})
export class TopInfoContentComponent implements OnInit {
    @Input('showInfoContent') showInfoContent:boolean = false;
    @Output() onCloseInfoContent: EventEmitter<any> = new EventEmitter();
    public userName:string;
    public userFirstname:string;
    public userType:string;
    contactForm: FormGroup;
    controls = [
        /*{ name: 'Notifications', checked: true },
        { name: 'Tasks', checked: true },
        { name: 'Events', checked: false },
        { name: 'Downloads', checked: true },
        { name: 'Updates', checked: false },*/
        { name: 'Messages', checked: true },
        { name: 'Paramètres', checked: true }
    ];

    constructor(public formBuilder: FormBuilder,
        private _authService: AuthService) { 
    }

    ngOnInit() {
        this.contactForm = this.formBuilder.group({
            email: ['', Validators.compose([Validators.required, emailValidator])],
            subject: ['', Validators.required],
            message: ['', Validators.required]
        });

        this.userName = this._authService.getUserName();
        this.userFirstname = this._authService.getUserFirstName();
        
        if (this._authService.getUserType() == "staff"){
            this.userType = "Personnel";
        }
    }

    public onContactFormSubmit(values:Object):void {
        if (this.contactForm.valid) {
        }
    }

    public closeInfoContent(event){
        this.onCloseInfoContent.emit(event);
    }

}
