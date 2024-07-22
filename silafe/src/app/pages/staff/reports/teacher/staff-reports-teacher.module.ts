import { NgModule } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterModule } from '@angular/router';
import { FormsModule, ReactiveFormsModule } from '@angular/forms';
import { SharedModule } from '../../../../shared/shared.module';
import { StaffReportsTeacherComponent } from './staff-reports-teacher.component';

export const routes = [
    { path: '', component: StaffReportsTeacherComponent, pathMatch: 'full' }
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
        StaffReportsTeacherComponent
    ]
})
export class StaffReportsTeacherModule {}
