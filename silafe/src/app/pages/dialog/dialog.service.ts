import { Injectable, Provider, SkipSelf, Optional } from '@angular/core';
import { MatDialog, MatDialogRef, MatDialogConfig } from '@angular/material/dialog';
import { InfoDialog } from './info.dialog';
import { ConfirmDialog } from './confirm.dialog';
import { ConfirmPasswordDialog } from './confirm-password.dialog';
import { SimilarityDialog } from './similarity.dialog';
import { SingleInputTextDialog } from './single-input-text.dialog';
import { ModifyPasswordDialog } from './modify-password.dialog';
import { ParentRelationDialog } from './parent-relation.dialog';
import { NewParentRelationDialog } from './new-parent-relation.dialog';
import { ScolarityDialog } from './scolarity.dialog';
import { ImportTypeDialog } from './import-type.dialog';
import { MassInscriptionDialog } from './mass-inscription.dialog';
import { ExportStudentDialog } from './export-student.dialog';
import { ExportParentDialog } from './export-parent.dialog';
import { ExportClasseDialog } from './export-classe.dialog';
import { ExportTeacherDialog } from './export-teacher.dialog';
import { ExportFinanceDialog } from './export-finance.dialog';
import { ExportCashingDialog } from './export-cashing.dialog';
import { FactureDialog } from './facture.dialog';
import { RecuDialog } from './recu.dialog';
import { Parent, Student } from '../../models/sila.model'

export enum SeverityEnum {
    INFO = 'Info',
    WARN = 'Warn', 
    ERROR = 'Error'
}

export interface DialogConfig extends MatDialogConfig {
    title?: string;
    message?: string;
}

export interface InfoDialogConfig extends DialogConfig {
    severity: SeverityEnum;
}

export interface ConfirmDialogConfig extends DialogConfig {
    confirmBtnText?: string;
    cancelBtnText?: string;
}

export interface SimilarityDialogConfig extends ConfirmDialogConfig {
    list?: Array<any>;
}

export interface SingleInputTextDialogConfig extends ConfirmDialogConfig {
    input?: any;
    additionalMessage?: string;
}

export interface ParentRelationDialogConfig extends ConfirmDialogConfig {
    title: string;
    parentId?: string;
    studentId?: string;
    parents?: Array<Parent>;
    students?: Array<Student>;
}

export interface NewParentRelationDialogConfig extends ConfirmDialogConfig {
    title: string;
    studentId?: string;
}

export interface ScolarityDialogConfig extends ConfirmDialogConfig {
    
}

export interface ImportTypeDialogConfig extends ConfirmDialogConfig {
    title: string;
    typeList: string;
}

export interface MassInscriptionDialogConfig extends ConfirmDialogConfig {
    title: string;
}

export interface ExportStudentDialogConfig extends ConfirmDialogConfig {
    title: string;
}

export interface ExportParentDialogConfig extends ConfirmDialogConfig {
    title: string;
}

export interface ExportClasseDialogConfig extends ConfirmDialogConfig {
    title: string;
}

export interface ExportTeacherDialogConfig extends ConfirmDialogConfig {
    title: string;
}

export interface ExportFinanceDialogConfig extends ConfirmDialogConfig {
    title: string;
}

export interface ExportCashingDialogConfig extends ConfirmDialogConfig {
    title: string;
}

export interface FactureDialogConfig extends ConfirmDialogConfig {
    title: string;
}

export interface RecuDialogConfig extends ConfirmDialogConfig {
    title: string;
}

@Injectable({providedIn: 'root'})
export class DialogService {

    constructor(private _matDialog: MatDialog) {
    }

    public openInfoDialog(config: InfoDialogConfig): MatDialogRef<InfoDialog> {
        let dialogConfig: MatDialogConfig = this._createConfig(config);
        dialogConfig.width = '380px';
        dialogConfig.panelClass = config.severity;
        dialogConfig.data = {
            title: this.isInfo(config.severity) ? 'Message d\'information' :
                    this.isWarn(config.severity) ? 'Attention' : 'Message d\'erreur',
            message: config.message
        };

        return this._matDialog.open(InfoDialog, dialogConfig);
    }

