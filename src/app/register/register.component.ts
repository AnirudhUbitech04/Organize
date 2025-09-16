import { Component, OnInit } from '@angular/core';
import { FormBuilder, FormGroup } from '@angular/forms';
import { Router } from '@angular/router';
import { RegisterService } from '../register.service';

@Component({
  selector: 'app-register',
  templateUrl: './register.component.html',
})
export class RegisterComponent implements OnInit {

  userForm: FormGroup;
  countries: any[] = [];
  states: any[] = [];
  cities: any[] = [];
  selectedFile: File | null = null;
  previewUrl: string | ArrayBuffer | null = null;
  backendErrors: any = {};
  isLoading = false;
  showUserTable = false;
  users: any[] = [];

  step = 1;
  successMessage = '';

  constructor(
    private fb: FormBuilder,
    private registerService: RegisterService,
    private router: Router
  ) {
    this.userForm = this.fb.group({
      name: [''],
      email: [''],
      password: [''],
      country: [null],
      state: [null],
      city: [''],
      pincode: [''],
      phone: [''],
      image: [null]
    });
  }

  ngOnInit(): void {
    this.loadCountries();

    // Watch for country change → load states
    this.userForm.get('country')?.valueChanges.subscribe((country: any) => {
      this.resetMessages();
      if (country && country.id) {
        this.loadStates(country.id);
      } else {
        this.states = [];
        this.cities = [];
        this.userForm.patchValue({ state: null, city: '' });
      }
    });

    // Watch for state change → load cities
    this.userForm.get('state')?.valueChanges.subscribe((state: any) => {
      this.resetMessages();
      if (state && state.id) {
        this.loadCities(state.id);
      } else {
        this.cities = [];
        this.userForm.patchValue({ city: '' });
      }
    });
  }

  private resetMessages(): void {
    this.backendErrors = {};
    this.successMessage = '';
  }

  loadCountries(): void {
    this.registerService.getCountries().subscribe(
      (data: any) => {
        this.countries = data;
      },
      () => {
        console.error('Error loading countries');
        this.countries = [
          { id: 1, country_name: 'United States' },
          { id: 2, country_name: 'India' },
          { id: 3, country_name: 'Canada' }
        ];
      }
    );
  }

  loadStates(countryId: number): void {
    this.registerService.getStates(countryId).subscribe(
      (data: any) => {
        this.states = data || [];
        this.cities = [];
        this.userForm.patchValue({ state: null, city: '' });
      },
      () => {
        console.error('Error loading states');
        this.states = [];
        this.cities = [];
        this.userForm.patchValue({ state: null, city: '' });
      }
    );
  }

  loadCities(stateId: number): void {
    this.registerService.getCities(stateId).subscribe(
      (data: any) => {
        this.cities = data || [];
        this.userForm.patchValue({ city: '' });
      },
      () => {
        console.error('Error loading cities');
        this.cities = [];
        this.userForm.patchValue({ city: '' });
      }
    );
  }

  onFileSelected(event: any): void {
    const file = event.target.files[0];
    if (file) {
      this.selectedFile = file;
      this.userForm.patchValue({ image: file });

      const reader = new FileReader();
      reader.onload = () => (this.previewUrl = reader.result);
      reader.readAsDataURL(file);
    }
  }

  nextStep(): void {
    if (this.isStepValid(this.step)) this.step++;
  }

  prevStep(): void {
    if (this.step > 1) this.step--;
  }

  isStepValid(step: number): boolean {
    const v = this.userForm.value;
    if (step === 1) {
      return !!(v.name && v.email && v.password);
    }
    if (step === 2) {
      if (!v.country) return false;
      if (this.states.length > 0) {
        return !!v.state;
      }
      return !!v.city;
    }
    if (step === 3) {
      return (
        !!v.pincode &&
        v.pincode.toString().length === 6 &&
        !!v.phone &&
        v.phone.toString().length >= 10 &&
        !!this.selectedFile
      );
    }
    return true;
  }

  isFormValid(): boolean {
    return this.isStepValid(1) && this.isStepValid(2) && this.isStepValid(3);
  }

  onSubmit(): void {
    this.isLoading = true;
    this.resetMessages();

    const formValues = this.userForm.value;
    const formData = new FormData();

    formData.append('name', formValues.name || '');
    formData.append('email', formValues.email || '');
    formData.append('password', formValues.password || '');

    const countryValue = formValues.country ? formValues.country.country_name : '';
    formData.append('country', countryValue);

    const stateValue = formValues.state ? formValues.state.state_name : '';
    formData.append('state', stateValue);

    let cityValue = '';
    if (this.cities && this.cities.length > 0) {
      if (formValues.city && typeof formValues.city === 'object') {
        cityValue = formValues.city.city_name;
      } else {
        cityValue = formValues.city || '';
      }
    } else {
      cityValue = formValues.city || '';
    }
    formData.append('city', cityValue);

    formData.append('pincode', formValues.pincode || '');
    formData.append('phone', formValues.phone || '');

    if (this.selectedFile) {
      formData.append('image', this.selectedFile);
    }

    this.registerService.createUser(formData).subscribe(
      (response: any) => {
        this.isLoading = false;
        this.successMessage = response?.messages?.success || 'User created successfully.';
        if (response.data) {
          this.users.push(response.data);
        }
        this.resetForm();
      },
      (error: any) => {
        this.isLoading = false;
        console.error('Form submission error:', error);
        if (error.error && error.error.messages) {
          this.backendErrors = error.error.messages;
        } else {
          this.backendErrors = {
            general: 'An error occurred. Please try again.'
          };
        }
        console.log('Backend errors extracted:', this.backendErrors);
      }
    );
  }

  private resetForm(): void {
    this.userForm.reset();
    this.previewUrl = null;
    this.selectedFile = null;
    this.step = 1;
  }

  hasError(control: string, error: string): boolean {
    return (
      this.userForm.get(control)?.hasError(error) &&
      this.userForm.get(control)?.touched
    ) || false;
  }

  getBackendError(control: string): string | null {
    if (this.backendErrors && this.backendErrors[control]) {
      return this.backendErrors[control];
    }
    return null;
  }

  toggleView(): void {
    this.showUserTable = !this.showUserTable;
    if (this.showUserTable) {
      this.loadUsers();
    }
  }

  loadUsers(): void {
    this.registerService.getUsers().subscribe(
      (data: any) => (this.users = data),
      (error: any) => console.error('Error loading users', error)
    );
  }
}
