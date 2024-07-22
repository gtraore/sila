import { Action } from '@ngrx/store';

export enum LoadingActionTypes {
  ShowLoading = '[Loading] show',
  HideLoading = '[Loading] hide',
}
 
export class ShowLoading implements Action {
  readonly type = LoadingActionTypes.ShowLoading;
}
 
export class HideLoading implements Action {
  readonly type = LoadingActionTypes.HideLoading;
}