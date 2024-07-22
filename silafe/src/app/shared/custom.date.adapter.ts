import { MomentDateAdapter } from '@angular/material-moment-adapter';
import { Moment } from 'moment';

export class CustomDateAdapter extends MomentDateAdapter {

    public dateFormat = 'DD/MM/YYYY';

    parse(value: any, parseFormat: string | string[]): Moment | null {
        let dateFormat: string | string[] = this.dateFormat || parseFormat;
        return super.parse(value, dateFormat);
    }

    format(date: Moment, displayFormat: string): string {
        let dateFormat: string | string[] = this.dateFormat || displayFormat;
        return super.format(date, dateFormat);
    }

}