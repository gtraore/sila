import { Injectable } from '@angular/core';


@Injectable({providedIn: 'root'})
export class MessageService {
    
    private _data = {
        ALL_COUNTRIES: 'Tous les pays',
        ALL_SECTIONS: 'Toutes les sections',
        ALL_LEVELS: 'Tous les niveaux',
        ALL_CLASSES: 'Toutes les classes',
        ALL_COSTS: 'Tous les frais',
        ALL_TEACHERS: 'Tous les professeurs',
        ALL_YEARS: 'Toutes les années',
        ALL_PARENTS: 'Tous les parents'
    }

    constructor() {}

    public get(key: string) {
        return this._data[key];
    }

}