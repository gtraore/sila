import { NgModule } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterModule } from '@angular/router';
import { FormsModule, ReactiveFormsModule } from '@angular/forms';
import { SharedModule } from '../../../shared/shared.module';
import { ProfileModule } from '../../common/profile/profile.module';
import { StaffProfileComponent } from './staff-profile.component';

export const routes = [
    { path: '', component: StaffProfileComponent, pathMatch: 'full' }
];

@NgModule({
    imports: [
        CommonModule,
        RouterModule.forChild(routes),
        FormsModule,
        ReactiveFormsModule,
        SharedModule,
        ProfileModule
    ],
    declarations: [
        StaffProfileComponent
    ]
})
export class StaffProfileModule {}