    public openConfirmDialog(config: ConfirmDialogConfig): MatDialogRef<ConfirmDialog> {
        let dialogConfig: MatDialogConfig = this._createConfig(config);
        dialogConfig.panelClass = SeverityEnum.WARN;
        dialogConfig.data = {
            title: config.title, 
            message: config.message,
            confirmBtnText: config.confirmBtnText,
            cancelBtnText: config.cancelBtnText,
        };

        return this._matDialog.open(ConfirmDialog, dialogConfig);
    }

    public openConfirmPasswordDialog(config: ConfirmDialogConfig): MatDialogRef<ConfirmPasswordDialog> {
        let dialogConfig: MatDialogConfig = this._createConfig(config);
        dialogConfig.width = '580px';
        dialogConfig.data = {
            title: config.title, 
            message: config.message,
            confirmBtnText: config.confirmBtnText,
            cancelBtnText: config.cancelBtnText,
        };

        return this._matDialog.open(ConfirmPasswordDialog, dialogConfig);
    }

    public openSimilarityDialog(config: SimilarityDialogConfig): MatDialogRef<SimilarityDialog> {
        let dialogConfig: MatDialogConfig = this._createConfig(config);
        dialogConfig.panelClass = SeverityEnum.WARN;
        dialogConfig.data = {
            title: config.title, 
            message: config.message,
            list: config.list,
            confirmBtnText: config.confirmBtnText,
            cancelBtnText: config.cancelBtnText,
        };

        return this._matDialog.open(SimilarityDialog, dialogConfig);
    }

    public openSingleInputTextDialog(config: SingleInputTextDialogConfig): MatDialogRef<SingleInputTextDialog> {
        let dialogConfig: MatDialogConfig = this._createConfig(config);
        dialogConfig.data = {
            title: config.title, 
            message: config.message,
            additionalMessage: config.additionalMessage,
            confirmBtnText: config.confirmBtnText,
            cancelBtnText: config.cancelBtnText,
            input: config.input
        };

        return this._matDialog.open(SingleInputTextDialog, dialogConfig);
    }

    public openModifyPasswordDialog(config: ConfirmDialogConfig): MatDialogRef<ModifyPasswordDialog> {
        let dialogConfig: MatDialogConfig = this._createConfig(config);
        dialogConfig.width = '580px';
        dialogConfig.data = {
            title: config.title, 
            message: config.message,
            confirmBtnText: config.confirmBtnText,
            cancelBtnText: config.cancelBtnText,
        };

        return this._matDialog.open(ModifyPasswordDialog, dialogConfig);
    }

    public openParentRelationDialog(config: ParentRelationDialogConfig): MatDialogRef<ParentRelationDialog> {
        let dialogConfig: MatDialogConfig = this._createConfig(config);
        dialogConfig.width = '540px';
        dialogConfig.data = {
            title: config.title, 
            parents: config.parents, 
            students: config.students, 
            parentId: config.parentId,
            studentId: config.studentId
        };
        return this._matDialog.open(ParentRelationDialog, dialogConfig);
    }

    public openNewParentRelationDialog(config: NewParentRelationDialogConfig): MatDialogRef<NewParentRelationDialog> {
        let dialogConfig: MatDialogConfig = this._createConfig(config);
        dialogConfig.width = '540px';
        dialogConfig.data = {
            title: config.title, 
            studentId: config.studentId
        };
        return this._matDialog.open(NewParentRelationDialog, dialogConfig);
    }

    public openScolarityDialog(config: ScolarityDialogConfig): MatDialogRef<ScolarityDialog> {
        let dialogConfig: MatDialogConfig = this._createConfig(config);
        dialogConfig.width = '540px';
        dialogConfig.data = {
        };
        return this._matDialog.open(ScolarityDialog, dialogConfig);
    }

    public openImportTypeDialog(config: ImportTypeDialogConfig): MatDialogRef<ImportTypeDialog> {
        let dialogConfig: MatDialogConfig = this._createConfig(config);
        dialogConfig.width = '540px';
        dialogConfig.data = {
            title: config.title,
            typeList: config.typeList
        };
        return this._matDialog.open(ImportTypeDialog, dialogConfig);
    }

