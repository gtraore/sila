import { NgModule } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterModule } from '@angular/router';
import { FormsModule, ReactiveFormsModule } from '@angular/forms';
import { SharedModule } from '../../../shared/shared.module';
import { LoginModule } from '../../common/login/login.module';
import { StaffLoginComponent } from './staff-login.component';
import { AuthService } from '../../../services/';

export const routes = [
    { path: '', component: StaffLoginComponent, pathMatch: 'full' }
];

@NgModule({
    imports: [
        CommonModule,
        RouterModule.forChild(routes),
        FormsModule, 
        ReactiveFormsModule,
        SharedModule,
        LoginModule
    ],
    declarations: [
        StaffLoginComponent
    ],
    providers: [
        AuthService,
    ]

})
export class StaffLoginModule { }