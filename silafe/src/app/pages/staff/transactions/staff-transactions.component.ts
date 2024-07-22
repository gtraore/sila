import { 
    ChangeDetectionStrategy,
    ChangeDetectorRef,
    Component, 
    ViewChild, 
    ElementRef, 
    OnInit,
    ViewEncapsulation
} from '@angular/core';
import { FormGroup, FormBuilder, Validators} from '@angular/forms';
import { MatOption } from '@angular/material';
import { Store } from '@ngrx/store';
import { Observable, fromEvent } from 'rxjs';
import { combineLatest } from 'rxjs/observable/combineLatest';
import { debounceTime } from 'rxjs/operators/debounceTime';
import { distinctUntilChanged } from 'rxjs/operators/distinctUntilChanged';
import { startWith } from 'rxjs/operators/startWith';
import { StaffService } from '../../../services/';
import { AuthService } from '../../../services/auth.service';
import { ReferenceDataService } from '../../../services/reference-data.service';
import { MessageService } from '../../../services/message.service';
import { ShowLoading, HideLoading } from '../../../store/actions';
import { Student, StudentStatus, StudentSex, Cost, AcademicYear, Transaction, GetDisplayNameOfCostType, GetDisplayNameOfTransactionMode, GetPaymentTypeList } from '../../../models/sila.model';
import { BaseTableComponent } from '../../common/base-table.component';
import { isNormalFloating } from '../../../theme/utils/app-validators';
import { DialogService, SeverityEnum } from '../../dialog/dialog.service';
import { WaitingSpinComponent } from '../../../shared/waitingspinner/waitingspin.component';
import * as moment from 'moment';

@Component({
    selector: 'staff-transactions',
    templateUrl: './staff-transactions.component.html',
    encapsulation: ViewEncapsulation.None,
    changeDetection: ChangeDetectionStrategy.OnPush
})
export class StaffTransactionsComponent extends BaseTableComponent implements OnInit {

    @ViewChild('allSelected') allSelected: MatOption;
    @ViewChild('matricule') matricule: ElementRef;
    @ViewChild('name') name: ElementRef;
    @ViewChild('firstNames') firstNames: ElementRef;
    @ViewChild('birthDate') birthDate: ElementRef;

    public form: FormGroup;
    public title: string;
    public selectedAcademicYear: string;
    public countries: Array<any>;
    public levels: Array<any>;
    public classes: Array<any>;
    public academicYears: Array<AcademicYear>;
    public cashingProcess: boolean;    
    public refundProcess: boolean;
    public studentSelected: boolean;
    public costSelected: boolean;
    public studentForm: FormGroup;
    public costForm: FormGroup;
    public amountForm: FormGroup;
    public selectedTransactions: Array<Transaction>;
    public costsList: Array<Cost>;
    public transactionsList: Array<Transaction>;
    public paymentTypeList: Array<string>;
    public selectedStudent: Student;
    public selectedCosts: Array<Cost>;
    public selectedCostIds: Array<string>;
    public isAdmin : boolean = false;
    public canUseCredit : boolean = false;
    public loading : boolean = false;
    public subtotal :number = 0;
    private spinner: WaitingSpinComponent;
    
    public sexList = [
        {code: StudentSex.All, name: 'Tous les sexes'},
        {code: StudentSex.Male, name: 'Masculin'},
        {code: StudentSex.Female, name: 'Féminin'}
    ];

    public statusList = [
        {code: StudentStatus.All, name: 'Tous les statuts'},
        {code: StudentStatus.ToInscribe, name: 'À inscrire'},
        {code: StudentStatus.Inscribed, name: 'Inscrit'},
        {code: StudentStatus.ToReInscribe, name: 'À réinscrire'},
        {code: StudentStatus.InInscription, name: 'En inscription'},
        {code: StudentStatus.Uninscribe, name: 'Désinscrit'}
    ];

