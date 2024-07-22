import { NgModule } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterModule } from '@angular/router';
import { FormsModule, ReactiveFormsModule } from '@angular/forms';
import { SharedModule } from '../../../shared/shared.module';
import { StaffAcademicYearsComponent } from './staff-academic-years.component';
import { StaffAcademicYearComponent } from './staff-academic-year.component';

export const routes = [
    { path: '', component: StaffAcademicYearsComponent, pathMatch: 'full' },
    { path: 'new', component: StaffAcademicYearComponent, data: { breadcrumb: 'Nouvelle' }    },
    { path: 'view/:id', component: StaffAcademicYearComponent, data: { breadcrumb: 'Consultation' }    }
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
        StaffAcademicYearsComponent,
        StaffAcademicYearComponent,
    ]
})
export class StaffAcademicYearsModule {}
