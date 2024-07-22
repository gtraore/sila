import { Injectable } from '@angular/core';
import { CanActivate, Router, ActivatedRouteSnapshot } from '@angular/router';
import { AuthService } from './auth.service';

@Injectable({providedIn: 'root'})
export class AuthRoleGuardService implements CanActivate {

    constructor(private _router: Router, private _authService: AuthService) {

    }

    canActivate(route: ActivatedRouteSnapshot) {
        if  (!this._authService.userSignedIn() || !this._userHasAnyRole(route.data.expectedRoles)) {
            this._authService.navigateToLoginPage();
            return false;
        }
        return true;
    }

    private _userHasAnyRole(expectedRoles: Array<string>): boolean {
        if (!expectedRoles) {
            return true;
        }

        for (let expectedRole of expectedRoles) {
            if (this._authService.getUserType() == expectedRole ||
                this._authService.getUserAccess() == expectedRole) {
                return true;
            }
  
        }
        return false;
    }

}