import { Injectable } from '@angular/core';

@Injectable({
    providedIn: 'root'
})
export class ReferenceDataService {

    public fetchCountriesList(onLoadFunction): void {
        const req = new XMLHttpRequest();
        req.open('GET', 'assets/data/countries.json', true);
        req.onload = () => onLoadFunction(JSON.parse(req.response));
        req.send();
    }
}