    constructor(
        protected _formBuilder: FormBuilder,
        protected _cd: ChangeDetectorRef,
        protected _store: Store<any>,
        private _staffService: StaffService,
        private _authService: AuthService,
        private _referenceDataService: ReferenceDataService,
        private _messageService: MessageService,
        private _dialogService: DialogService) {
            super(_formBuilder, _cd);
            this.spinner = new WaitingSpinComponent();
            this.title = "Transactions";
            this.form = this._formBuilder.group({
                academicYear: null
            });
            this.studentForm = this._formBuilder.group({
                students: null
            });
            
            this.costForm = this._formBuilder.group({
                costs: null
            });
            
            this.amountForm = this._formBuilder.group({
                amount: [null, Validators.compose([Validators.required, Validators.pattern("^[0-9]*$")])],
                paymentType: [null, Validators.required],
                externalReference: [null, Validators.required],
                referenceDate: [null, Validators.required]
            });
            this.subtotal = 0;
            this.selectedCosts = new Array<Cost>();
            this.selectedCostIds = new Array<string>();
            this.goToProcess({index : 0});
            this.paymentTypeList = GetPaymentTypeList();
        }

    ngOnInit() {
        if(this._authService.isManager() || this._authService.isAdministrator() || this._authService.isSystem()){
          this.isAdmin = true;
        }
        this._referenceDataService.fetchCountriesList(data => {
            this.countries = data;
            this.countries.splice(0, 0, {code: 'all', name: this._messageService.get('ALL_COUNTRIES')});
        });
        this._staffService.getAcademicYears()
        .subscribe((data : any) => {
            this.academicYears = data;                          
        });
        this._staffService.getLevels().subscribe((data: any) => {
            this.levels = data;
            this.levels.splice(0, 0, {id: 'all', name: this._messageService.get('ALL_LEVELS')});
        });
        this._staffService.getClassesForSelection().subscribe((data: any) => {
            this.classes = data;
            this.classes.forEach(item => {
                item.name = item.fullName;
            });
            this.classes.splice(0, 0, {id: 'all', name: this._messageService.get('ALL_CLASSES')});
        });
		
        combineLatest(
            fromEvent(this.matricule.nativeElement,'keyup').pipe(debounceTime(800), distinctUntilChanged(), startWith(null)),
            fromEvent(this.name.nativeElement,'keyup').pipe(debounceTime(800), distinctUntilChanged(), startWith(null)),
            fromEvent(this.firstNames.nativeElement,'keyup').pipe(debounceTime(800), distinctUntilChanged(), startWith(null)),
            fromEvent(this.birthDate.nativeElement,'keyup').pipe(debounceTime(800), distinctUntilChanged(), startWith(null)),
            this.searchForm.get('sex').valueChanges.pipe(startWith(null)),
            this.searchForm.get('birthCountry').valueChanges.pipe(startWith(null)),
            this.searchForm.get('nationality').valueChanges.pipe(startWith(null)),
            this.searchForm.get('level').valueChanges.pipe(startWith(null)),
            this.searchForm.get('currentClass').valueChanges.pipe(startWith(null)),
            this.searchForm.get('status').valueChanges.pipe(startWith(null))
        )
        .subscribe((
            [
                eventMatricule,
                eventName,
                eventFirstNames,
                eventBirthDate,
                sex,
                birthCountry,
                nationality,
                level,
                currentClass,
                status
            ]) => {
            this.searchForm.patchValue({
                matricule: eventMatricule ? eventMatricule['target'].value : null,
                name: eventName ? eventName['target'].value : null,
                firstNames: eventFirstNames ? eventFirstNames['target'].value : null,
                birthDate: eventBirthDate ? eventBirthDate['target'].value : null, 
                sex,
                birthCountry, 
                nationality,
                level, 
                currentClass,
                status
            }, {emitEvent: false});
            this.onChangePage({pageSize: null, offset: null});
        });
    }

    protected _createSearchForm() {
        this.searchForm = this._formBuilder.group({
            matricule: null,
            name: null,
            firstNames: null,
            birthDate: null,
            sex: null,
            birthCountry: null,
            nationality: null,
            level: null,
            currentClass: null,
            status: null
        });
    }

    protected _search(criteria: any): Observable<any> {
        this.studentForm.controls['students'].setValue(null);
        this._iniFields();
        this._setCriteriaEmptyWhenSelectAll(criteria);
        return this._staffService.getStudentsListFiltered(criteria);
    }

    protected _count(criteria: any): Observable<any> {
        this._setCriteriaEmptyWhenSelectAll(criteria);
        return this._staffService.getStudentsNumberFiltered(criteria); 
    }

