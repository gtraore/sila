import { Component, OnInit, ViewEncapsulation } from '@angular/core';
import { Router } from '@angular/router';
import { AuthService } from '../../../services/';

@Component({
    selector: 'app-user-menu',
    templateUrl: './user-menu.component.html',
    styleUrls: ['./user-menu.component.scss'],
    encapsulation: ViewEncapsulation.None,
})
export class UserMenuComponent implements OnInit {
    
    public userImage = "assets/img/users/user.jpg";
    public userName: string;
    public userFirstname: string;
    public userType: string;
    
    constructor(public router: Router,
        private _authService: AuthService) { 
    }

    ngOnInit() {
        this.userName = this._authService.getUserName();
        this.userFirstname = this._authService.getUserFirstName();

        if (this._authService.getUserType() == "staff") {
            this.userType = "Personnel";
        } 
    }

    disconnect() {
        this._authService.signOut();
    }
}
