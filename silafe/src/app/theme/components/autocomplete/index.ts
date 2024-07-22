import { NgModule } from '@angular/core';
import { CommonModule } from '@angular/common';
import { FormsModule, ReactiveFormsModule } from '@angular/forms';
import { MatIconModule, MatInputModule, MatChipsModule, MatAutocompleteModule } from '@angular/material';
import { AutoCompleteComponent } from './autocomplete.component';
export * from "./autocomplete.component";

@NgModule({
    imports: [
        CommonModule,
        FormsModule,
        ReactiveFormsModule,
        MatIconModule,
        MatInputModule,
        MatChipsModule,
        MatAutocompleteModule,
    ],
    declarations: [
        AutoCompleteComponent,
    ],
    exports: [
        AutoCompleteComponent,
    ],
})
export class AutoCompleteModule {

}