    private _setCriteriaEmptyWhenSelectAll(criteria: any) {
        if (criteria.status == StudentStatus.All) {
            criteria.status = null;
        }
        if (criteria.sex == StudentSex.All) {
            criteria.sex = null;
        }
        if (criteria.birthCountry == 'Tous les pays') {
            criteria.birthCountry = null;
        }
        if (criteria.nationality == 'Tous les pays') {
            criteria.nationality = null;
        }
        if (criteria.level == 'all') {
            criteria.level = null;
        }
        if (criteria.currentClass == 'all') {
            criteria.currentClass = null;
        }
    }

    public goToProcess(event: any): void {
        this.cashingProcess = false;
        this.refundProcess = false;

        if(event.index == 0){
            this.cashingProcess = true;
        }
        else if(event.index == 1){
            this.refundProcess = true;
        }
    }

    public onStudentSelected(){
        this._iniFields();

        let selectedStudentId = this.studentForm.controls['students'].value;
        if(selectedStudentId){
            this._staffService.getStudent(selectedStudentId)
            .subscribe((data : any) =>{
                this.selectedStudent = data;
                if(+this.selectedStudent.debit > 0 && +this.selectedStudent.credit > 0){
                    this.canUseCredit = true;
                }
                else{
                    this.canUseCredit = false;
                }
                this._staffService.getStudentTransactions(selectedStudentId, this.selectedAcademicYear).subscribe((data: any) => {
                    this.transactionsList = data;
                    this.studentSelected = true;
                    this._cd.markForCheck();
                });
                this._cd.markForCheck();
            });
            this._staffService.getStudentCosts(selectedStudentId, this.selectedAcademicYear).subscribe((data: any) => {
                this.costsList = data;
                this._cd.markForCheck();
            });
        }
    }

    private _iniFields(){
        this.costForm.controls['costs'].setValue(null);
        this.studentSelected = false;
        this.costSelected = false;
        this.transactionsList = [];
        this.selectedTransactions = [];
        this.costsList = [];
        this.subtotal = 0;
        this.selectedCosts = [];
        this.selectedCostIds = [];
    }
    
    public onCostsSelected(){
      this.costSelected = false;
      this.subtotal = 0;
      this.selectedCosts = new Array<Cost>();
      this.selectedCostIds = new Array<string>();
      
      if(this.costForm.controls['costs'].value && this.costForm.controls['costs'].value.length > 0){
          this.getCostsForStudent();
      }
    }

    async getCostsForStudent() {
        for (let costId of this.costForm.controls['costs'].value) {
            if(costId != "0"){
                await this._staffService.getCostForStudent(costId, this.selectedStudent.id)
                .subscribe((data : any) =>{
                    if(!this.selectedCostIds.includes(costId)){
                        this.selectedCostIds.push(costId);
                        this.selectedCosts.push(data);
                        this.subtotal += +data.debit;
                    }
                });
            }
        }
        this.costSelected = true;
    }

    public togglePerOneFraisOptions(all){
        if (this.allSelected.selected) {  
            this.allSelected.deselect();
            this.onCostsSelected();
            return false;
        }
        if(this.costForm.controls['costs'].value.length==this.costsList.length)
            this.allSelected.select();
        this.onCostsSelected();
    }
    
    public toggleAllFraisOptionsSelection(){
      if (this.allSelected.selected) {
        this.costForm.controls['costs']
          .patchValue([...this.costsList.map(item => item.id), 0]);
          this.onCostsSelected();
      } else {
        this.costSelected = false;
        this.subtotal = 0;
        this.selectedCosts = new Array<Cost>();
        this.selectedCostIds = new Array<string>();
        this.costForm.controls['costs'].patchValue([]);
      }
    }

    public clearAllBills(){
        this._staffService.clearAllBills()
        .subscribe((data : any) =>{
            if (data && data['message']) {
                this._dialogService.openInfoDialog({
                    severity: SeverityEnum.ERROR, 
                    message: data['message']
                });
            } else{
                this._dialogService.openInfoDialog({
                    severity: SeverityEnum.INFO, 
                    message: 'Factures réglées avec succès' 
                });
            }
        });
    }

