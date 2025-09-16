
import { Injectable } from '@angular/core';
import { HttpClient, HttpErrorResponse } from '@angular/common/http';
import { Observable, throwError } from 'rxjs';
import { catchError } from 'rxjs/operators';

@Injectable({
  providedIn: 'root'
})
export class RegisterService {

  private apiUrl = 'http://localhost/codeigniter'; 

  constructor(private http: HttpClient) {}

  createUser(userData: FormData): Observable<any> {
    return this.http.post(`${this.apiUrl}/api/userform`, userData);
  }

  getUsers(): Observable<any> {
    return this.http.get(`${this.apiUrl}/api/userform`);
  }

  getUserById(id: number): Observable<any> {
    return this.http.get(`${this.apiUrl}/api/userform/${id}`);
  }
   getCountries(): Observable<any> {
    return this.http.get(`${this.apiUrl}/getCountries`)
      
  }

  
  getStates(countryId: number): Observable<any> {
    return this.http.get(`${this.apiUrl}/getStates/${countryId}`)
  
  }


   
  getCities(stateId: number): Observable<any> {
    return this.http.get(`${this.apiUrl}/getCities/${stateId}`)
   
  }
}
  // register(formData: FormData): Observable<any> {
  //   return this.http.post(`${this.apiUrl}`, formData)
  //     .pipe(
  //       catchError(this.handleError)
  //     );
  // }

  
  // private handleError(error: HttpErrorResponse) {
  //   if (error.error instanceof ErrorEvent) {
      
  //     console.error('Client-side error:', error.error.message);
  //   } else {
     
  //     console.error(`Server returned code ${error.status}, body was:`, error.error);
  //   }
  //   return throwError(() => error.error || 'Server error');
  // }

  
//   getRegisteredUsers() {
//   return this.http.get(`${this.apiUrl}/users`)
//     .pipe(catchError(this.handleError));
// }