    public openMassInscriptionDialog(config: MassInscriptionDialogConfig): MatDialogRef<MassInscriptionDialog> {
        let dialogConfig: MatDialogConfig = this._createConfig(config);
        dialogConfig.width = '540px';
        dialogConfig.data = {
            title: config.title
        };
        return this._matDialog.open(MassInscriptionDialog, dialogConfig);
    }

    public openExportStudentDialog(config: ExportStudentDialogConfig): MatDialogRef<ExportStudentDialog> {
        let dialogConfig: MatDialogConfig = this._createConfig(config);
        dialogConfig.width = '540px';
        dialogConfig.data = {
            title: config.title,
        };
        return this._matDialog.open(ExportStudentDialog, dialogConfig);
    }

    public openExportParentDialog(config: ExportParentDialogConfig): MatDialogRef<ExportParentDialog> {
        let dialogConfig: MatDialogConfig = this._createConfig(config);
        dialogConfig.width = '540px';
        dialogConfig.data = {
            title: config.title,
        };
        return this._matDialog.open(ExportParentDialog, dialogConfig);
    }

    public openExportClasseDialog(config: ExportClasseDialogConfig): MatDialogRef<ExportClasseDialog> {
        let dialogConfig: MatDialogConfig = this._createConfig(config);
        dialogConfig.width = '540px';
        dialogConfig.data = {
            title: config.title,
        };
        return this._matDialog.open(ExportClasseDialog, dialogConfig);
    }

    public openExportTeacherDialog(config: ExportTeacherDialogConfig): MatDialogRef<ExportTeacherDialog> {
        let dialogConfig: MatDialogConfig = this._createConfig(config);
        dialogConfig.width = '540px';
        dialogConfig.data = {
            title: config.title,
        };
        return this._matDialog.open(ExportTeacherDialog, dialogConfig);
    }

    public openExportFinanceDialog(config: ExportFinanceDialogConfig): MatDialogRef<ExportFinanceDialog> {
        let dialogConfig: MatDialogConfig = this._createConfig(config);
        dialogConfig.width = '540px';
        dialogConfig.data = {
            title: config.title,
        };
        return this._matDialog.open(ExportFinanceDialog, dialogConfig);
    }

    public openExportCashingDialog(config: ExportCashingDialogConfig): MatDialogRef<ExportCashingDialog> {
        let dialogConfig: MatDialogConfig = this._createConfig(config);
        dialogConfig.width = '540px';
        dialogConfig.data = {
            title: config.title,
        };
        return this._matDialog.open(ExportCashingDialog, dialogConfig);
    }

    public openFactureDialog(config: FactureDialogConfig): MatDialogRef<FactureDialogConfig> {
        let dialogConfig: MatDialogConfig = this._createConfig(config);
        dialogConfig.width = '540px';
        dialogConfig.data = {
            title: config.title,
            id: config.id,
        };
        return this._matDialog.open(FactureDialog, dialogConfig);
    }

    public openRecuDialog(config: RecuDialogConfig): MatDialogRef<RecuDialogConfig> {
        let dialogConfig: MatDialogConfig = this._createConfig(config);
        dialogConfig.width = '540px';
        dialogConfig.data = {
            title: config.title,
            id: config.id,
        };
        return this._matDialog.open(RecuDialog, dialogConfig);
    }

    private _createConfig(config: DialogConfig): MatDialogConfig {
        let dialogConfig: MatDialogConfig = new MatDialogConfig();
        Object.assign(dialogConfig, config);
        return dialogConfig;
    }

    public isInfo(severity: SeverityEnum): boolean {
        return SeverityEnum.INFO == severity;
    }

    public isWarn(severity: SeverityEnum): boolean {
        return SeverityEnum.WARN == severity;
    }

    public isError(severity: SeverityEnum): boolean {
        return SeverityEnum.ERROR == severity;
    }
}

export function DIALOG_PROVIDER_FACTORY(
    parent: DialogService, dialog: MatDialog): DialogService {
    return parent || new DialogService(dialog);
}

export const DIALOG_PROVIDER: Provider = {
    // If there is already service available, use that. Otherwise, provide a new one.
    provide: DialogService,
    deps: [[new Optional(), new SkipSelf(), DialogService], MatDialog],
    useFactory: DIALOG_PROVIDER_FACTORY,
};