    public saveCashings(){
        if(!this.loading && this._validateNewTransactionEntries(false)){
            let selectedStudentId = this.studentForm.controls['students'].value;
            let amount = this.amountForm.controls['amount'].value;
            let paymentType = "";
            let externalReference = "";
            let referenceDate = "";
            
            if(this.amountForm.controls['paymentType'].value){
                paymentType = this.amountForm.controls['paymentType'].value;
            }
            
            if(this.amountForm.controls['externalReference'].value){
                externalReference = this.amountForm.controls['externalReference'].value;
            }
            
            if(this.amountForm.controls['referenceDate'].value){
                referenceDate = moment(this.amountForm.controls['referenceDate'].value).format('DD/MM/YYYY');
            }
            
            let costList = "";
            this.selectedCostIds.forEach((costId, index) => {
                costList += costId + ";";
            });
            this.spinner.startWaitingSpinner();
            this.loading = true;
            this._staffService.saveCashings(selectedStudentId, costList, amount, paymentType, externalReference, referenceDate, this.selectedAcademicYear)
            .subscribe((data : any) =>{
                this._completeTransaction(data, 'Encaissement éffectué avec succès');
            }).add(() => this.spinner.stopWaitingSpinner());
        }
    }
    
    public saveRefund(){
        if(!this.loading && this._validateNewTransactionEntries(true)){
            let selectedStudentId = this.studentForm.controls['students'].value;
            let amount = this.amountForm.controls['amount'].value;

            this.loading = true;
            this._staffService.saveRefund(selectedStudentId, this.selectedCosts[0].billId, amount, this.selectedAcademicYear)
            .subscribe((data : any) =>{
                this._completeTransaction(data, 'Remboursement éffectué avec succès');
            });
        }
    }

    private _completeTransaction(data : any, successMessage : string){
        if(data && data[0] && data[0].message){
            this._dialogService.openInfoDialog({
                severity: SeverityEnum.ERROR, 
                message: data[0].message
            });
            this.loading = false;
        } else{
            this.transactionsList = data;
            this._dialogService.openInfoDialog({
                severity: SeverityEnum.INFO, 
                message: successMessage
            });
            this._staffService.getStudent(this.selectedStudent.id)
            .subscribe((data : any) =>{
                this.selectedStudent = data;
                if(+this.selectedStudent.debit > 0 && +this.selectedStudent.credit > 0){
                    this.canUseCredit = true;
                }
                else{
                    this.canUseCredit = false;
                }
                this._cd.markForCheck();
            });
            this.onCostsSelected();
            this.loading = false;
            this._cd.markForCheck();
        }
    }

    public updateTransactions(){
        if(this.selectedTransactions.length == 0){
            this._dialogService.openInfoDialog({
                severity: SeverityEnum.ERROR, 
                message: 'Veuillez sélectionner au moins une transaction à modifier' 
            });
            return;
        }
        if(this.selectedTransactions.length > 1){
            this._dialogService.openInfoDialog({
                severity: SeverityEnum.ERROR, 
                message: 'Veuillez sélectionner une seule transaction à modifier' 
            });
            return;
        }
        if(this._validateExistingTransactionEntries()){
            this.selectedTransactions.forEach(transaction => {
                if (transaction.type == "Encaissement") {
                    this._staffService.updateTransactionCashing(transaction.id, transaction.amount, transaction.paymentType, transaction.externalReference, transaction.referenceDate)
                    .subscribe((data : any) =>{
                        if (data && data['message']) {
                            this._completeTransactionUpdate(false, data['message']);
                        } else {
                            this._completeTransactionUpdate(true, null);
                        }
                    });
                }
                else if (transaction.type == "Remboursement") {
                    this._staffService.updateRefund(transaction.id, transaction.amount)
                    .subscribe((data : any) =>{
                        if (data && data['message']) {
                            this._completeTransactionUpdate(false, data['message']);
                        } else {
                            this._completeTransactionUpdate(true, null);
                        }
                    });
                }
            });
        }
    }

    public useCredits(){
        this._staffService.useCredits(this.selectedStudent.id)
        .subscribe((data : any) =>{
            if(data && data[0] && data[0].message){
                this._dialogService.openInfoDialog({
                    severity: SeverityEnum.ERROR, 
                    message: data[0].message
                });
            } else{
                this.selectedStudent = data;
                if(+this.selectedStudent.debit > 0 && +this.selectedStudent.credit > 0){
                    this.canUseCredit = true;
                }
                else{
                    this.canUseCredit = false;
                }
                this._dialogService.openInfoDialog({
                    severity: SeverityEnum.INFO, 
                    message: 'Crédits répartis avec succès' 
                });
                this._cd.markForCheck();
            }
            this.onCostsSelected();
            this._cd.markForCheck();
        });
    }

