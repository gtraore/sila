import { ErrorHandler, Injectable, Injector, NgZone } from '@angular/core';
import { HttpErrorResponse } from '@angular/common/http';
import { FormGroup } from '@angular/forms';
import { Router } from '@angular/router';
import { Observable } from 'rxjs';

@Injectable()
export class GlobalErrorsHandler implements ErrorHandler {

    // Because the GlobalErrorsHandler is created before the providers, we’ll have to use the Injector to get them.
    constructor(private _injector: Injector, private _zone: NgZone) {

    }

    handleError(error: Error | HttpErrorResponse) {
        const router = this._injector.get(Router);
        
        console.log(error);

        if (error instanceof HttpErrorResponse) {      
            // Server error happened      
            if (!navigator.onLine) {
                // No Internet connection TODO
                return;
            }

            if (error.status === 401) {
                return this._zone.run(() => router.navigate(['/login']));
            }

            if (error.status === 404) {
                return this._zone.run(() => router.navigate(['/pagenotfound']));
            }
            
        } 

        this._zone.run(() => router.navigate(['/error']));
    }
}