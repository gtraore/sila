import { NgModule } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterModule } from '@angular/router';
import { FormsModule, ReactiveFormsModule } from '@angular/forms';
import { NgxChartsModule } from '@swimlane/ngx-charts';
import { SharedModule } from '../../../shared/shared.module';
import { StaffFinancialStateComponent } from './staff-financialState.component';

export const routes = [
    { path: '', component: StaffFinancialStateComponent, pathMatch: 'full' }
];

@NgModule({
    imports: [
        CommonModule,
        RouterModule.forChild(routes),
        FormsModule,
        ReactiveFormsModule,
        NgxChartsModule,
        SharedModule
    ],
    declarations: [
        StaffFinancialStateComponent
    ]
})
export class StaffFinancialStateModule {}
