import { Action } from '@ngrx/store';
import { LoadingActionTypes } from '../actions';

export function loadingReducer(state, action: Action) {
  switch (action.type) {
    case LoadingActionTypes.ShowLoading:
      return true;
 
    case LoadingActionTypes.HideLoading:
      return false;
  }
}