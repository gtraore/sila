import { ChangeDetectorRef } from '@angular/core';
import { FormBuilder, FormGroup } from '@angular/forms';
import { Observable } from 'rxjs';
import { takeUntil } from 'rxjs/operators/';
import { BaseReactiveComponent } from './base-reactive.component';

export abstract class BaseTableComponent extends BaseReactiveComponent {

    public total: number;
    public pageSize: number = 10;
    public pageOffset: number = 0;
    public pageRows = [];
    public searchForm: FormGroup;
    public loadingIndicator: boolean = true;

    constructor(protected _formBuilder: FormBuilder, protected _cd: ChangeDetectorRef) {
        super();
        this._createSearchForm();
    }

    // This method is to be overriden by the sub-class to build search form
    protected _createSearchForm() {
        this.searchForm = this._formBuilder.group({});
    }

    public onChangePage(pageInfo: {pageSize?: number, offset?: number}): void {
        //this._store.dispatch(showLoading());
        this.loadingIndicator = true;
        this.pageSize = pageInfo.pageSize;
        this.pageOffset = pageInfo.offset;
        this.pageRows = [];

        let criteria = Object.assign({}, this.searchForm.value, {
            pageSize: this.pageSize,
            pageOffset: this.pageOffset,
        }, this._sortBy());
        this._count(this.searchForm.value).pipe(takeUntil(this.ngDestroyed$)).subscribe(data => {
            this.total = data['total'];
            this._cd.markForCheck();
        });
        this._search(criteria).pipe(takeUntil(this.ngDestroyed$)).subscribe(data => {
            this.pageRows = data;
            this.loadingIndicator = false;
        }).add(() => {
            //this._store.dispatch(hideLoading());
            this._cd.markForCheck();
        });
    }

    // This method is to be overriden by the sub-class to fetch data
    protected abstract _search(criteria: any): Observable<any>;

    // This method is to be overriden by the sub-class to fetch data
    protected abstract _count(criteria: any): Observable<any>;

    // This method is to be overriden by the sub-class to provide Sorting
    protected _sortBy(): any {
        return null;
    }
}