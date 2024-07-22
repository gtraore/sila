import { Injectable } from '@angular/core';
import { ActivatedRoute, Router } from '@angular/router';
import { Subscription } from 'rxjs';
import { map } from 'rxjs/operators/';
import { UserIdleService } from 'angular-user-idle'; 
import { StaffService } from './staff.service';
import { AuthorityEnum } from './auth.model';
import { UiPath } from '../pages/ui-path';
import * as moment from "moment";
import * as jwt_decode from "jwt-decode";

@Injectable({providedIn: 'root'})
export class AuthService {

    private _onTimeStartSubscription = new Subscription();
    private _onTimoutSubscription = new Subscription();
    private _accessTokenDecoded: any;

    constructor(
        private _router: Router,
        private _userIdleService: UserIdleService,
        private _staffService: StaffService) {
        this._userIdleService.startWatching();
        this._onTimeStartSubscription = this._userIdleService.onTimerStart().subscribe();
        this._onTimoutSubscription = this._userIdleService.onTimeout().subscribe(() => {
            if (this.getAccessToken() == undefined) {
                return;
            }
            this.signOut();
        });
    }

    ngOnDestroy() {
        this._onTimeStartSubscription.unsubscribe();
        this._onTimoutSubscription.unsubscribe();
    }

    public login(username: string, password: string, token: string, authority: AuthorityEnum) {
        switch (authority) {
            case AuthorityEnum.Staff: {
                return this._staffService.login(username, password, token)
                    .pipe(
                        map((authResult: any) => {
                            this._userIdleService.resetTimer();
                            return this._storeAuthResult(authResult);
                        })
                    );
            }
            default: {
                return this._staffService.login(username, password, token)
                    .pipe(
                        map((authResult: any) => {
                            this._userIdleService.resetTimer();
                            return this._storeAuthResult(authResult);
                        })
                    );
            }
        }
    }

    private _storeAuthResult(authResult: any) {
        if (authResult && authResult['accessToken']) {                
            sessionStorage.setItem("userId", authResult.id);
            sessionStorage.setItem("userName", authResult.name);
            sessionStorage.setItem("userFirstname", authResult.firstname);
            sessionStorage.setItem("userEmail", authResult.email);
            sessionStorage.setItem("accessToken", authResult.accessToken);
            sessionStorage.setItem("expirationTime", authResult.expirationTime);
            this._userIdleService.resetTimer();
        }
        return authResult;
    }

    public signOut(): void {
        this.navigateToLoginPage();
        sessionStorage.removeItem("userId");
        sessionStorage.removeItem("userName");
        sessionStorage.removeItem("userFirstname");
        sessionStorage.removeItem("userEmail");
        sessionStorage.removeItem("userPhotoPath");
        sessionStorage.removeItem("accessToken");
        sessionStorage.removeItem("expirationTime");
        sessionStorage.removeItem("parentFolder");
        sessionStorage.removeItem("actualFolderId");
        sessionStorage.removeItem("actualFolderName");
        sessionStorage.removeItem("parentFolder");
        sessionStorage.removeItem("actualFolderAccessMode");
        sessionStorage.removeItem("actualFolderPath");
        sessionStorage.removeItem("students-status");
        sessionStorage.removeItem("students-matricule");
        sessionStorage.removeItem("students-name");
        sessionStorage.removeItem("students-firstNames");
        sessionStorage.removeItem("students-birthDate");
        sessionStorage.removeItem("students-sex");
        sessionStorage.removeItem("students-birthCountry");
        sessionStorage.removeItem("students-nationality");
        sessionStorage.removeItem("students-level");
        sessionStorage.removeItem("students-currentClass");
        sessionStorage.removeItem("students-telephone");
        sessionStorage.removeItem("students-parent");
        sessionStorage.removeItem("students-canteen");
        sessionStorage.removeItem("students-discount");
        sessionStorage.removeItem("students-binational");
        sessionStorage.removeItem("students-national");
        sessionStorage.removeItem("students-UEmember");
        sessionStorage.removeItem("students-duration");
        sessionStorage.removeItem("students-pageSize");
        sessionStorage.removeItem("students-pageOffset");
        sessionStorage.removeItem("registration-status");
        sessionStorage.removeItem("registration-matricule");
        sessionStorage.removeItem("registration-name");
        sessionStorage.removeItem("registration-firstNames");
        sessionStorage.removeItem("registration-birthDate");
        sessionStorage.removeItem("registration-sex");
        sessionStorage.removeItem("registration-birthCountry");
        sessionStorage.removeItem("registration-nationality");
        sessionStorage.removeItem("registration-level");
        sessionStorage.removeItem("registration-currentClass");
        sessionStorage.removeItem("registration-telephone");
        sessionStorage.removeItem("registration-parent");
        sessionStorage.removeItem("registration-canteen");
        sessionStorage.removeItem("registration-discount");
        sessionStorage.removeItem("registration-binational");
        sessionStorage.removeItem("registration-national");
        sessionStorage.removeItem("registration-UEmember");
        sessionStorage.removeItem("registration-duration");
        sessionStorage.removeItem("registration-pageSize");
        sessionStorage.removeItem("registration-pageOffset");
        sessionStorage.removeItem("report-stateGroup");
        sessionStorage.removeItem("report-status");
        sessionStorage.removeItem("report-matricule");
        sessionStorage.removeItem("report-name");
        sessionStorage.removeItem("report-firstNames");
        sessionStorage.removeItem("report-birthDate");
        sessionStorage.removeItem("report-sex");
        sessionStorage.removeItem("report-birthCountry");
        sessionStorage.removeItem("report-nationality");
        sessionStorage.removeItem("report-level");
        sessionStorage.removeItem("report-currentClass");
        sessionStorage.removeItem("report-telephone");
        sessionStorage.removeItem("report-parent");
        sessionStorage.removeItem("report-canteen");
        sessionStorage.removeItem("report-discount");
        sessionStorage.removeItem("report-binational");
        sessionStorage.removeItem("report-national");
        sessionStorage.removeItem("report-UEmember");
        sessionStorage.removeItem("report-duration");
        sessionStorage.removeItem("report-pageSize");
        sessionStorage.removeItem("report-pageOffset");
        sessionStorage.removeItem("parents-name");
        sessionStorage.removeItem("parents-firstNames");
        sessionStorage.removeItem("parents-occupation");
        sessionStorage.removeItem("parents-address");
        sessionStorage.removeItem("parents-mobilePhone");
        sessionStorage.removeItem("parents-homePhone");
        sessionStorage.removeItem("parents-email");
        sessionStorage.removeItem("parents-nationality");
        sessionStorage.removeItem("parents-status");
        sessionStorage.removeItem("parents-pageSize");
        sessionStorage.removeItem("parents-pageOffset");

        this._accessTokenDecoded = null;
    }

