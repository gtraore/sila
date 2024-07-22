import { 
    ChangeDetectionStrategy,
    Component, 
    Input, 
    Output, 
    EventEmitter, 
    ViewChild, 
    ViewEncapsulation 
} from '@angular/core';
import { DatatableComponent } from '@swimlane/ngx-datatable';
import { ActivatedRoute, Router } from '@angular/router';
import { StaffUser, GetDisplayNameOfUserAccess } from '../../../models/sila.model';
import { UiPath } from '../../ui-path';

export interface SelectedTabChangeEvent {
    index: number;
}

@Component({
    selector: 'app-users',
    templateUrl: './users.component.html',
    encapsulation: ViewEncapsulation.None,
    changeDetection: ChangeDetectionStrategy.OnPush
})
export class UsersComponent {
    
    @Input() loading: boolean;
    get users(): Array<StaffUser> {
        return this._users;
    }
    @Input()
    set users(value: Array<StaffUser>) {
        this._updateTable(value);
    }
    @Output() onSelectedTabChange = new EventEmitter<SelectedTabChangeEvent>();
    @ViewChild(DatatableComponent) table: DatatableComponent;
    private _users : Array<StaffUser>;
    editing = {};
    rows = [];
    temp = [];
    selected = [];
    reorderable: boolean = true;

    constructor(public router: Router, public route: ActivatedRoute) {

    }

    loadData(event: any) {
        this.onSelectedTabChange.emit({index: event.index});
    }

    private _updateTable(data : any) {
        if (data) {
            this._users = data;
            this.temp = [...this._users];
            this.rows = this._users;
        }
    }

    updateFilter(event) {
        const val = event.target.value.toLowerCase();
        const temp = this.temp.filter(function(d) {
            return d.name.toLowerCase().indexOf(val) !== -1 || !val;
        });
        this.rows = temp;
        this.table.offset = 0;
    }

    updateValue(event, cell, rowIndex) {
        this.editing[rowIndex + '-' + cell] = false;
        this.rows[rowIndex][cell] = event.target.value;
        this.rows = [...this.rows];
    }
    
    onSelect({ selected }) {
        this.selected.splice(0, this.selected.length);
        this.selected.push(...selected);
    }
    
    open(selectedRow) {
        this.router.navigate([`view/${selectedRow.id}`], {relativeTo: this.route});
    }

    newUser() {
        this.router.navigate([`new`], {relativeTo: this.route});
    }

    public toUserAccessName(userAccess) {
        return GetDisplayNameOfUserAccess(userAccess);
    }
}
