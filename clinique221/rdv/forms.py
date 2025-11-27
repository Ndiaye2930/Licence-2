from django import forms
from django.contrib.auth.forms import UserCreationForm
from .models import User, Patient, Prestation
from .models import Consultation
from .models import OrdonnanceMedicament
from .models import RendezVous
from .models import Antecedent


class PatientRegisterForm(UserCreationForm):
    prenom = forms.CharField(max_length=100)
    nom = forms.CharField(max_length=100)
    code = forms.CharField(max_length=10)
    photo = forms.ImageField(required=False)

    class Meta:
        model = User
        fields = ['username', 'email', 'photo', 'password1', 'password2']

class ResultatPrestationForm(forms.ModelForm):
    class Meta:
        model = Prestation
        fields = ['resultats', 'etat', 'date_realisation']
        widgets = {
            'etat': forms.HiddenInput(),
            'date_realisation': forms.DateInput(attrs={'type': 'date'}),
        }
class DiagnosticForm(forms.ModelForm):
    class Meta:
        model = Consultation
        fields = ['motif', 'diagnostic',  'temperature', 'tension', 'prestations_prescrites']
        widgets = {
            'motif': forms.Textarea(attrs={
                'class': 'form-control',
                'rows': 3,
                'placeholder': 'Entrez le motif',
            }),
            'diagnostic': forms.Textarea(attrs={
                'class': 'form-control',
                'rows': 5,
                'placeholder': 'Entrez le diagnostic',
            }),
            'temperature': forms.NumberInput(attrs={
                'class': 'form-control',
                'placeholder': 'Entrez la température',
            }),
            'tension': forms.TextInput(attrs={
                'class': 'form-control',
                'placeholder': 'Entrez la tension',
            }),
            'prestations_prescrites': forms.SelectMultiple(attrs={
                'class': 'form-select',
                'size': 5,
            }),
        }
class OrdonnanceMedicamentForm(forms.ModelForm):
    class Meta:
        model = OrdonnanceMedicament
        fields = ['medicament', 'posologie']
        widgets = {
            'medicament': forms.Select(attrs={'class': 'form-select'}),
            'posologie': forms.Textarea(attrs={'class': 'form-control', 'rows': 2}),
        }
        
class RendezVousForm(forms.ModelForm):
    class Meta:
        model = RendezVous
        fields = ['patient', 'medecin', 'type', 'date', 'heure']
        widgets = {
            'date': forms.DateInput(attrs={'type': 'date', 'class': 'form-control'}),
            'heure': forms.TimeInput(attrs={'type': 'time', 'class': 'form-control'}),
            'type': forms.Select(attrs={'class': 'form-select'}),
            'patient': forms.Select(attrs={'class': 'form-select'}),
            'medecin': forms.Select(attrs={'class': 'form-select'}),
        }

class AntecedentForm(forms.ModelForm):
    class Meta:
        model = Antecedent
        fields = ['libelle']
        widgets = {
            'libelle': forms.TextInput(attrs={'class': 'form-control'}),
        }