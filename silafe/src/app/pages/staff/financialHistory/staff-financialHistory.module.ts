import { NgModule } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterModule } from '@angular/router';
import { FormsModule, ReactiveFormsModule } from '@angular/forms';
import { SharedModule } from '../../../shared/shared.module';
import { StaffFinancialHistoryComponent } from './staff-financialHistory.component';
import { StaffStudentFinanceComponent } from './staff-studentFinance.component';

export const routes = [
    { path: '', component: StaffFinancialHistoryComponent, pathMatch: 'full' },
    { path: 'view/:id', component: StaffStudentFinanceComponent, data: { breadcrumb: 'Consultation' }    }
];

@NgModule({
    imports: [
        CommonModule,
        RouterModule.forChild(routes),
        FormsModule,
        ReactiveFormsModule,
        SharedModule
    ],
    declarations: [
        StaffFinancialHistoryComponent,
		StaffStudentFinanceComponent
    ]
})
export class StaffFinancialHistoryModule {}