    private _completeTransactionUpdate(success : boolean, instructions: string){
        if(success){
            this._dialogService.openInfoDialog({
                severity: SeverityEnum.INFO, 
                message: 'Modifications éffectuées avec succès' 
            });
        }
        else{
            this._dialogService.openInfoDialog({
                severity: SeverityEnum.ERROR, 
                message: instructions
            });
        }
                    
        this._staffService.getStudent(this.selectedStudent.id)
        .subscribe((data : any) =>{
            this.selectedStudent = data;
            if(+this.selectedStudent.debit > 0 && +this.selectedStudent.credit > 0){
                this.canUseCredit = true;
            }
            else{
                this.canUseCredit = false;
            }
            this._cd.markForCheck();
        });
        this.onCostsSelected();
        this._cd.markForCheck();
    }

    private _validateNewTransactionEntries(isRefund : boolean): boolean {
        let isValid = true;
        let selectedStudentId = this.studentForm.controls['students'].value;
        if(!selectedStudentId){
            this._dialogService.openInfoDialog({
                severity: SeverityEnum.ERROR, 
                message: 'Veuillez sélectionner un élève' 
            });
            isValid = false;
            return isValid;
        }

        if(this.selectedCosts.length == 0){
            this._dialogService.openInfoDialog({
                severity: SeverityEnum.ERROR, 
                message: 'Veuillez sélectionner au moins un frais' 
            });
            isValid = false;
            return isValid;
        }

        if(isRefund && this.selectedCosts.length != 1){
            this._dialogService.openInfoDialog({
                severity: SeverityEnum.ERROR, 
                message: 'Veuillez sélectionner un seul frais pour le remboursement' 
            });
            isValid = false;
            return isValid;
        }

        if(isRefund && this.selectedCosts[0] && (this.selectedCosts[0].type == 'inscription' || this.selectedCosts[0].type == 'reinscription')){
            this._dialogService.openInfoDialog({
                severity: SeverityEnum.ERROR, 
                message: "Les frais d'inscription et de réinscription ne peuvent pas être remboursés"
            });
            isValid = false;
            return isValid;
        }

        if (!this.amountForm.valid) {
            this._dialogService.openInfoDialog({
                severity: SeverityEnum.ERROR, 
                message: 'Veuillez vérifier les informations sur le paiement saisies' 
            });
            isValid = false;
            return isValid;
        }
        else{
            let amount = this.amountForm.controls['amount'].value;
            if(this.subtotal != amount){
                this._dialogService.openInfoDialog({
                    severity: SeverityEnum.ERROR, 
                    message: 'Le montant saisi doit être égal à la somme des frais sélectionnés' 
                });
                isValid = false;
                return isValid;
            }
        }
        return isValid;
    }

    private _validateExistingTransactionEntries(): boolean {
        let isValid = true;
        this.selectedTransactions.forEach(transaction => {
            if (!transaction.amount || !transaction.paymentType || !transaction.externalReference || !transaction.referenceDate || !isNormalFloating(transaction.amount)) {
                isValid = false;
                return;
            }
        });
        if (!isValid) {
            this._dialogService.openInfoDialog({
                severity: SeverityEnum.ERROR, 
                message: 'Veuillez vérifier les informations sur le paiement saisies' 
            });
        }
        return isValid;
    }

    public toCostTypeName(costType) {
        return GetDisplayNameOfCostType(costType);
    }

    public toTransactionMode(transactionMode) {
        return GetDisplayNameOfTransactionMode(transactionMode);
    }

    public onAcademicYearSelected() : void {
	    this.selectedAcademicYear = this.form.controls['academicYear'].value;
        let selectedStudentId = this.studentForm.controls['students'].value;

        if(selectedStudentId){
            this._staffService.getStudentTransactions(selectedStudentId, this.selectedAcademicYear).subscribe((data: any) => {
                this.transactionsList = data;
                this._cd.markForCheck();
            });
            
            this._staffService.getStudentCosts(selectedStudentId, this.selectedAcademicYear).subscribe((data: any) => {
                this.costsList = data;
                this._cd.markForCheck();
            });
        }
        
        this._staffService.getClassesForSelection(this.selectedAcademicYear).subscribe((data: any) => {
            this.classes = data;
            this.classes.forEach(item => {
                item.name = item.fullName;
            });
            this.classes.splice(0, 0, {id: 'all', name: this._messageService.get('ALL_CLASSES')});
        });
    }
}
