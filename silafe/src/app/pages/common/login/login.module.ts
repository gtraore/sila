import { NgModule } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterModule } from '@angular/router';
import { FormsModule, ReactiveFormsModule } from '@angular/forms';
import { SharedModule } from '../../../shared/shared.module';
import { LoginComponent } from './login.component';

@NgModule({
    imports: [
        CommonModule,
        RouterModule,
        FormsModule, 
        ReactiveFormsModule,
        SharedModule
    ],
    exports: [
        LoginComponent
    ],
    declarations: [
        LoginComponent
    ]
})
export class LoginModule { }