    public navigateToLoginPage() {
        if (this.isUserTypeStaff()) {
            this._router.navigate([UiPath.staff.login]);
        }
    }

    public userSignedIn(): boolean {
        return this.getAccessToken() && moment().isBefore(this.getExpiration());
    }

    public getExpiration() {
        let expirationTime = +sessionStorage.getItem("expirationTime");
        let date = new Date(0); // The 0 here is the key, which sets the date to the epoch
        date.setUTCSeconds(expirationTime);
        return moment(date)
    }

    public getAccessToken() {
        return sessionStorage.getItem("accessToken");
    }

    public getUserId() {
        return sessionStorage.getItem("userId");
    }

    public getUserName() {
        return sessionStorage.getItem("userName");
    }

    public getUserFirstName() {
        return sessionStorage.getItem("userFirstname");
    }

    public getUserPhotoPath() {
        return sessionStorage.getItem("userPhotoPath");
    }

    public getUserEmail() {
        return sessionStorage.getItem("userEmail");
    }

    public getId() {
        return this.getAccessToken() ? this.getAccessTokenDecoded().id : null;
    }

    public getUserType() {
        return this.getAccessToken() ? this.getAccessTokenDecoded().userType : null;
    }

    public getUserAccess() {
        return this.getAccessToken() ? this.getAccessTokenDecoded().userAccess : null;
    }

    public getAccessTokenDecoded() {
        if (this._accessTokenDecoded) {
            return this._accessTokenDecoded;
        }
        return this.getAccessToken() ? jwt_decode(this.getAccessToken()) : null;
    }

    public isUserTypeStaff() {
        return this.getUserType() == 'staff';
    }
    
    public isManager() {
        return this.getUserType() == 'staff' && this.getUserAccess() == 'gerance';
    }
    
    public isAdministrator() {
        return this.getUserType() == 'staff' && this.getUserAccess() == 'administrateur';
    }

    public isFinancial() {
        return this.getUserType() == 'staff' && this.getUserAccess() == 'finance';
    }

    public isProviseur() {
        return this.getUserType() == 'staff' && this.getUserAccess() == 'proviseure';
    }

    public isPrimary() {
        return this.getUserType() == 'staff' && this.getUserAccess() == 'primaire';
    }

    public isSecondary() {
        return this.getUserType() == 'staff' && this.getUserAccess() == 'secondaire';
    }

    public isSystem() {
        return this.getUserType() == 'staff' && this.getUserAccess() == 'informatique';
    }

    public isNursing() {
        return this.getUserType() == 'staff' && this.getUserAccess() == 'infirmerie';
    }

    public isTeaching() {
        return this.getUserType() == 'staff' && this.getUserAccess() == 'enseignement';
    }
}
